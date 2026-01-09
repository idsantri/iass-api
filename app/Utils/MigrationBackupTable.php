<?php

namespace App\Utils;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;

class MigrationBackupTable
{
    private $tableName;
    private $timestamp;
    private $backupData;
    private $backupTable;
    private $logFile;

    public function __construct(string $tableName, string $timestamp)
    {
        $this->tableName = $tableName;
        $this->timestamp = $timestamp;

        $dir = database_path('sql/backup');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $basePath = "{$dir}/{$this->tableName}_{$this->timestamp}";
        $this->backupData = "{$basePath}_data.sql";
        $this->backupTable = "{$basePath}_table.sql";
        $this->logFile = "{$basePath}_log.log";
    }

    private function log($message)
    {
        $time = date('Y-m-d H:i:s');
        File::append($this->logFile, "[$time] $message\n");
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
            if ($rowCount > 0) {
                $this->log("Backing up $rowCount rows...");
                $data = DB::table($this->tableName)->get();
                $firstRow = $data->first();
                $columns = array_map(fn($col) => "`$col`", array_keys((array) $firstRow));
                $sqlHeader = "INSERT INTO `{$this->tableName}` (" . implode(', ', $columns) . ") VALUES ";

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
                        $valuesList = [];
                    }
                }
                if (!empty($valuesList)) {
                    File::append($this->backupData, $sqlHeader . implode(",\n", $valuesList) . ";\n");
                }
            }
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
                $this->log("No data backup file found to restore.");
                return false;
            }

            $content = File::get($this->backupData);
            // Menambahkan IGNORE agar tidak error jika ada duplikasi data
            $content = str_replace('INSERT INTO', 'INSERT IGNORE INTO', $content);

            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::unprepared($content);
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            $this->log("Data restored.");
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