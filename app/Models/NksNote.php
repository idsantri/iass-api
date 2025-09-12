<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NksNote extends Model
{
    protected $table = 'nks_notes';
    protected $guarded = [];
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    public static function rules()
    {
        return [
            'nks_id' => 'required|exists:nks,id',
            'title' => 'required|string',
            'content' => 'required|string',
        ];
    }
}
