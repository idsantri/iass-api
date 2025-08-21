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
        Schema::create("lists_kelompok", function (Blueprint $table) {
            $table->string("id", 20)->primary();
            $table->string("komisariat_id", 15);
            $table->string("name", 100);

            $table->timestamp("created_at")->useCurrent();
            $table->string("created_by", 100)->nullable();
            $table->timestamp("updated_at")->nullable()->useCurrentOnUpdate();
            $table->string("updated_by", 100)->nullable();

            $table->foreign("komisariat_id", 'fk_lists_kelompok__komisariat_id')
                ->references("id")->on("lists_komisariat")
                ->onDelete("restrict")->onUpdate("cascade");
            $table->unique(["komisariat_id", "name"], "unique__lists_kelompok__komisariat_id__name");
        });

        DB::table('lists_kelompok')->insert(
            [
                [
                    'id' => 'bkl-arb-001',
                    'komisariat_id' => 'bkl-arb',
                    'name' => 'Glagga I',
                ],
                [
                    'id' => 'bkl-sch-002',
                    'komisariat_id' => 'bkl-arb',
                    'name' => 'Glagga II',
                ],
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
