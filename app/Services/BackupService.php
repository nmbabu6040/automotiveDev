<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use FilesystemIterator;
use ZipArchive;
use RuntimeException;
use Throwable;

class BackupService
{
    /**
     * Create Database + Uploaded Files ZIP Backup
     */
    public function createBackup(): array
    {
        $disk = Storage::disk(config('backup.disk', 'local'));

        $backupDirectory = config('backup.path', 'backups');

        $disk->makeDirectory($backupDirectory);

        $backupPath = $disk->path($backupDirectory);

        $filename = 'automotive_backup_' . now()->format('Y-m-d_H-i-s') . '.zip';

        $zipPath = $backupPath . DIRECTORY_SEPARATOR . $filename;

        $tempDirectory = $backupPath . DIRECTORY_SEPARATOR
            . 'temp_' . uniqid();

        File::makeDirectory($tempDirectory, 0755, true);

        $zip = new ZipArchive();

        try {
            // ZIP file তৈরি
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Unable to create backup ZIP file.');
            }

            // Database Backup
            if (config('backup.include_database', true)) {
                $sqlPath = $this->createDatabaseBackup($tempDirectory);

                if (!$zip->addFile($sqlPath, 'database.sql')) {
                    throw new RuntimeException('Unable to add database backup to ZIP.');
                }
            }

            // Uploaded Files Backup
            if (config('backup.include_uploads', true)) {
                $this->addUploadedFiles($zip);
            }

            // Backup Metadata
            $metadata = [
                'project' => config('app.name'),
                'created_at' => now()->toDateTimeString(),
                'database' => config('database.connections.mysql.database'),
                'includes_database' => config('backup.include_database', true),
                'includes_uploads' => config('backup.include_uploads', true),
            ];

            $zip->addFromString(
                'metadata.json',
                json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
            );

            if (!$zip->close()) {
                throw new RuntimeException('Unable to finalize backup ZIP file.');
            }

            return [
                'filename' => $filename,
                'path' => $zipPath,
                'size' => filesize($zipPath),
            ];
        } catch (Throwable $e) {

            $zip->close();

            if (File::exists($zipPath)) {
                File::delete($zipPath);
            }

            throw $e;
        } finally {

            // Temporary SQL file delete
            File::deleteDirectory($tempDirectory);
        }
    }

    /**
     * Create MySQL Database SQL Backup
     */

    private function createDatabaseBackup(string $tempDirectory): string
    {
        $database = config('database.default');
        $db = config('database.connections.' . $database);

        if (!$db || empty($db['database'])) {
            throw new RuntimeException('Database configuration not found.');
        }

        $sqlPath = $tempDirectory . DIRECTORY_SEPARATOR . 'database.sql';

        $connection = \Illuminate\Support\Facades\DB::connection($database);
        $connection->getPdo();

        $tables = $connection->select('SHOW FULL TABLES');

        $sql = "-- Automotive Database Backup\n";
        $sql .= "-- Created: " . now()->toDateTimeString() . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $tableArray = (array) $table;
            $tableName = $tableArray['Tables_in_' . $db['database']] ?? null;
            $tableType = $tableArray['Table_type'] ?? 'BASE TABLE';

            if (!$tableName) {
                continue;
            }

            $quotedTable = '`' . str_replace('`', '``', $tableName) . '`';

            $create = $connection->select(
                "SHOW CREATE TABLE {$quotedTable}"
            );

            $createArray = (array) $create[0];
            $createSql = $createArray['Create Table'] ?? null;

            if (!$createSql) {
                continue;
            }

            $sql .= "DROP TABLE IF EXISTS {$quotedTable};\n";
            $sql .= $createSql . ";\n\n";

            if ($tableType !== 'VIEW') {
                $rows = $connection->table($tableName)->get();

                foreach ($rows as $row) {
                    $values = [];

                    foreach ((array) $row as $value) {
                        if ($value === null) {
                            $values[] = 'NULL';
                        } else {
                            $values[] = $connection->getPdo()->quote((string) $value);
                        }
                    }

                    $sql .= "INSERT INTO {$quotedTable} VALUES ("
                        . implode(', ', $values)
                        . ");\n";
                }

                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        if (file_put_contents($sqlPath, $sql) === false) {
            throw new RuntimeException('Unable to write database SQL backup.');
        }

        return $sqlPath;
    }


    /**
     * Add Uploaded Files to ZIP
     */
    private function addUploadedFiles(ZipArchive $zip): void
    {
        $uploadPath = config('backup.upload_path');

        if (!$uploadPath || !File::isDirectory($uploadPath)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(
                $uploadPath,
                FilesystemIterator::SKIP_DOTS
            ),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($iterator as $file) {

            if (!$file->isFile()) {
                continue;
            }

            $fullPath = $file->getPathname();

            $relativePath = substr(
                $fullPath,
                strlen($uploadPath) + 1
            );

            $relativePath = str_replace('\\', '/', $relativePath);

            if (!$zip->addFile($fullPath, 'uploads/' . $relativePath)) {
                throw new RuntimeException(
                    'Unable to add uploaded file: ' . $relativePath
                );
            }
        }
    }
}
