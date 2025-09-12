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

        Schema::create('nks_notes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('nks_id')->unsigned();
            $table->string('title');
            $table->text('content');

            $table->timestamp('created_at')->useCurrent();
            $table->string('created_by', 100)->nullable();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_by', 100)->nullable();

            $table->foreign('nks_id', 'fk__nks_notes__nks')
                ->on('nks')->references('id')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nks_notes');
    }
};
