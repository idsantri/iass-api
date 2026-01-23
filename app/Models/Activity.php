<?php

namespace App\Models;

use Carbon\Carbon;
use App\Utils\DateHijri;
use App\Utils\TahunAjaran;
use Illuminate\Database\Eloquent\Model;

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
    use HideFieldsTrait;
    protected $table = 'activities';
    protected $guarded = ['id', 'th_ajaran_h'];
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $appends = ['tahun_bulan'];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->tgl_h = $model->tgl_h ??= DateHijri::m2h($model->tgl_m);
            $model->th_ajaran_h = TahunAjaran::getHijri($model->tgl_h);
        });
    }

    protected function casts()
    {
        return ['tgl_m' => 'datetime'];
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
