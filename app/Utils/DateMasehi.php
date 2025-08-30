<?php
namespace App\Utils;

use DateTime;
use Exception;

class DateMasehi
{

    /**
     * Summary of success
     * @param mixed $date
     * @return boolean
     */
    static function isDate($date, $format = 'Y-m-d H:i:s'): bool
    {
        // Tambahkan format alternatif untuk tanggal tanpa jam dan menit
        $alternateFormat = 'Y-m-d';

        $d = DateTime::createFromFormat($format, $date);
        $dAlternate = DateTime::createFromFormat($alternateFormat, $date);

        // Periksa apakah salah satu format valid
        return ($d && $d->format($format) == $date) || ($dAlternate && $dAlternate->format($alternateFormat) == $date);
    }

    static function namaBulan($inputMonth): string
    {
        $month = '';
        $caseMonth = intval($inputMonth);
        switch ($caseMonth) {
            case 1:
                $month = 'Januari';
                break;
            case 2:
                $month = 'Februari';
                break;
            case 3:
                $month = 'Maret';
                break;
            case 4:
                $month = 'April';
                break;
            case 5:
                $month = 'Mei';
                break;
            case 6:
                $month = 'Juni';
                break;
            case 7:
                $month = 'Juli';
                break;
            case 8:
                $month = 'Agustus';
                break;
            case 9:
                $month = 'September';
                break;
            case 10:
                $month = 'Oktober';
                break;
            case 11:
                $month = 'November';
                break;
            case 12:
                $month = 'Desember';
                break;
            default:
                $month = '';
        }
        return $month;
    }

    static function formatLongDate($inputDate, $flag_M = false, $dayName = false): string
    {
        if (!self::isDate($inputDate)) {
            return '';
        }
        $date = new DateTime($inputDate);
        $year = $date->format('Y');
        $month = self::namaBulan($date->format('m'));
        $day = $date->format('d');
        $result = "$day $month $year";

        $days = array('Ahad', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
        if ($dayName) {
            $dayOfWeek = $days[date('w', strtotime($inputDate))];
            $result = "$dayOfWeek, $day $month $year";
        }

        if ($flag_M) {
            $result .= " M";
        }
        return $result;
    }
    static function getYear($inputDate): int
    {
        $date = new DateTime($inputDate);
        $year = $date->format('Y');
        return (int) $year;
    }

    static function formatShortDate($inputDate): string
    {
        if (!self::isDate($inputDate)) {
            return '';
        }
        $date = new DateTime($inputDate);
        $yy = $date->format('Y');
        $mm = $date->format('m');
        $dd = $date->format('d');
        return "$dd-$mm-$yy";
    }

    static function getDuration($startDate, $endDate, $plus1 = false, $showAll = true)
    {
        $startDate = strtotime($startDate);
        $endDate = strtotime($endDate);
        if ($plus1) {
            $endDate = strtotime("+1 day", $endDate);
        }
        $sign = '';
        if ($startDate > $endDate) {
            $tempDate = $startDate;
            $startDate = $endDate;
            $endDate = $tempDate;
            $sign = "- ";
        }
        $iMonths = (($endDate - $startDate) / 2628000) % 12;
        $iYear = floor(($endDate - $startDate) / 31536000);
        $iDay = floor(($endDate - $startDate) / 86400) % 30;
        $result = $sign . $iYear . " tahun, " . $iMonths . " bulan, " . $iDay . " hari";
        if (!$showAll) {
            if ($iYear == 0) {
                $result = str_replace("0 tahun, ", "", $result);
            }
            if ($iMonths == 0) {
                $result = str_replace("0 bulan, ", "", $result);
            }
            if ($iDay == 0) {
                $result = str_replace("0 hari", "", $result);
            }
            if (substr($result, -2) == ", ") {
                $result = substr($result, 0, -2) . "";
            }
            if ($result == "") {
                $result = "0 hari";
            }
        }
        return $result;
    }
    static function getDateDuration($startDate, $endDate): string
    {
        if ($startDate == $endDate) {
            return '0 hari';
        }

        // Konversi string tanggal ke objek DateTime
        $startDateTime = new DateTime($startDate);
        $endDateTime = new DateTime($endDate);

        $sign = '';
        if ($startDateTime > $endDateTime) {
            $tempDate = $startDateTime;
            $startDateTime = $endDateTime;
            $endDateTime = $tempDate;
            $sign = "- ";
        }

        // Hitung selisih antara dua tanggal
        $interval = $startDateTime->diff($endDateTime);

        // Dapatkan hasil dalam format yang diinginkan
        $years = $interval->y;
        $months = $interval->m;
        $days = $interval->d;

        // Format hasil
        $result = "";
        if ($years > 0) {
            $result .= $years . " tahun ";
        }
        if ($months > 0) {
            $result .= $months . " bulan ";
        }
        if ($days > 0) {
            $result .= $days . " hari";
        }

        $result = trim($sign . $result);
        $result = preg_replace('!\s+!', ' ', $result);
        return $result;
    }

    /**
     * Konversi tanggal Hijriah ke Masehi (Gregorian)
     * 
     * @param string $hijriDate Format tanggal "yyyymmdd" dalam kalender Hijriah
     * @return DateTime|string Objek DateTime jika berhasil, atau string pesan error jika gagal
     */
    public static function h2m($hijriDate)
    {
        // Validasi format input
        if (!preg_match('/^\d{8}$/', $hijriDate)) {
            return "Format tanggal tidak valid. Gunakan format yyyymmdd.";
        }

        // Ekstrak hari, bulan, dan tahun dari format yyyymmdd
        $year = (int) substr($hijriDate, 0, 4);
        $month = (int) substr($hijriDate, 4, 2);
        $day = (int) substr($hijriDate, 6, 2);

        // Validasi rentang tanggal Hijriah
        if ($month < 1 || $month > 12) {
            return "Bulan tidak valid. Harus antara 1-12.";
        }

        if ($day < 1 || $day > 30) {
            return "Hari tidak valid. Dalam kalender Hijriah, hari antara 1-30.";
        }

        // Algoritma konversi dari Hijriah ke Julian Day Number
        $jd = intval((11 * $year + 3) / 30) + 354 * $year + 30 * $month -
            intval(($month - 1) / 2) + $day + 1948440 - 385;

        // Konversi dari Julian Day Number ke tanggal Gregorian
        if ($jd > 2299160) { // Setelah reformasi Gregorian
            $l = $jd + 68569;
            $n = intval((4 * $l) / 146097);
            $l = $l - intval((146097 * $n + 3) / 4);
            $i = intval((4000 * ($l + 1)) / 1461001);
            $l = $l - intval((1461 * $i) / 4) + 31;
            $j = intval((80 * $l) / 2447);
            $day = $l - intval((2447 * $j) / 80);
            $l = intval($j / 11);
            $month = $j + 2 - 12 * $l;
            $year = 100 * ($n - 49) + $i + $l;
        } else { // Sebelum reformasi Gregorian
            $j = $jd + 1402;
            $k = intval(($j - 1) / 1461);
            $l = $j - 1461 * $k;
            $n = intval(($l - 1) / 365) - intval($l / 1461);
            $i = $l - 365 * $n + 30;
            $j = intval((80 * $i) / 2447);
            $day = $i - intval((2447 * $j) / 80);
            $i = intval($j / 11);
            $month = $j + 2 - 12 * $i;
            $year = 4 * $k + $n + $i - 4716;
        }

        // Format hasil ke objek DateTime
        try {
            return new DateTime("$year-$month-$day");
        } catch (Exception $e) {
            return "Error saat membuat objek DateTime: " . $e->getMessage();
        }
    }
}
