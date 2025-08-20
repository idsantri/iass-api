<?php

namespace App\Utils;


class Numbers
{
    public static function digitNumber($value, string|null $flag = 'Rp. '): string
    {
        if (!is_numeric($value)) {
            $n = 0;
        } else {
            $n = (float) $value;
        }
        return $flag . number_format($n, 0, '.', '.');
    }

    public static function numbersOnly($inputString)
    {
        return preg_replace('/[^0-9]/', '', $inputString);
    }

    public static function terbilang($angka)
    {
        // deklarasikan tipe data parameter menjadi float / double
        $angka = (float) $angka;
        $bilangan = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
        $result = '';
        if ($angka < 12) {
            $result = $bilangan[$angka];
        } else if ($angka < 20) {
            $result = $bilangan[$angka - 10] . ' Belas';
        } else if ($angka < 100) {
            $hasil_bagi = intval($angka / 10);
            $hasil_mod = $angka % 10;
            $result = sprintf('%s Puluh %s', $bilangan[$hasil_bagi], $bilangan[$hasil_mod]);
        } else if ($angka < 200) {
            $result = sprintf('Seratus %s', self::terbilang($angka - 100));
        } else if ($angka < 1000) {
            $hasil_bagi = intval($angka / 100);
            $hasil_mod = $angka % 100;
            $result = sprintf('%s Ratus %s', $bilangan[$hasil_bagi], self::terbilang($hasil_mod));
        } else if ($angka < 2000) {
            $result  = sprintf('Seribu %s', self::terbilang($angka - 1000));
        } else if ($angka < 1000000) {
            $hasil_bagi = intval($angka / 1000);
            $hasil_mod = $angka % 1000;
            $result =  sprintf('%s Ribu %s', self::terbilang($hasil_bagi), self::terbilang($hasil_mod));
        } else if ($angka < 1000000000) {
            $hasil_bagi = intval($angka / 1000000);
            $hasil_mod = $angka % 1000000;
            $result =  sprintf('%s Juta %s', self::terbilang($hasil_bagi), self::terbilang($hasil_mod));
        } else if ($angka < 1000000000000) {
            $hasil_bagi = intval($angka / 1000000000);
            $hasil_mod = fmod($angka, 1000000000);
            $result = sprintf('%s Milyar %s', self::terbilang($hasil_bagi), self::terbilang($hasil_mod));
        } else if ($angka < 1000000000000000) {
            $hasil_bagi = $angka / 1000000000000;
            $hasil_mod = fmod($angka, 1000000000000);
            $result =  sprintf('%s Triliun %s', self::terbilang($hasil_bagi), self::terbilang($hasil_mod));
        } else {
            $result = 'Data Salah';
        }
        return trim(str_replace('  ', ' ', $result));
    }
}
