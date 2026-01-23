<?php

namespace App\Models;

use App\Utils\DateHijri;
use App\Utils\TahunAjaran;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Summary of Activity
 * @property int $id
 * @property string $tgl_h
 * @property Carbon $tgl_m
 * @property string $lingkup
 * @property string $nama
 * @property string $komisariat
 * @property string $lokasi
 * @property boolean $locked
 */

class Activity extends Model
{
    use HideFieldsTrait, UserByTrait;

    protected $table = 'activities';
    protected $guarded = ['id', 'th_ajaran_h'];
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $casts = [
        'tgl_m' => 'datetime',
        // 'locked' => 'boolean',
    ];

    protected function tglM(): Attribute
    {
        return Attribute::make(
            set: function ($value) {
                $clientTimezone = request()->header('X-Timezone', 'UTC');

                return Carbon::parse($value, $clientTimezone)
                    ->setTimezone(config('app.timezone'))
                    ->toDateTimeString();
            },
        );
    }

    protected $appends = ['tahun_bulan'];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->tgl_h = $model->tgl_h ??= DateHijri::m2h($model->tgl_m);
            $model->th_ajaran_h = TahunAjaran::getHijri($model->tgl_h);
        });
    }

    public function getTahunBulanAttribute()
    {
        return substr($this->tgl_h, 0, 4) . ' ' . DateHijri::namaBulan(substr($this->tgl_h, 4, 2));
    }

    public function scopeKomisariat($query)
    {
        return $query->where('lingkup', 'Komisariat');
    }

    public function scopeWilayah($query)
    {
        return $query->where('lingkup', 'Wilayah');
    }

    public function scopeBansus($query)
    {
        return $query->where('lingkup', 'Bansus');
    }

    public static function rules($id = null)
    {
        return [
            'tgl_h' => (!$id ? 'required' : 'sometimes|filled') . '|digits:8',
            'tgl_m' => (!$id ? 'required' : 'sometimes|filled') . '|date',
            'lingkup' => (!$id ? 'required' : 'sometimes|filled') . '|string',
            'nama' => (!$id ? 'required' : 'sometimes|filled') . '|string',
            'komisariat' => (!$id ? 'required' : 'sometimes|filled') . '|string',
            'lokasi' => 'nullable|string',
            'locked' => 'nullable|boolean',
        ];
    }

}
