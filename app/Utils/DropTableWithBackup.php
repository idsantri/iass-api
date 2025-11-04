<?php

namespace App\Utils;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait DropTableWithBackup
{
    private $tableFile;
    private $dataFile;
    private $logFile;
    private $tableName;
    private $timestamp;

    private function initializeBackup(string $tableName, string $timestamp)
    {
        $this->tableName = $tableName;
        $this->timestamp = $timestamp;

        $backupPath = database_path('sql/backup/');
        $this->tableFile = $backupPath . $this->tableName . '-table-' . $this->timestamp . '.sql';
        $this->dataFile = $backupPath . $this->tableName . '-data-' . $this->timestamp . '.sql';
        $this->logFile = $backupPath . $this->tableName . '-log-' . $this->timestamp . '.log';
    }

    private function log($message)
    {
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($this->logFile, "[$timestamp] $message\n", FILE_APPEND);
    }

    private function ensureBackupDirectory()
    {
        $backupDir = database_path('sql/backup');
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
    }

    private function removeOldBackupFiles()
    {
        if (file_exists($this->tableFile)) {
            unlink($this->tableFile);
            $this->log("Removed existing table backup file");
        }
        if (file_exists($this->dataFile)) {
            unlink($this->dataFile);
            $this->log("Removed existing data backup file");
        }
    }

    private function backupTableStructure()
    {
        $createTableSql = DB::select("SHOW CREATE TABLE {$this->tableName}")[0]->{'Create Table'};

        $tableBackupContent = "DROP TABLE IF EXISTS `{$this->tableName}`;\n\n";
        $tableBackupContent .= $createTableSql . ";\n";

        file_put_contents($this->tableFile, $tableBackupContent);
        $this->log("Table structure backed up successfully");
    }

    private function backupTableData()
    {
        $rowCount = DB::table($this->tableName)->count();

        if ($rowCount === 0) {
            $this->log("Table '{$this->tableName}' is empty. Skipping data backup.");
            file_put_contents($this->dataFile, "-- No data to backup\n");
            return;
        }

        $this->log("Starting data backup. Total rows: $rowCount");

        $data = DB::table($this->tableName)->get();
        $firstRow = $data->first();

        if (!$firstRow) {
            $this->log("ERROR: Unable to get table structure");
            throw new \Exception('Unable to get table structure');
        }

        $this->log("Columns: " . implode(', ', array_keys((array) $firstRow)));

        $columns = array_map(function ($col) {
            return "`$col`";
        }, array_keys((array) $firstRow));

        $sql = "INSERT INTO `{$this->tableName}` (" . implode(', ', $columns) . ") VALUES ";

        $processedRows = 0;
        $valuesList = [];

        foreach ($data as $row) {
            $values = array_map(function ($value) {
                if ($value === null)
                    return 'NULL';
                return is_numeric($value) ? $value : "'" . addslashes($value) . "'";
            }, (array) $row);

            $valuesList[] = "(" . implode(", ", $values) . ")";

            if (count($valuesList) >= 1000) {
                file_put_contents($this->dataFile, $sql . implode(",\n", $valuesList) . ";\n\n", FILE_APPEND);
                $processedRows += count($valuesList);
                $this->log("Backed up $processedRows of $rowCount rows");
                $valuesList = [];
            }
        }

        if (!empty($valuesList)) {
            file_put_contents($this->dataFile, $sql . implode(",\n", $valuesList) . ";\n", FILE_APPEND);
            $processedRows += count($valuesList);
        }

        $this->log("Data backup completed. Total rows backed up: $processedRows");

        $fileSize = round(filesize($this->dataFile) / 1024 / 1024, 2);
        $this->log("Data backup file size: {$fileSize}MB");
    }

    private function dropTable()
    {
        Schema::dropIfExists($this->tableName);
        $this->log("Table dropped successfully");
    }

    private function restoreTableStructure()
    {
        if (!file_exists($this->tableFile)) {
            $this->log("ERROR: Table backup file not found");
            throw new \Exception("Table backup file not found: {$this->tableFile}");
        }

        $this->log("Found table backup file");

        $createTableSql = file_get_contents($this->tableFile);
        DB::unprepared($createTableSql);

        $this->log("Table structure restored successfully");
    }

    private function restoreTableData()
    {
        if (!file_exists($this->dataFile)) {
            $this->log("WARNING: Data backup file not found. Table restored with empty data.");
            return;
        }

        $fileSize = round(filesize($this->dataFile) / 1024 / 1024, 2);
        $this->log("Found data backup file, size: {$fileSize}MB");

        $content = file_get_contents($this->dataFile);

        if (trim($content) === '-- No data to backup') {
            $this->log("No data to restore (table was empty)");
            return;
        }

        $content = str_replace('INSERT INTO', 'INSERT IGNORE INTO', $content);
        DB::unprepared($content);

        $restoredCount = DB::table($this->tableName)->count();
        $this->log("Data restore completed. Total rows restored: $restoredCount");
    }

    /**
     * Execute table backup and drop
     */
    protected function executeDropTable(string $tableName, string $timestamp)
    {
        $this->initializeBackup($tableName, $timestamp);
        $this->ensureBackupDirectory();
        $this->removeOldBackupFiles();

        try {
            if (!Schema::hasTable($this->tableName)) {
                $this->log("Table '{$this->tableName}' does not exist. Skipping migration.");
                return;
            }

            $this->log("Starting backup process");

            $this->backupTableStructure();
            $this->backupTableData();
            $this->dropTable();

        } catch (\Exception $e) {
            $this->log("ERROR: " . $e->getMessage());
            throw new \Exception('Backup failed: ' . $e->getMessage());
        }
    }

    /**
     * Execute table restore
     */
    protected function executeRestoreTable(string $tableName, string $timestamp)
    {
        $this->initializeBackup($tableName, $timestamp);
        $this->log("Starting restore process");

        try {
            $this->restoreTableStructure();
            $this->restoreTableData();
        } catch (\Exception $e) {
            $this->log("ERROR during restore: " . $e->getMessage());
            throw $e;
        }
    }
}