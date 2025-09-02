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
        Schema::create('nks', function (Blueprint $table) {
            $table->bigInteger('id', false, true)->primary();
            $table->string('tgl_h', 8);
            $table->dateTime('tgl_m');
            $table->string('komisariat', 50);
            $table->string('lokasi')->nullable();
            $table->boolean('locked')->default(false);

            $table->timestamp('created_at')->useCurrent();
            $table->string('created_by', 100)->nullable();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_by', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nks');
    }
};
