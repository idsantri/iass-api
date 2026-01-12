<?php

namespace App\Utils;

trait MigrationBackupTableTrait
{
    /**
     * Execute table backup and drop
     */
    protected function executeBackupAndDrop(string $tableName, string $timestamp)
    {
        $backup = new MigrationBackupTable($tableName, $timestamp);
        $backup->backupAndDrop();
    }

    /**
     * Execute table restore
     */
    protected function executeRestore(string $tableName, string $timestamp)
    {
        $backup = new MigrationBackupTable($tableName, $timestamp);
        $backup->restore();
    }
}