<?php

use App\Utils\DropTableWithBackup;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private $table = 'nks_notes';
    private $time = '2025_11_03';

    use DropTableWithBackup;

    public function up(): void
    {
        $this->executeDropTable($this->table, $this->time);
    }

    public function down(): void
    {
        $this->executeRestoreTable($this->table, $this->time);
    }
};