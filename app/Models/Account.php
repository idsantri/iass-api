<?php

namespace App\Models;

use App\Policies\AccountPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $slug
 * @property string $lingkup
 * @property string $nama
 * @property string $komisariat
 * @property boolean $private
 * @property boolean $active
 */

#[UsePolicy(AccountPolicy::class)]
class Account extends Model
{
    use HideFieldsTrait, UserByTrait;

    protected $table = 'accounts';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;
    protected $guarded = ['id', 'slug'];
    protected $casts = [
        'private' => 'boolean',
        'active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function ($model) {
            $parts = [
                str_replace(' ', '-', $model->lingkup),
                str_replace(' ', '-', $model->komisariat ?? '-'),
                str_replace(' ', '-', $model->nama),
            ];
            $model->slug = strtolower(implode('~', array_filter($parts)));
        });
    }

    public function cashFlow()
    {
        return $this->hasMany(CashFlow::class, 'rekening', 'slug');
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

    public static function rules()
    {
        return [
            'lingkup' => 'required|string',
            'nama' => 'required|string',
            'komisariat' => 'nullable|string',
            'private' => 'nullable|boolean',
            'active' => 'nullable|boolean',
        ];
    }
}
