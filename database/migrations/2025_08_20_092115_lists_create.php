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
        Schema::dropIfExists('lists');
        Schema::create('lists', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50);
            $table->string('val0', 255);
            $table->string('val1', 255)->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->string('created_by', 100)->nullable();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_by', 100)->nullable();

            $table->index('key', 'index_lists_key');
            $table->unique(['key', 'val0'], 'unique_lists_key_val0');
        });
        DB::table('lists')
            ->insert([
                [
                    'key' => 'status',
                    'val0' => 'Aktif',
                ],
                [
                    'key' => 'status',
                    'val0' => 'Nonaktif',
                ],
                [
                    'key' => 'status',
                    'val0' => 'Wafat',
                ],
            ]);
        DB::table('lists')
            ->insert([
                [
                    'key' => 'komisariat',
                    'val0' => 'Arosbaya',
                ],
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lists');
    }
};
