<?php

namespace App\Models;

use App\Utils\Alamat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Summary of Activity
 * @property int $id
 * @property string $nama
 * @property string $komisariat
 * @property string $kelompok
 * @property string|null $avatar
 * @property string|null $avatar_url
 */

class Member extends Model
{
    use HideFieldsTrait, UserByTrait;

    protected $table = "members";
    protected $guarded = [];
    public $incrementing = false;

    protected $hidden = [
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            Status::create([
                'member_id' => $model->id,
                'status' => 'Aktif'
            ]);
        });
    }

    // protected function avatar(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn($value) => $value ? url($value) : null,
    //     );
    // }

    protected $appends = ['keanggotaan', 'alamat_lengkap', 'alamat_singkat', 'avatar_url'];
    public function getKeanggotaanAttribute()
    {
        if (!isset($this->attributes['alumni'])) {
            return null;
        }
        return $this->attributes['alumni'] == true ? 'IASS' : 'Sidogirian';
    }

    public function getAvatarUrlAttribute(): ?string
    {
        $avatar = $this->attributes['avatar'] ?? null;
        return $avatar ? url($avatar) : null;
    }

    public function getAlamatLengkapAttribute()
    {
        return Alamat::lengkap($this->attributes);
    }

    public function getAlamatSingkatAttribute()
    {
        return Alamat::singkat($this->attributes);
    }

    public function statuses()
    {
        return $this->hasMany(Status::class, 'member_id', 'id')
            ->orderBy('id', 'desc');
    }

    public function bansus()
    {
        return $this->hasOne(Bansus::class, 'member_id', 'id');
    }

    public static function joinStatusMax(): Builder
    {
        return self::query()->leftJoin('statuses_max', 'members.id', '=', 'statuses_max.member_id')
            ->select('members.*', 'statuses_max.status_max');
    }

    public static function rules($id = null)
    {
        return [
            'id' => 'required|integer|unique:members,id,' . $id,
            'nama' => 'required|string|min:4|max:50',
            'nik' => 'nullable|digits:16|unique:members,nik,' . $id,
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
            'email' => 'nullable|email|max:100|unique:members,email,' . $id,

            'alumni' => 'required|boolean',
            'th_berhenti' => 'nullable|digits:4',
            'wilayah' => 'required|string|max:50',
            'komisariat' => 'required|string|max:50',
            'kelompok' => 'required|string|max:50',
        ];
    }
}
