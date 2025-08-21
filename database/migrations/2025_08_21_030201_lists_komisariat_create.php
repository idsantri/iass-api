<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lists_komisariat', function (Blueprint $table) {
            $table->string('id', 15)->primary();
            $table->string('wilayah_id', 10);
            $table->string('name', 100);

            $table->timestamp('created_at')->useCurrent();
            $table->string('created_by', 100)->nullable();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_by', 100)->nullable();

            $table->foreign('wilayah_id', 'fk_lists_komisariat__wilayah_id')
                ->references('id')->on('lists_wilayah')
                ->onDelete('restrict')->onUpdate('cascade');

            $table->unique(["wilayah_id", "name"], "unique__lists_komisariat__wilayah_id__name");
        });

        DB::table('lists_komisariat')
            ->insert(
                [
                    [
                        'id' => 'bkl-arb',
                        'wilayah_id' => 'bkl',
                        'name' => 'Arosbaya',
                    ],
                    [
                        'id' => 'bkl-sch',
                        'wilayah_id' => 'bkl',
                        'name' => 'Socah',
                    ],
                ]
            );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lists_komisariat');
    }
};
