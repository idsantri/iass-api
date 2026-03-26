<?php
namespace App\Policies;

trait RoleTrait
{
    private const ROLE_WILAYAH = 'Pengurus Wilayah';
    private const ROLE_KOMISARIAT = 'Pengurus Komisariat';
    private const ROLE_BANSUS = 'Bansus';

    private array $roleMap = [
        'Wilayah' => self::ROLE_WILAYAH,
        'Komisariat' => self::ROLE_KOMISARIAT,
        'Bansus' => self::ROLE_BANSUS,
    ];
}