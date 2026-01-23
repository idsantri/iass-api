<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->string('th_ajaran_h', 9)->nullable()->after('id');
            // $table->boolean('limited')->default(false)->after('locked');
            // $table->string('keterangan')->nullable()->after('limited');
        });

        DB::unprepared(
            "UPDATE activities SET th_ajaran_h = get_th_ajaran_h(tgl_h);"
        );

        Schema::table('activities', function (Blueprint $table) {
            $table->string('th_ajaran_h', 9)->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn('th_ajaran_h');
            // $table->dropColumn('limited');
            // $table->dropColumn('keterangan');
        });
    }
};
