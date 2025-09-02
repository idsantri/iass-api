<?php

namespace App\Models;

use App\Utils\DateHijri;
use App\Utils\TahunAjaran;
use Illuminate\Database\Eloquent\Model;

class Nks extends Model
{
    protected $table = 'nks';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = false;
    protected $guarded = [];

    protected $appends = ['th_ajaran_h', 'tahun_bulan'];

    public function getThAjaranHAttribute()
    {
        return $this->tgl_h ? TahunAjaran::getHijri($this->tgl_h) : '';
    }

    public function getTahunBulanAttribute()
    {
        return   substr($this->tgl_h, 0, 4) . ' ' . DateHijri::namaBulan(substr($this->tgl_h, 4, 2));
    }

    public static function rules($id = null)
    {
        return [
            'id' => 'required|digits:6|unique:nks,id,' . $id,
            'tgl_h' => 'required|digits:8',
            'tgl_m' => 'required|date',
            'komisariat' => 'required|string',
            'lokasi' => 'nullable|string',
            'locked' => 'nullable|boolean',
        ];
    }
}
