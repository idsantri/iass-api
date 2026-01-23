<?php
namespace App\Models;

use Illuminate\Support\Facades\Auth;

trait UserByTrait
{
    // method to boot the trait
    // must be called in the model's boot method
    // function name must be boot + TraitName

    public static function bootUserByTrait()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->created_by = Auth::user()->email;
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::user()->email;
            }
        });
    }
}
