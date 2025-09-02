<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class NksAbsence extends Model
{
    protected $table = 'nks_absences';
    protected $guarded = [];
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    public static function reportByNksId($nks_id)
    {
        return DB::select(
            "SELECT m.komisariat,
                        COUNT(a.id) AS jumlah,
                        SUM(IF(a.hadir, 1, 0)) AS hadir
                    FROM nks_absences AS a
                    JOIN members AS m ON a.member_id = m.id AND a.nks_id=$nks_id
                    GROUP BY m.komisariat
                    ORDER BY m.komisariat;"
        );
    }

    public static function AbsenceByNksId($nks_id): Builder
    {
        return self::join('members', 'nks_absences.member_id', '=', 'members.id')
            ->select([
                'nks_absences.id',
                'nks_id',
                'member_id',
                'hadir',
                'keterangan',
                'komisariat',
                'nama',
                'kelompok'
            ])->orderBy('komisariat')->orderBy('kelompok')->orderBy('nama')
            ->where('nks_absences.nks_id', $nks_id);
    }
}
