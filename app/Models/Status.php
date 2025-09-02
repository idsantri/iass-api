<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table = 'statuses';
    protected $guarded = [];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public static function statusMax($member_id = null)
    {
        if ($member_id) {
            return DB::table('statuses_max')
                ->where('member_id', $member_id);
        }
        return DB::table('statuses_max');
    }

    public static function getAktif()
    {
        return DB::table('statuses_max')
            ->where('status_max', 'Aktif');
    }
}
