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
        Schema::dropIfExists('bansuses');
        Schema::create('bansuses', function (Blueprint $table) {
            $table->bigInteger('id', false, true)->primary();
            $table->bigInteger('member_id')->unsigned();

            $table->timestamp('created_at')->useCurrent();
            $table->string('created_by', 100)->nullable();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_by', 100)->nullable();

            $table->unique('member_id', 'uk__bansuses__members');
            $table->foreign('member_id', 'fk__bansuses__members')
                ->references('id')->on('members')
                ->onUpdate('cascade')->onDelete('restrict');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bansuses');
    }
};
