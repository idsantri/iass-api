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

        Schema::create('komisariat_activity_absences', function (Blueprint $table) {
            $fk_act_kom = 'fk_kom_act_absences__komisariat_activities';
            $fk_member = 'fk_kom_act_absences__member';

            $table->id();
            $table->bigInteger('activity_id')->unsigned()->index($fk_act_kom);
            $table->bigInteger('member_id')->unsigned()->index($fk_member);
            $table->boolean('hadir')->default(false);
            $table->string('keterangan')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->string('created_by', 100)->nullable();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_by', 100)->nullable();

            $table->unique(['activity_id', 'member_id'], 'unique__kom_act_absences__member');
            $table->foreign('activity_id', $fk_act_kom)
                ->on('komisariat_activities')->references('id')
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
        Schema::dropIfExists('komisariat_activity_absences');
    }
};
