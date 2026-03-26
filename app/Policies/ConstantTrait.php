<?php
namespace App\Policies;

trait ConstantTrait
{
    private const ROLE_WILAYAH = 'Pengurus Wilayah';
    private const ROLE_KOMISARIAT = 'Pengurus Komisariat';
    private const ROLE_BANSUS = 'Bansus';

    private array $roleMap = [
        'Wilayah' => self::ROLE_WILAYAH,
        'Komisariat' => self::ROLE_KOMISARIAT,
        'Bansus' => self::ROLE_BANSUS,
    ];

    // Konstanta pesan error
    private const ERROR_LOCKED = 'Akses ditolak: kegiatan ini sudah terkunci';
    private const ERROR_ROLE = 'Akses ditolak: peran tidak sesuai dengan lingkup kegiatan';
    private const ERROR_KOMISARIAT = 'Akses ditolak: komisariat tidak sesuai';
    private const ERROR_ROLE_WILAYAH = 'Akses ditolak: peran tidak sesuai untuk lingkup Wilayah';
    private const ERROR_ROLE_KOMISARIAT = 'Akses ditolak: bukan peran Komisariat';
    private const ERROR_ROLE_BANSUS = 'Akses ditolak: bukan peran Bansus';
    private const ERROR_NOT_BANSUS = 'Akses ditolak: hanya anggota Bansus yang dapat melakukan absensi';
    private const ERROR_UNKNOWN_SCOPE = 'Akses ditolak: lingkup kegiatan tidak dikenal';
    private const ERROR_DELETE_WILAYAH = 'Akses ditolak: hanya Admin yang dapat menghapus data absen pada lingkup Wilayah';
}