<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ActivityAbsence extends Model
{
    protected $table = 'activity_absences';
    protected $guarded = ['id', 'hadir'];
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $casts = [
        'hadir' => 'boolean',
        'hadir_at' => 'datetime'
    ];

    public static function reportByActivityId($activity_id)
    {
        return DB::select(
            "SELECT m.komisariat,
                        COUNT(a.id) AS jumlah,
                        SUM(IF(a.hadir, 1, 0)) AS hadir
                    FROM activity_absences AS a
                    JOIN members AS m ON a.member_id = m.id AND a.activity_id=$activity_id
                    GROUP BY m.komisariat
                    ORDER BY m.komisariat;"
        );
    }

    public static function AbsenceByActivityId($activity_id): Builder
    {
        return self::join('members', 'activity_absences.member_id', '=', 'members.id')
            ->select([
                'activity_absences.id',
                'activity_id',
                'member_id',
                'hadir',
                'keterangan',
                'komisariat',
                'nama',
                'kelompok'
            ])->orderBy('komisariat')->orderBy('kelompok')->orderBy('nama')
            ->where('activity_absences.activity_id', $activity_id);
    }
}
