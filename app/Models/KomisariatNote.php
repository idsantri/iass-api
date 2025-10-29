<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomisariatNote extends Model
{
    protected $table = 'komisariat_activity_notes';
    protected $guarded = [];
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    public static function rules()
    {
        return [
            'activity_id' => 'required|exists:komisariat_activities,id',
            'title' => 'required|string',
            'content' => 'required|string',
        ];
    }
}
