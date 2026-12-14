<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BackupService;
use App\Services\RestoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class BackupController extends Controller
{
    /**
     * Backup History
     */
    public function index()
    {
        $disk = Storage::disk(config('backup.disk', 'local'));
        $directory = config('backup.path', 'backups');

        $backups = collect($disk->files($directory))
            ->filter(function ($file) {
                return preg_match(
                    '/^automotive_backup_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}\.zip$/',
                    basename($file)
                );
            })
            ->map(function ($file) use ($disk) {
                return [
                    'filename' => basename($file),
                    'path' => $file,
                    'size' => $disk->size($file),
                    'created_at' => $disk->lastModified($file),
                ];
            })
            ->sortByDesc('created_at')
            ->values();

        return view('admin.backups.index', compact('backups'));
    }

    /**
     * Create Backup
     */
    public function store(BackupService $backupService)
    {
        try {
            $backup = $backupService->createBackup();

            return redirect()
                ->route('backups.index')
                ->with('success', 'Backup created successfully: ' . $backup['filename']);
        } catch (Throwable $e) {
            Log::error('Backup creation failed', [
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('backups.index')
                ->with('error', 'Backup failed. Please check the Laravel log.');
        }
    }


    /**
     * Download Backup
     */
    public function download(string $filename)
    {
        abort_unless($this->isValidFilename($filename), 404);

        $disk = Storage::disk(config('backup.disk', 'local'));
        $path = config('backup.path', 'backups') . '/' . $filename;

        abort_unless($disk->exists($path), 404);

        return response()->download(
            $disk->path($path),
            $filename,
            ['Content-Type' => 'application/zip']
        );
    }

    /**
     * Delete Backup
     */
    public function destroy(string $filename)
    {
        abort_unless($this->isValidFilename($filename), 404);

        $disk = Storage::disk(config('backup.disk', 'local'));
        $path = config('backup.path', 'backups') . '/' . $filename;

        abort_unless($disk->exists($path), 404);

        $disk->delete($path);

        return redirect()
            ->route('backups.index')
            ->with('success', 'Backup deleted successfully.');
    }

    /**
     * Validate Backup Filename
     */
    private function isValidFilename(string $filename): bool
    {
        return (bool) preg_match(
            '/^automotive_backup_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}\.zip$/',
            $filename
        );
    }
}
