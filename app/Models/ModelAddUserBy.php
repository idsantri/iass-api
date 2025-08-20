<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class ModelAddUserBy extends Model
{
    protected static function boot()
    {
        parent::boot();

        // Event before insert
        static::creating(function ($model) {
            // Mengambil pengguna yang sedang login
            $user = Auth::user();
            // Mengisi kolom created_by dengan email pengguna
            $model->created_by = $user->email ?? 'system|seeder';
        });

        // Event before update
        static::updating(function ($model) {
            // Mengambil pengguna yang sedang login
            $user = Auth::user();
            // Mengisi kolom updated_by dengan email pengguna
            $model->updated_by = $user->email ?? 'system|seeder';
        });
    }
}
