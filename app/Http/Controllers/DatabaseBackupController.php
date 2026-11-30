<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class DatabaseBackupController extends Controller
{
    /**
     * Menampilkan daftar backup ZIP.
     */
    public function index()
    {
        $backupPath = config('backup.backup.name');

        $files = Storage::disk('local')->files($backupPath);

        $backups = collect($files)
            ->filter(fn ($file) => strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'zip')
            ->map(fn ($file) => [
                'name' => basename($file),
                'path' => $file,
                'size' => Storage::disk('local')->size($file),
                'date' => Storage::disk('local')->lastModified($file),
            ])
            ->sortByDesc('date')
            ->values();

        return view('admin.database-backup.index', compact('backups'));
    }

    /**
     * Membuat backup database tanpa menjalankan mysqldump.
     */
    public function backup()
    {
        $disk = Storage::disk('local');
        $backupFolder = config('backup.backup.name');

        $timestamp = now()->format('Y-m-d-H-i-s');
        $filename = 'backup-pengaman-' .$timestamp . '.zip';

        $tempSql = storage_path('app/' . $timestamp . '.sql');
        $tempZip = storage_path('app/' . $timestamp . '.zip');

        try {
            $pdo = DB::connection()->getPdo();

            $tables = DB::select(
                "SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'"
            );

            $sql = "-- Database backup\n";
            $sql .= "-- Database: " . DB::connection()->getDatabaseName() . "\n\n";
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $table) {
                $tableName = array_values((array) $table)[0];

                // Jangan masukkan tabel sessions ke dalam backup.
                if (strtolower($tableName) === 'sessions') {
                    continue;
                }

                $create = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $createTable = array_values((array) $create[0])[1];

                $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $sql .= $createTable . ";\n\n";

                $rows = DB::table($tableName)->get();

                foreach ($rows as $row) {
                    $values = [];

                    foreach ((array) $row as $value) {
                        if ($value === null) {
                            $values[] = 'NULL';
                        } else {
                            $values[] = $pdo->quote((string) $value);
                        }
                    }

                    $sql .= "INSERT INTO `{$tableName}` VALUES ("
                        . implode(', ', $values)
                        . ");\n";
                }

                $sql .= "\n";
            }

            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

            if (file_put_contents($tempSql, $sql) === false) {
                throw new \RuntimeException('File SQL gagal dibuat.');
            }
            
            $zip = new ZipArchive();

            if ($zip->open($tempZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('File ZIP tidak dapat dibuat.');
            }

            $berhasilTambahFile = $zip->addFile(
                $tempSql,
                'db-dumps/mysql-' . DB::connection()->getDatabaseName() . '.sql'
            );

            if (!$berhasilTambahFile) {
                $zip->close();
                throw new \RuntimeException('File SQL gagal ditambahkan ke ZIP.');
            }

            if (!$zip->close()) {
                throw new \RuntimeException('File ZIP gagal diselesaikan.');
            }

            $isiZip = file_get_contents($tempZip);

            if ($isiZip === false) {
                throw new \RuntimeException('File ZIP gagal dibaca.');
            }

            if (!$disk->put($backupFolder . '/' . $filename, $isiZip)) {
                throw new \RuntimeException('File backup gagal disimpan.');
            }

            // Verifikasi ZIP yang sudah tersimpan.
            $backupPath = $backupFolder . '/' . $filename;
            $savedZip = new ZipArchive();

            if ($savedZip->open(
                $disk->path($backupPath),
                ZipArchive::CHECKCONS
            ) !== true) {
                $disk->delete($backupPath);

                throw new \RuntimeException(
                    'ZIP hasil backup tidak valid.'
                );
            }

            $namaFileSql = 'db-dumps/mysql-'
                . DB::connection()->getDatabaseName()
                . '.sql';

            $isiSql = $savedZip->getFromName($namaFileSql);

            $savedZip->close();

            if (
                $isiSql === false ||
                trim($isiSql) === '' ||
                !str_contains($isiSql, 'CREATE TABLE')
            ) {
                $disk->delete($backupPath);

                throw new \RuntimeException(
                    'File SQL dalam ZIP tidak valid atau kosong.'
                );
            }

            return back()->with(
                'status',
                'Backup database berhasil dibuat.'
            );

        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'backup' => 'Backup gagal dibuat: ' . $e->getMessage(),
            ]);

        } finally {
            if (file_exists($tempSql)) {
                unlink($tempSql);
            }

            if (file_exists($tempZip)) {
                unlink($tempZip);
            }
        }
    }

    /**
     * Mengunduh file backup ZIP.
     */
    public function download($filename)
    {
        abort_unless(
            preg_match('/^[a-zA-Z0-9_-]+\.zip$/', $filename),
            404
        );

        $backupPath = config('backup.backup.name') . '/' . $filename;

        abort_unless(
            Storage::disk('local')->exists($backupPath),
            404
        );

        return Storage::disk('local')->download($backupPath);
    }
}