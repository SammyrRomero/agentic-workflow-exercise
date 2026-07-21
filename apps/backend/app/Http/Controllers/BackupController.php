<?php

namespace App\Http\Controllers;

use App\Http\Requests\RestoreRequest;
use App\Services\BackupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function __construct(
        private readonly BackupService $backupService,
    ) {}

    public function index(): JsonResponse
    {
        $backups = $this->backupService->getBackups();
        $lastBackup = $this->backupService->getLastBackup();

        return response()->json([
            'success' => true,
            'data' => [
                'backups' => $backups,
                'last_backup_at' => $lastBackup,
            ],
            'error' => null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $result = $this->backupService->create($request->user());

            return response()->json([
                'success' => true,
                'data' => [
                    'message' => 'Backup created successfully.',
                    'backup' => $result,
                ],
                'error' => null,
            ], 201);
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => $e->getMessage(),
            ], str_contains($e->getMessage(), 'already in progress') ? 409 : 500);
        }
    }

    public function download(int $id): BinaryFileResponse|JsonResponse
    {
        $path = $this->backupService->getBackupFilePath($id);

        if (! $path) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => 'Backup file not found.',
            ], 404);
        }

        return response()->download($path);
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->backupService->delete($id);

            return response()->json([
                'success' => true,
                'data' => ['message' => 'Backup record deleted successfully.'],
                'error' => null,
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    public function restore(RestoreRequest $request): JsonResponse
    {
        try {
            $file = $request->file('backup_file');
            $user = $request->user();
            $result = $this->backupService->restore($user, $file->getRealPath());

            return response()->json([
                'success' => true,
                'data' => $result,
                'error' => null,
            ]);
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => $e->getMessage(),
            ], str_contains($e->getMessage(), 'already in progress') ? 409 : 500);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => 'Restore failed: '.$e->getMessage(),
            ], 500);
        }
    }
}
