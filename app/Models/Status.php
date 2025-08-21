<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table = 'status';
    protected $guarded = [];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public static function statusMax($anggota_id = null)
    {
        if ($anggota_id) {
            return DB::table('status_max')
                ->where('anggota_id', $anggota_id);
        }
        return DB::table('status_max');
    }

    public function getAktif()
    {
        return DB::table('status_max')
            ->where('status', 'Aktif');
    }
}
