<?php
namespace App\Models;
trait HideFieldsTrait
{
    /**
     * Method ini akan otomatis dipanggil oleh Laravel Eloquent
     * Format: initialize + NamaTrait
     * 
     * Pada model, tetap bisa menambahkan field hidden lain tanpa menimpanya, seperti:
     * protected $hidden = ['password'];
     */

    public function initializeHideFieldsTrait()
    {
        // Menambahkan field ke array hidden yang sudah ada tanpa menimpanya
        $this->hidden = array_merge($this->hidden, [
            'created_at',
            'created_by',
            'updated_at',
            'updated_by',
        ]);
    }

}