<?php

namespace App\Utils;


class Alamat
{
    public static function lengkap(array $data): string
    {
        // Ambil nilai dari array, beri default jika tidak ada
        $jl = $data['jl'] ?? '';
        $rt = $data['rt'] ?? null;
        $rw = $data['rw'] ?? null;
        $desa = $data['desa'] ?? '';
        $kecamatan = $data['kecamatan'] ?? '';
        $kabupaten = $data['kabupaten'] ?? '';
        $provinsi = $data['provinsi'] ?? '';
        $kode_pos = $data['kode_pos'] ?? '';

        // Format RT dan RW
        $erte = ($rt !== null && $rt > 0) ? 'RT ' . str_pad($rt, 3, '0', STR_PAD_LEFT) : '';
        $erwe = ($rw !== null && $rw > 0) ? 'RW ' . str_pad($rw, 3, '0', STR_PAD_LEFT) : '';

        // Gabungkan semua bagian alamat
        $alamat = implode(' ', array_filter([
            $jl,
            $erte,
            $erwe,
            $desa,
            $kecamatan,
            $kabupaten,
            $provinsi,
            $kode_pos
        ]));

        // Hilangkan spasi berlebih
        return preg_replace('/\s+/', ' ', trim($alamat));
    }

    public static function singkat(array $data): string
    {
        $desa = $data['desa'] ?? '';
        $kecamatan = $data['kecamatan'] ?? '';
        $kabupaten = $data['kabupaten'] ?? '';

        // Gabungkan semua bagian alamat
        $alamat = implode(' ', array_filter([
            $desa,
            $kecamatan,
            $kabupaten,
        ]));

        // Hilangkan spasi berlebih
        return preg_replace('/\s+/', ' ', trim($alamat));
    }
}
