<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomisariatActivity extends Model
{
    protected $table = 'komisariat_activities';
    protected $guarded = [];
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    public static function rules($id = null)
    {
        return [
            'tgl_h' => (!$id ? 'required' : 'sometimes|filled') . '|digits:8',
            'tgl_m' => (!$id ? 'required' : 'sometimes|filled') . '|date',
            'nama' => (!$id ? 'required' : 'sometimes|filled') . '|string',
            'komisariat' => (!$id ? 'required' : 'sometimes|filled') . '|string',
            'lokasi' => 'nullable|string',
            'locked' => 'nullable|boolean',
        ];
    }
}
