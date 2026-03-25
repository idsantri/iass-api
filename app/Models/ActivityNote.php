<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
/**
 * @property int $id
 * @property int $activity_id
 */

class ActivityNote extends Model
{
    use HideFieldsTrait, UserByTrait;

    protected $table = 'activity_notes';
    protected $guarded = [];
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    public static function rules()
    {
        return [
            'activity_id' => 'required|exists:activities,id',
            'title' => 'required|string',
            'content' => 'required|string',
        ];
    }
}
