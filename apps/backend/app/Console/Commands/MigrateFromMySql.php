<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PDO;

class MigrateFromMySql extends Command
{
    protected $signature = 'migrate:from-mysql
                            {--mysql-host= : MySQL server hostname}
                            {--mysql-port=3306 : MySQL server port}
                            {--mysql-database= : MySQL database name}
                            {--mysql-user= : MySQL username}
                            {--mysql-password= : MySQL password}
                            {--sqlite-path= : Target SQLite file path (default: database/database.sqlite)}
                            {--force : Proceed without confirmation}';

    protected $description = 'Migrate data from MySQL to SQLite';

    private PDO $mysql;

    private PDO $sqlite;

    public function handle(): int
    {
        $host = $this->option('mysql-host');
        $port = $this->option('mysql-port');
        $database = $this->option('mysql-database');
        $user = $this->option('mysql-user');
        $password = $this->option('mysql-password');

        $missing = [];
        if (! $host) {
            $missing[] = '--mysql-host';
        }
        if (! $database) {
            $missing[] = '--mysql-database';
        }
        if (! $user) {
            $missing[] = '--mysql-user';
        }
        if (! $password) {
            $missing[] = '--mysql-password';
        }

        if (! empty($missing)) {
            $this->components->error('Required options missing: '.implode(', ', $missing));

            return Command::FAILURE;
        }

        $sqlitePath = $this->option('sqlite-path') ?: database_path('database.sqlite');

        if (file_exists($sqlitePath) && ! $this->option('force')) {
            if (! $this->components->confirm("SQLite file already exists at {$sqlitePath}. Overwrite?", false)) {
                $this->components->info('Migration cancelled.');

                return Command::FAILURE;
            }
        }

        try {
            $this->components->task('Connecting to MySQL', function () use ($host, $port, $database, $user, $password) {
                $this->mysql = new PDO(
                    "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
                    $user,
                    $password,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );

                return true;
            });

            $this->components->task('Connecting to SQLite', function () use ($sqlitePath) {
                $dir = dirname($sqlitePath);
                if (! is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }

                if (file_exists($sqlitePath)) {
                    unlink($sqlitePath);
                }

                $this->sqlite = new PDO(
                    "sqlite:{$sqlitePath}",
                    null,
                    null,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );

                $this->sqlite->exec('PRAGMA journal_mode=WAL');
                $this->sqlite->exec('PRAGMA busy_timeout=5000');
                $this->sqlite->exec('PRAGMA synchronous=NORMAL');
                $this->sqlite->exec('PRAGMA foreign_keys=ON');

                return true;
            });

            $tables = $this->getMySqlTables();
            $totalRows = 0;
            $errors = 0;
            $results = [];

            foreach ($tables as $table) {
                $result = $this->migrateTable($table);
                $results[] = $result;
                $totalRows += $result['rows'];
                $errors += $result['errors'];
            }

            $this->newLine();
            $this->components->twoColumnDetail('<fg=green>Migration Summary</>', '');
            $this->components->twoColumnDetail('Tables migrated', (string) count($tables));
            $this->components->twoColumnDetail('Total records', (string) $totalRows);
            $this->components->twoColumnDetail('Errors', (string) $errors);
            $this->components->twoColumnDetail('Duration', $result['duration'] ?? 'N/A');
            $this->components->twoColumnDetail('SQLite file size', $this->formatBytes(filesize($sqlitePath)));

            if ($errors > 0) {
                $this->components->warn("{$errors} error(s) occurred during migration. Check details above.");

                return Command::FAILURE;
            }

            $this->newLine();
            $this->components->info('Migration completed successfully.');

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->components->error('Migration failed: '.$e->getMessage());

            return Command::FAILURE;
        }
    }

    /** @return array<int, string> */
    private function getMySqlTables(): array
    {
        $stmt = $this->mysql->query("
            SELECT TABLE_NAME
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_TYPE = 'BASE TABLE'
            ORDER BY TABLE_NAME
        ");

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /** @return array{table: string, rows: int, errors: int, duration: string} */
    private function migrateTable(string $table): array
    {
        $start = microtime(true);

        try {
            $createStmt = $this->mysql->query("SHOW CREATE TABLE `{$table}`");
            $createRow = $createStmt->fetch(PDO::FETCH_ASSOC);
            $createSql = $createRow['Create Table'];

            $sqliteCreate = $this->convertCreateTable($createSql);
            $this->sqlite->exec($sqliteCreate);

            $countStmt = $this->mysql->query("SELECT COUNT(*) FROM `{$table}`");
            $totalCount = (int) $countStmt->fetchColumn();

            $inserted = 0;
            $offset = 0;
            $batchSize = 500;

            $columns = $this->getColumnNames($table);

            while ($offset < $totalCount) {
                $rows = $this->mysql
                    ->query("SELECT * FROM `{$table}` LIMIT {$batchSize} OFFSET {$offset}")
                    ->fetchAll(PDO::FETCH_ASSOC);

                foreach ($rows as $row) {
                    $this->insertRow($table, $columns, $row);
                    $inserted++;
                }

                $offset += $batchSize;
            }

            $verifyStmt = $this->sqlite->query("SELECT COUNT(*) FROM \"{$table}\"");
            $verifyCount = (int) $verifyStmt->fetchColumn();

            $duration = number_format(microtime(true) - $start, 2);

            if ($inserted !== $totalCount || $verifyCount !== $totalCount) {
                $this->components->warn("Table {$table}: expected {$totalCount} rows, inserted {$inserted}, verified {$verifyCount}");
                $elapsed = number_format(microtime(true) - $start, 2);

                return [
                    'table' => $table,
                    'rows' => $inserted,
                    'errors' => 1,
                    'duration' => "{$elapsed}s",
                ];
            }

            $elapsed = number_format(microtime(true) - $start, 2);
            $this->components->twoColumnDetail("  {$table}", "{$inserted} rows in {$elapsed}s");

            return [
                'table' => $table,
                'rows' => $inserted,
                'errors' => 0,
                'duration' => "{$elapsed}s",
            ];
        } catch (\Throwable $e) {
            $elapsed = number_format(microtime(true) - $start, 2);
            $this->components->error("  {$table}: {$e->getMessage()}");

            return [
                'table' => $table,
                'rows' => 0,
                'errors' => 1,
                'duration' => "{$elapsed}s",
            ];
        }
    }

    /** @return array<int, string> */
    private function getColumnNames(string $table): array
    {
        $stmt = $this->mysql->query("SHOW COLUMNS FROM `{$table}`");

        return $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function insertRow(string $table, array $columns, array $row): void
    {
        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
        $quotedColumns = implode(', ', array_map(fn ($c) => "\"{$c}\"", $columns));

        $values = [];
        foreach ($columns as $col) {
            $values[] = $row[$col] ?? null;
        }

        $stmt = $this->sqlite->prepare(
            "INSERT INTO \"{$table}\" ({$quotedColumns}) VALUES ({$placeholders})"
        );
        $stmt->execute($values);
    }

    private function convertCreateTable(string $mysqlSql): string
    {
        $sql = $mysqlSql;

        $sql = preg_replace('/ENGINE=\w+/i', '', $sql);
        $sql = preg_replace('/DEFAULT CHARSET=\w+/i', '', $sql);
        $sql = preg_replace('/COLLATE=\w+/i', '', $sql);
        $sql = preg_replace('/AUTO_INCREMENT=\d+/i', '', $sql);
        $sql = preg_replace('/ROW_FORMAT=\w+/i', '', $sql);
        $sql = preg_replace('/\/\*!.*?\*\//s', '', $sql);
        $sql = preg_replace('/`([^`]+)`/', '"$1"', $sql);
        $sql = preg_replace('/\bunsigned\b/i', '', $sql);
        $sql = preg_replace('/\b(?:tinyint|smallint|mediumint|int|bigint)\s*\(\d+\)/i', 'INTEGER', $sql);
        $sql = preg_replace('/\benum\(([^)]+)\)/i', 'VARCHAR(255)', $sql);
        $sql = preg_replace('/\bset\(([^)]+)\)/i', 'VARCHAR(255)', $sql);
        $sql = preg_replace('/\bdatetime\b/i', 'TEXT', $sql);
        $sql = preg_replace('/\btimestamp\b/i', 'TEXT', $sql);
        $sql = preg_replace('/\btinytext\b/i', 'TEXT', $sql);
        $sql = preg_replace('/\bmediumtext\b/i', 'TEXT', $sql);
        $sql = preg_replace('/\blongtext\b/i', 'TEXT', $sql);
        $sql = preg_replace('/\bfloat\b/i', 'REAL', $sql);
        $sql = preg_replace('/\bdouble\b/i', 'REAL', $sql);
        $sql = preg_replace('/\bdecimal\s*\(\d+(?:,\s*\d+)?\)/i', 'REAL', $sql);
        $sql = preg_replace('/\bON UPDATE CURRENT_TIMESTAMP\b/i', '', $sql);
        $sql = preg_replace('/\bCURRENT_TIMESTAMP\b/i', "datetime('now')", $sql);
        $sql = preg_replace('/CHARACTER SET \w+/i', '', $sql);
        $sql = preg_replace('/\s+/', ' ', $sql);
        $sql = str_replace('" ', '"', $sql);
        $sql = trim($sql);

        if (! str_ends_with($sql, ';')) {
            $sql .= ';';
        }

        return $sql;
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2).' '.$units[$i];
    }
}
