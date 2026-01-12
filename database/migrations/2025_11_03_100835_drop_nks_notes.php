<?php

use App\Utils\MigrationBackupTableTrait;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private $table = 'nks_notes';
    private $time = '2025_11_03';

    use MigrationBackupTableTrait;

    public function up(): void
    {
        $this->executeBackupAndDrop($this->table, $this->time);
    }

    public function down(): void
    {
        $this->executeRestore($this->table, $this->time);
    }
};