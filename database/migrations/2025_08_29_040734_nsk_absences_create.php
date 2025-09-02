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

        Schema::create('nks_absences', function (Blueprint $table) {
            $fk_nks = 'fk_absences_nks';
            $fk_member = 'fk_absences_member';

            $table->id();
            $table->bigInteger('nks_id')->unsigned()->index($fk_nks);
            $table->bigInteger('member_id')->unsigned()->index($fk_member);
            $table->boolean('hadir')->default(false);
            $table->string('keterangan')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->string('created_by', 100)->nullable();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_by', 100)->nullable();

            $table->unique(['nks_id', 'member_id'], 'unique__nks_member');
            $table->foreign('nks_id', $fk_nks)
                ->on('nks')->references('id')
                ->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('member_id', $fk_member)
                ->on('members')->references('id')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nks_absences');
    }
};
