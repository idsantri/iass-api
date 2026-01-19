<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BansusStatus extends Model
{
    protected $table = 'bansus_statuses';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;
    protected $guarded = [];

    public function bansus()
    {
        return $this->belongsTo(Bansus::class, 'bansus_id', 'id');
    }
}
