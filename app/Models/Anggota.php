<?php

namespace App\Models;

use App\Utils\Alamat;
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
    protected $appends = ['keanggotaan', 'alamat_lengkap', 'alamat_singkat'];
    public function getKeanggotaanAttribute()
    {
        return $this->attributes['iass'] == true ? 'IASS' : 'Sidogirian';
    }

    public function getAlamatLengkapAttribute()
    {
        return Alamat::lengkap($this->attributes);
    }

    public function getAlamatSingkatAttribute()
    {
        return Alamat::singkat($this->attributes);
    }

    public function status()
    {
        return $this->hasMany(Status::class, 'anggota_id', 'id');
    }

    public static function joinStatusMax(): Builder
    {
        return self::leftJoin('status_max', 'anggota.id', '=', 'status_max.anggota_id')
            ->select('anggota.*', 'status_max.status as status_max');
    }

    public static function rules($id = null)
    {
        return [
            'id' => 'required|integer|unique:anggota,id,' . $id,
            'nama' => 'required|string|min:5|max:50',
            'nik' => 'nullable|digits:16|unique:anggota,nik,' . $id,
            'tmp_lahir' => 'nullable|string|max:100',
            'tgl_lahir' => 'nullable|date',

            'jl' => 'nullable|string|max:255',
            'rt' => 'nullable|integer|min:1|max:99',
            'rw' => 'nullable|integer|min:1|max:99',
            'desa' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kabupaten' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|size:5',

            'no_hp' => 'nullable|string|max:16',
            'email' => 'nullable|email|max:100|unique:anggota,email,' . $id,

            'iass' => 'required|boolean',
            'th_berhenti' => 'nullable|digits:4',
            'wilayah' => 'required|string|max:50',
            'komisariat' => 'required|string|max:50',
            'kelompok' => 'required|string|max:50',
        ];
    }
}
