<?php

namespace App\Models;

use App\Policies\NotePolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $activity_id
 */

#[UsePolicy(NotePolicy::class)]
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
            'activity_id' => 'required',
            'title' => 'required|string',
            'content' => 'required|string',
        ];
    }
}
