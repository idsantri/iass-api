<?php

namespace App\Utils;

use DateTime;
use App\Utils\DateMasehi;

class DateHijri
{
    public static function namaBulan($inputMonth): string
    {
        $month = '';
        $caseMonth = intval($inputMonth);
        switch ($caseMonth) {
            case 1:
                $month = 'Muharram';
                break;
            case 2:
                $month = 'Shafar';
                break;
            case 3:
                $month = 'Rabiul Awal';
                break;
            case 4:
                $month = 'Rabiul Akhir';
                break;
            case 5:
                $month = 'Jumadal Ula';
                break;
            case 6:
                $month = 'Jumadal Akhirah';
                break;
            case 7:
                $month = 'Rajab';
                break;
            case 8:
                $month = 'Syaban';
                break;
            case 9:
                $month = 'Ramadan';
                break;
            case 10:
                $month = 'Syawal';
                break;
            case 11:
                $month = 'Dzul Qadah';
                break;
            case 12:
                $month = 'Dzul Hijjah';
                break;
            default:
                $month = '?';
        }
        return $month;
    }

    public static  function formatLongDate($inputDate, $flag_H = false): string
    {
        if (!$inputDate)
            return '-';
        $cleanInput = preg_replace('/[^0-9]/', '', $inputDate);

        $dd = substr($cleanInput, 6, 2);
        $mm = substr($cleanInput, 4, 2);
        $yy = substr($cleanInput, 0, 4);
        if (strlen($cleanInput) != 8 || $dd < 1 || $mm < 1 || $yy < 1) {
            return 'Format salah!';
        }
        $result = $dd . ' ' . self::namaBulan($mm) . ' ' . $yy;

        if ($flag_H) {
            $result .= " H";
        }
        return $result;
    }

    public static function formatShortDate($inputDate): string
    {
        if (!$inputDate)
            return '-';
        $cleanInput = preg_replace('/[^0-9]/', '', $inputDate);

        $dd = substr($cleanInput, 6, 2);
        $mm = substr($cleanInput, 4, 2);
        $yy = substr($cleanInput, 0, 4);
        if (strlen($cleanInput) != 8 || $dd < 1 || $mm < 1 || $yy < 1) {
            return 'Format salah!';
        }
        $result = $dd . '-' . $mm . '-' . $yy;
        return $result;
    }

    public static function m2h($inputMasehi, $koreksi = 0): string
    {
        if (!DateMasehi::isDate($inputMasehi)) {
            return '';
        }
        $mData = new DateTime($inputMasehi);
        $mData->modify("+$koreksi day");

        $mThn = $mData->format('Y');
        $mBln = $mData->format('n');
        $mTgl = $mData->format('j');

        $okt15th1582 = 0;

        if ($mThn % 4 === 0) {
            if ($mThn % 100 !== 0 || ($mThn % 400 === 0)) {
                $mKabisat = 1;
            } else {
                $mKabisat = 0;
            }
        } else {
            $mKabisat = 0;
        }

        if ($mBln < 3) {
            $mThn -= 1;
            $mBln += 12;
        }

        if ($mThn > 1582 || ($mThn === 1582 && $mBln * 31 - ($mKabisat === 1 ? 5 : 6) >= 287)) {
            $okt15th1582 = 2 - floor($mThn / 100) + floor(floor($mThn / 100) / 4);
        }

        $hasil1 = floor(365.25 * $mThn) + floor(30.6001 * ($mBln + 1)) + $mTgl + $okt15th1582 - 428;
        $hasil2 = $hasil1 - 227016;
        $hThn = round($hasil2 / 354.3671 + 0.5);
        $hasil3 = $hasil2 + 1 - floor($hasil2 / 354.3671) * 354.3671;

        if (
            $hThn % 30 === 2 ||
            $hThn % 30 === 5 ||
            $hThn % 30 === 7 ||
            $hThn % 30 === 10 ||
            $hThn % 30 === 13 ||
            $hThn % 30 === 15 ||
            $hThn % 30 === 18 ||
            $hThn % 30 === 21 ||
            $hThn % 30 === 24 ||
            $hThn % 30 === 26 ||
            $hThn % 30 === 29
        ) {
            $hKabisat = 1;
        } else {
            $hKabisat = 0;
        }

        switch (true) {
            case $hasil3 <= 30:
                $hBln = 1;
                $hTgl = round($hasil3 + 0.5);
                break;
            case $hasil3 <= 59:
                $hBln = 2;
                $hTgl = round($hasil3 + 0.5) - 30;
                break;
            case $hasil3 <= 89:
                $hBln = 3;
                $hTgl = round($hasil3 + 0.5) - 59;
                break;
            case $hasil3 <= 118:
                $hBln = 4;
                $hTgl = round($hasil3 + 0.5) - 89;
                break;
            case $hasil3 <= 148:
                $hBln = 5;
                $hTgl = round($hasil3 + 0.5) - 118;
                break;
            case $hasil3 <= 177:
                $hBln = 6;
                $hTgl = round($hasil3 + 0.5) - 148;
                break;
            case $hasil3 <= 207:
                $hBln = 7;
                $hTgl = round($hasil3 + 0.5) - 177;
                break;
            case $hasil3 <= 236:
                $hBln = 8;
                $hTgl = round($hasil3 + 0.5) - 207;
                break;
            case $hasil3 <= 266:
                $hBln = 9;
                $hTgl = round($hasil3 + 0.5) - 236;
                break;
            case $hasil3 <= 295:
                $hBln = 10;
                $hTgl = round($hasil3 + 0.5) - 266;
                break;
            case $hasil3 <= 325:
                $hBln = 11;
                $hTgl = round($hasil3 + 0.5) - 295;
                break;
            default:
                $hBln = 12;
                $hTgl = round($hasil3 + 0.5) - (325 + $hKabisat);
        }

        if ($hTgl > 30) {
            $hTgl = $hTgl - 30;
            if ($hBln < 12) {
                $hBln = $hBln + 1;
            } else {
                $hBln = 1;
                $hThn = $hThn + 1;
            }
        }

        if ($hTgl < 1 && $hBln < 1) {
            $hTgl = 30;
            $hBln = 12;
        }

        if ($hTgl < 1) {
            $hTgl = 1;
        }

        return sprintf('%04d%02d%02d', $hThn, $hBln, $hTgl);
    }
}
