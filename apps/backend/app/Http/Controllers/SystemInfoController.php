<?php

namespace App\Http\Controllers;

use App\Services\BackupService;
use Illuminate\Http\JsonResponse;

class SystemInfoController extends Controller
{
    public function __construct(
        private readonly BackupService $backupService,
    ) {}

    public function index(): JsonResponse
    {
        $lastBackup = $this->backupService->getLastBackup();
        $dbPath = database_path('database.sqlite');
        $dbSize = file_exists($dbPath) ? filesize($dbPath) : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'system_name' => config('app.name', 'Senior Citizens Association Management System'),
                'system_version' => '1.0.0',
                'database_type' => 'SQLite',
                'database_file_location' => $dbPath,
                'database_file_size' => $dbSize,
                'laravel_version' => app()->version(),
                'php_version' => PHP_VERSION,
                'application_environment' => config('app.env'),
                'last_backup_at' => $lastBackup ?? 'No backups have been created',
            ],
            'error' => null,
        ]);
    }
}
