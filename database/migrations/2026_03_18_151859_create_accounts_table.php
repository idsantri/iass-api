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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();

            $table->string('nama', 100);
            $table->string('lingkup', 50);
            $table->string('komisariat', 50)->nullable();
            $table->string('slug', 255);
            // $table->string('slug', 255)->storedAs("LOWER(CONCAT_WS('#', REPLACE(lingkup, ' ', '-'), REPLACE(nama, ' ', '-'), REPLACE(komisariat, ' ', '-')))");
            $table->boolean('private')->default(true);
            $table->boolean('active')->default(true);

            $table->timestamp('created_at')->useCurrent();
            $table->string('created_by', 100)->nullable();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_by', 100)->nullable();

            $table->unique(['slug'], 'accounts_slug_unique');
            $table->index(['lingkup'], 'accounts_lingkup_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
