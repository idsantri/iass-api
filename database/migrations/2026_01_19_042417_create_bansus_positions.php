<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bansus_positions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('bansus_id')->unsigned();
            $table->string('jabatan', 50);
            $table->string('keterangan', 255)->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->string('created_by', 100)->nullable();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_by', 100)->nullable();

            $table->foreign('bansus_id', 'fk_positions_bansuses')
                ->references('id')->on('bansuses')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bansus_positions');
    }
};
