<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Schema::dropIfExists('lists_provinsi');
        $sql1 = file_get_contents(database_path('sql/seeds/lists-provinsi.sql'));
        DB::unprepared($sql1);

        // Schema::dropIfExists('lists_kabupaten');
        $sql2 = file_get_contents(database_path('sql/seeds/lists-kabupaten.sql'));
        DB::unprepared($sql2);

        // Schema::dropIfExists('lists_kecamatan');
        $sql3 = file_get_contents(database_path('sql/seeds/lists-kecamatan.sql'));
        DB::unprepared($sql3);

        // Schema::dropIfExists('lists_desa');
        $sql4 = file_get_contents(database_path('sql/seeds/lists-desa.sql'));
        DB::unprepared($sql4);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lists_desa');
        Schema::dropIfExists('lists_kecamatan');
        Schema::dropIfExists('lists_kabupaten');
        Schema::dropIfExists('lists_provinsi');
    }
};
