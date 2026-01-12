<?php

use App\Utils\MigrationBackupTableTrait;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    private $table = 'nks_absences';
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
