<?php

namespace App\Models;

use App\Policies\AbsencePolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Summary of ActivityAbsence
 * @property int|string $activity_id
 * @property int|string $member_id
 * @property bool $hadir
 * @property \Illuminate\Support\Carbon $hadir_at
 * @property string $keterangan
 */

#[UsePolicy(AbsencePolicy::class)]
class ActivityAbsence extends Model
{
    use HideFieldsTrait, UserByTrait;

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
            "SELECT
                        m.komisariat,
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
        return self::query()
            ->join('members', 'activity_absences.member_id', '=', 'members.id')
            ->where('activity_absences.activity_id', $activity_id)
            ->select([
                'activity_absences.id',
                'activity_id',
                'member_id',
                'hadir',
                'hadir_at',
                'keterangan',
                'komisariat',
                'nama',
                'kelompok'
            ])
            ->orderBy('komisariat')->orderBy('kelompok')->orderBy('nama');
    }
}
