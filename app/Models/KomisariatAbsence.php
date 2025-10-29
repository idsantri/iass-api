<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class KomisariatAbsence extends Model
{
    protected $table = 'komisariat_activity_absences';
    protected $guarded = [];
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    public static function reportByActivityId($activity_id)
    {
        return DB::select(
            "SELECT m.komisariat,
                        COUNT(a.id) AS jumlah,
                        SUM(IF(a.hadir, 1, 0)) AS hadir
                    FROM komisariat_activity_absences AS a
                    JOIN members AS m ON a.member_id = m.id AND a.activity_id=$activity_id
                    GROUP BY m.komisariat
                    ORDER BY m.komisariat;"
        );
    }

    public static function AbsenceByActivityId($activity_id): Builder
    {
        return self::join('members', 'komisariat_activity_absences.member_id', '=', 'members.id')
            ->select([
                'komisariat_activity_absences.id',
                'activity_id',
                'member_id',
                'hadir',
                'keterangan',
                'komisariat',
                'nama',
                'kelompok'
            ])->orderBy('komisariat')->orderBy('kelompok')->orderBy('nama')
            ->where('komisariat_activity_absences.activity_id', $activity_id);
    }
}
