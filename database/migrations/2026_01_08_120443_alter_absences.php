<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Utils\MigrationBackupTable;

return new class extends Migration {
    private $backup;
    private $table = 'activity_absences';
    private $time = '2026_01_08';

    public function __construct()
    {
        $this->backup = new MigrationBackupTable($this->table, $this->time);
    }

    public function up(): void
    {
        // 1. Backup kondisi asli
        $this->backup->backupStructure();
        $this->backup->backupData();

        // 2. Jalankan transformasi
        Schema::table($this->table, function (Blueprint $table) {
            $table->dateTime('hadir_at')->nullable()->after('member_id');
        });

        DB::unprepared("UPDATE $this->table a SET a.hadir_at = a.created_at WHERE a.hadir=1;");

        Schema::table($this->table, function (Blueprint $table) {
            $table->dropColumn('hadir');
        });

        Schema::table($this->table, function (Blueprint $table) {
            $table->boolean('hadir')
                ->storedAs('IF(hadir_at IS NOT NULL, TRUE, FALSE)')
                ->after('member_id');
        });
    }

    public function down(): void
    {
        $this->backup->restore();
    }
};