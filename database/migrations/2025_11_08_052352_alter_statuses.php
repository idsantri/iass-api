<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('statuses', function (Blueprint $table) {
            // Drop foreign key constraint
            $table->dropForeign('fk_statuses_members');
        });

        Schema::table('statuses', function (Blueprint $table) {
            // Re-add foreign key with RESTRICT on delete
            $table->foreign('member_id', 'fk_statuses_members')
                ->references('id')->on('members')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('statuses', function (Blueprint $table) {
            $table->dropForeign('fk_statuses_members');
        });

        Schema::table('statuses', function (Blueprint $table) {
            $table->foreign('member_id', 'fk_statuses_members')
                ->references('id')->on('members')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

};
