<?php

use App\Models\Nks;
use App\Models\Activity;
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
        $nks = Nks::all();
        foreach ($nks as $n) {
            $activity = Activity::create([
                'tgl_h' => $n->tgl_h,
                'tgl_m' => $n->tgl_m,
                'lingkup' => 'Wilayah',
                'nama' => 'Ngaji Kitab Sidogiri',
                'komisariat' => $n->komisariat,
                'lokasi' => $n->lokasi,
                'locked' => $n->locked,
                'created_at' => $n->created_at,
                'created_by' => $n->created_by,
                'updated_at' => $n->updated_at,
                'updated_by' => $n->updated_by
            ]);
            $absences =
                "INSERT INTO activity_absences (activity_id, member_id, hadir, keterangan, created_at, created_by, updated_at, updated_by)
                SELECT $activity->id, member_id, hadir, keterangan, created_at, created_by, updated_at, updated_by
                FROM nks_absences as a
                WHERE a.nks_id = $n->id;";
            DB::insert($absences);

            $notes =
                "INSERT INTO activity_notes (activity_id, title, content, created_at, created_by, updated_at, updated_by)
                SELECT $activity->id, title, content, created_at, created_by, updated_at, updated_by
                FROM nks_notes as n
                WHERE n.nks_id = $n->id;";
            DB::insert($notes);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('activity_notes')->delete();
        DB::table('activity_absences')->delete();
        DB::table('activities')->delete();
    }
};
