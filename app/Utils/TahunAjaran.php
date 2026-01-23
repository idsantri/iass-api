<?php

namespace App\Utils;

class TahunAjaran
{
    /**
     * @param string|int $dateHijri
     * @return string
     */
    public static function getHijri(string|int $dateHijri): string
    {
        $bulan = substr($dateHijri, 4, 2);
        $tahun = substr($dateHijri, 0, 4);
        $tahun1 = 0;
        $tahun2 = 0;
        if (strlen($dateHijri) != 8 || !ctype_digit($dateHijri) || $bulan == 0 || $tahun == 0 || $bulan > 12) {
            return '';
        }
        if ($bulan <= 9) {
            $tahun1 = $tahun - 1;
            $tahun2 = $tahun;
        } else {
            $tahun1 = $tahun;
            $tahun2 = $tahun + 1;
        }
        return $tahun1 . '-' . $tahun2;
    }
}
