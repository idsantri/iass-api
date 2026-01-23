<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

/**
 * Summary of Status
 * @property int $id
 * @property int|string $member_id
 * @property Carbon $created_at
 */
class Status extends Model
{
    use HideFieldsTrait, UserByTrait;

    protected $table = 'statuses';
    protected $guarded = [];

    protected $appends = ['cr_at'];

    public function getCrAtAttribute()
    {
        return $this->created_at;
    }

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
