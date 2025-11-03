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
        Schema::create('activity_absences', function (Blueprint $table) {
            $fk_activity = 'fk__activity_absences__activities';
            $fk_member = 'fk__activity_absences__members';

            $table->id();
            $table->bigInteger('activity_id')->unsigned()->index($fk_activity);
            $table->bigInteger('member_id')->unsigned()->index($fk_member);
            $table->boolean('hadir')->default(false);
            $table->string('keterangan')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->string('created_by', 100)->nullable();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            $table->string('updated_by', 100)->nullable();

            $table->unique(['activity_id', 'member_id'], 'unique__activity_member');
            $table->foreign('activity_id', $fk_activity)
                ->on('activities')->references('id')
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
        Schema::dropIfExists('activity_absences');
    }
};
