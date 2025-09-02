<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->bigInteger('id', false, true)->primary();

            // personal information
            $table->string('nama', 100);
            $table->string('nik', 16)->nullable();
            $table->string('tmp_lahir', 100)->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->string('avatar')->nullable();

            // address fields
            $table->string('jl', 255)->nullable();
            $table->tinyInteger('rt')->nullable()->default(1);
            $table->tinyInteger('rw')->nullable()->default(1);
            $table->string('desa', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kabupaten', 100)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kode_pos', 5)->nullable();

            // contact information
            $table->string('no_hp', 16)->nullable();
            $table->string('email', 100)->nullable();

            // IASS
            $table->boolean('alumni')->default(true);
            $table->string('th_berhenti', 4)->nullable();
            $table->string('wilayah', 50)->nullable();
            $table->string('komisariat', 50)->nullable();
            $table->string('kelompok', 50)->nullable();

            // timestamps
            $table->timestamp('created_at')->useCurrent();
            $table->string('created_by', 100)->nullable();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_by', 100)->nullable();

            $table->unique('nik', 'members_nik_unique');
            $table->index('komisariat', 'members_komisariat_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
