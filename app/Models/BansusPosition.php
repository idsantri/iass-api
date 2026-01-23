<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Summary of BansusPosition
 * @property int $id
 * @property int|string $bansus_id
 * @property Carbon $created_at
 */

class BansusPosition extends Model
{
    use HideFieldsTrait, UserByTrait;

    protected $table = 'bansus_positions';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected $appends = ['cr_at'];

    public function getCrAtAttribute()
    {
        return $this->created_at;
    }

    public function bansus()
    {
        return $this->belongsTo(Bansus::class, 'bansus_id', 'id');
    }
}
