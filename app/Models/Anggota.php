<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Anggota extends Model
{
    protected $table = "anggota";
    protected $guarded = [];
    public $incrementing = false;

    protected static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            Status::create([
                'anggota_id' => $model->id,
                'status' => 'Aktif'
            ]);
        });
    }

    protected function avatar(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value ? url($value) : null,
        );
    }

    public function status()
    {
        return $this->hasMany(Status::class, 'anggota_id', 'id');
    }

    public static function maxStatus(): Builder
    {
        return self::leftJoin('status_max', 'anggota.id', '=', 'status_max.anggota_id')
            ->select('anggota.*', 'status_max.status as status');
    }
}
