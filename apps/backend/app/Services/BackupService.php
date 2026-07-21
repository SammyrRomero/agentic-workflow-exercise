<?php

namespace App\Services;

use App\Models\BackupLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BackupService
{
    private const BACKUP_DIR = 'backups';

    /** @return array{id: int, filename: string, file_size: int, created_at: string} */
    public function create(User $user): array
    {
        $this->ensureNoOperationInProgress();

        $filename = 'backup_'.now()->format('Ymd_His').'.sqlite';
        $filePath = self::BACKUP_DIR.'/'.$filename;

        $fullPath = Storage::disk('local')->path($filePath);
        $dir = dirname($fullPath);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        try {
            $dbPath = config('database.connections.sqlite.database', database_path('database.sqlite'));

            if ($dbPath === ':memory:') {
                $this->dumpSqliteInMemory($fullPath);
            } else {
                if (! file_exists($dbPath)) {
                    throw new \RuntimeException('Database file not found.');
                }

                $quotedPath = str_replace("'", "''", $fullPath);
                DB::statement("VACUUM INTO '{$quotedPath}'");
            }

            if (! file_exists($fullPath)) {
                throw new \RuntimeException('Backup file was not created.');
            }

            $fileSize = filesize($fullPath);

            $log = BackupLog::create([
                'filename' => $filename,
                'file_path' => $filePath,
                'file_size' => $fileSize,
                'type' => 'backup',
                'status' => 'success',
                'initiated_by' => $user->id,
            ]);

            Setting::updateOrCreate(
                ['key' => 'last_backup_at'],
                ['value' => now()->toIso8601String(), 'group' => 'system'],
            );

            return [
                'id' => $log->id,
                'filename' => $log->filename,
                'file_size' => $log->file_size,
                'created_at' => $log->created_at->toIso8601String(),
            ];
        } catch (\Throwable $e) {
            BackupLog::create([
                'filename' => $filename,
                'file_path' => $filePath,
                'type' => 'backup',
                'status' => 'failed',
                'initiated_by' => $user->id,
                'error_message' => $e->getMessage(),
            ]);

            throw new \RuntimeException('Backup failed: '.$e->getMessage());
        }
    }

    private function dumpSqliteInMemory(string $outputPath): void
    {
        $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' AND name NOT LIKE 'migrations'");
        $output = '';

        foreach ($tables as $table) {
            $name = $table->name;
            $createSql = DB::selectOne('SELECT sql FROM sqlite_master WHERE name = ?', [$name]);
            if ($createSql && $createSql->sql) {
                $output .= $createSql->sql.";\n\n";
            }

            $rows = DB::table($name)->get();
            foreach ($rows as $row) {
                $columns = array_keys((array) $row);
                $values = array_map(fn ($col) => is_null($row->$col) ? 'NULL' : "'".str_replace("'", "''", $row->$col)."'", $columns);
                $output .= 'INSERT INTO "'.$name.'" ("'.implode('", "', $columns).'") VALUES ('.implode(', ', $values).");\n";
            }
            $output .= "\n";
        }

        file_put_contents($outputPath, $output);
    }

    /** @return array<int, array{id: int, filename: string, file_size: ?int, status: string, initiated_by: array{id: int, name: string}, created_at: string}> */
    public function getBackups(): array
    {
        /** @var Collection<int, BackupLog> $logs */
        $logs = BackupLog::backups()
            ->with('initiator')
            ->orderBy('created_at', 'desc')
            ->get();

        return $logs->map(fn (BackupLog $log) => [
            'id' => $log->id,
            'filename' => $log->filename,
            'file_size' => $log->file_size,
            'status' => $log->status,
            'initiated_by' => [
                'id' => $log->initiator->id,
                'name' => $log->initiator->name,
            ],
            'created_at' => $log->created_at->toIso8601String(),
        ])->toArray();
    }

    public function getLastBackup(): ?string
    {
        $setting = Setting::where('key', 'last_backup_at')->first();

        return $setting?->value;
    }

    public function getBackupFilePath(int $id): ?string
    {
        $log = BackupLog::find($id);

        if (! $log || $log->status !== 'success') {
            return null;
        }

        $fullPath = Storage::disk('local')->path($log->file_path);

        return file_exists($fullPath) ? $fullPath : null;
    }

    public function delete(int $id): void
    {
        $log = BackupLog::find($id);

        if (! $log) {
            throw new \InvalidArgumentException('Backup record not found.');
        }

        $fullPath = Storage::disk('local')->path($log->file_path);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }

        $log->delete();
    }

    /** @return array{message: string} */
    public function restore(User $user, string $filePath): array
    {
        $this->ensureNoOperationInProgress();

        if (! file_exists($filePath)) {
            throw new \InvalidArgumentException('Backup file not found.');
        }

        try {
            $backupPdo = new \PDO("sqlite:{$filePath}", null, null, [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
            $backupPdo->query('SELECT count(*) FROM sqlite_master');
        } catch (\Throwable $e) {
            throw new \InvalidArgumentException('Backup file is not a valid SQLite database: '.$e->getMessage());
        }

        $tables = $backupPdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(\PDO::FETCH_ASSOC);

        DB::statement('PRAGMA foreign_keys = OFF');

        foreach ($tables as $table) {
            DB::statement("DROP TABLE IF EXISTS \"{$table['name']}\"");
        }

        foreach ($tables as $table) {
            DB::statement($table['sql']);
        }

        foreach ($tables as $table) {
            $rows = $backupPdo->query("SELECT * FROM \"{$table['name']}\"")->fetchAll(\PDO::FETCH_ASSOC);
            if (empty($rows)) {
                continue;
            }

            $columns = implode(', ', array_map(fn ($c) => "\"{$c}\"", array_keys($rows[0])));
            $placeholders = implode(', ', array_fill(0, count($rows[0]), '?'));

            $insertStmt = DB::connection('sqlite')->getPdo()->prepare(
                "INSERT INTO \"{$table['name']}\" ({$columns}) VALUES ({$placeholders})"
            );

            foreach ($rows as $row) {
                $insertStmt->execute(array_values($row));
            }
        }

        $backupPdo = null;

        DB::statement('PRAGMA foreign_keys = ON');

        return ['message' => 'Restore completed successfully. Please reload the application.'];
    }

    private function ensureNoOperationInProgress(): void
    {
        $inProgress = BackupLog::inProgress()->exists();

        if ($inProgress) {
            throw new \RuntimeException('A backup or restore operation is already in progress. Please wait for it to complete.');
        }
    }
}
