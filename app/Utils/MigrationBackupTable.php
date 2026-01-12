<?php

namespace App\Utils;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;

class MigrationBackupTable
{
    private $backupData;
    private $backupTable;
    private $logFile;

    public function __construct(private string $tableName, private string $timestamp)
    {

        $dir = database_path('sql/backup');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $basePath = "{$dir}/{$this->tableName}-{$this->timestamp}";
        $this->backupData = "{$basePath}-data.sql";
        $this->backupTable = "{$basePath}-table.sql";
        $this->logFile = "{$basePath}-log.log";
    }

    private function log($message)
    {
        $time = date('Y-m-d H:i:s');
        File::append($this->logFile, "[$time] $message\n");
    }

    private function ensureBackupDirectory()
    {
        $backupDir = database_path('sql/backup');
        if (!File::isDirectory($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }
    }

    private function removeOldBackupFiles()
    {
        if (File::exists($this->backupTable)) {
            File::delete($this->backupTable);
            $this->log("Removed existing table backup file");
        }
        if (File::exists($this->backupData)) {
            File::delete($this->backupData);
            $this->log("Removed existing data backup file");
        }
    }

    public function dropTable()
    {
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Schema::dropIfExists($this->tableName);
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $this->log("Table dropped successfully.");
            return true;
        } catch (\Exception $e) {
            $this->log("DROP ERROR: " . $e->getMessage());
            throw $e;
        }
    }

    // --- BACKUP METHODS ---

    public function backupStructure()
    {
        try {
            $this->log("Backing up structure: {$this->tableName}");
            $createTableStmt = DB::select("SHOW CREATE TABLE `{$this->tableName}`")[0];
            $sql = $createTableStmt->{'Create Table'} . ";";
            File::put($this->backupTable, $sql);
            return true;
        } catch (\Exception $e) {
            $this->log("BACKUP STRUCTURE ERROR: " . $e->getMessage());
            throw $e;
        }
    }

    public function backupData()
    {
        try {
            $rowCount = DB::table($this->tableName)->count();

            if ($rowCount === 0) {
                $this->log("Table '{$this->tableName}' is empty. Skipping data backup.");
                File::put($this->backupData, "-- No data to backup\n");
                return true;
            }

            $this->log("Backing up $rowCount rows...");
            $data = DB::table($this->tableName)->get();
            $firstRow = $data->first();

            if (!$firstRow) {
                $this->log("ERROR: Unable to get table structure");
                throw new \Exception('Unable to get table structure');
            }

            $columns = array_map(fn($col) => "`$col`", array_keys((array) $firstRow));
            $sqlHeader = "INSERT INTO `{$this->tableName}` (" . implode(', ', $columns) . ") VALUES ";

            $processedRows = 0;
            $valuesList = [];

            foreach ($data as $row) {
                $values = array_map(function ($value) {
                    if (is_null($value))
                        return 'NULL';
                    return is_numeric($value) ? $value : "'" . addslashes($value) . "'";
                }, (array) $row);
                $valuesList[] = "(" . implode(", ", $values) . ")";

                if (count($valuesList) >= 1000) {
                    File::append($this->backupData, $sqlHeader . implode(",\n", $valuesList) . ";\n");
                    $processedRows += count($valuesList);
                    $this->log("Backed up $processedRows of $rowCount rows");
                    $valuesList = [];
                }
            }

            if (!empty($valuesList)) {
                File::append($this->backupData, $sqlHeader . implode(",\n", $valuesList) . ";\n");
                $processedRows += count($valuesList);
            }

            $this->log("Data backup completed. Total rows backed up: $processedRows");

            $fileSize = round(File::size($this->backupData) / 1024 / 1024, 2);
            $this->log("Data backup file size: {$fileSize}MB");

            return true;
        } catch (\Exception $e) {
            $this->log("BACKUP DATA ERROR: " . $e->getMessage());
            throw $e;
        }
    }

    public function backupAndDrop()
    {
        if (!Schema::hasTable($this->tableName)) {
            $this->log("Abort: Table '{$this->tableName}' not found.");
            return;
        }

        $this->ensureBackupDirectory();
        $this->removeOldBackupFiles();
        $this->log("Starting backup process");

        $this->backupStructure();
        $this->backupData();
        $this->dropTable();
    }

    // --- RESTORE METHODS ---

    public function restoreStructure()
    {
        try {
            if (!File::exists($this->backupTable)) {
                $this->log("Restore failed: Backup structure file not found.");
                return false;
            }

            $this->log("Found table backup file");

            // Memanfaatkan method yang sudah ada untuk mematikan FK dan drop tabel
            $this->dropTable();

            // Jalankan SQL pembuatan tabel dari backup
            DB::unprepared(File::get($this->backupTable));

            $this->log("Structure restored.");
            return true;
        } catch (\Exception $e) {
            $this->log("RESTORE STRUCTURE ERROR: " . $e->getMessage());
            throw $e;
        }
    }

    public function restoreData()
    {
        try {
            if (!File::exists($this->backupData)) {
                $this->log("WARNING: Data backup file not found. Table restored with empty data.");
                return false;
            }

            $fileSize = round(File::size($this->backupData) / 1024 / 1024, 2);
            $this->log("Found data backup file, size: {$fileSize}MB");

            $content = File::get($this->backupData);

            if (trim($content) === '-- No data to backup') {
                $this->log("No data to restore (table was empty)");
                return true;
            }

            // Menambahkan IGNORE agar tidak error jika ada duplikasi data
            $content = str_replace('INSERT INTO', 'INSERT IGNORE INTO', $content);

            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::unprepared($content);
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            $restoredCount = DB::table($this->tableName)->count();
            $this->log("Data restored. Total rows restored: $restoredCount");

            return true;
        } catch (\Exception $e) {
            $this->log("RESTORE DATA ERROR: " . $e->getMessage());
            throw $e;
        }
    }

    public function restore()
    {
        $this->log("--- Starting Full Restore ---");
        try {
            $struct = $this->restoreStructure();
            if (!$struct)
                return false;

            $data = $this->restoreData();

            $this->log("--- Full Restore Completed ---");
            return true;
        } catch (\Exception $e) {
            $this->log("FULL RESTORE ERROR: " . $e->getMessage());
            throw $e;
        }
    }
}