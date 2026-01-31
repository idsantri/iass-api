<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;

/**
 * Reports
 *
 * Summary of AbsenceReportController
 */
class AbsenceReportController extends Controller
{
    /**
     * Report by member
     *
     * Display a listing of the resource.
     */
    public function byMember(Request $request)
    {
        try {
            // 1. Validasi input
            $validated = $request->validate([
                'th_ajaran_h' => 'required|string',
                'nama' => 'required|string',
                'lingkup' => 'required|string',
            ]);

            // 2. Build Query
            $user = $request->user();

            $query = DB::table('activity_absences_by_members')
                ->where('th_ajaran_h', $validated['th_ajaran_h'])
                ->where('activity_nama', $validated['nama'])
                ->where('activity_lingkup', $validated['lingkup']);

            // 3. Tambahkan filter berdasarkan user jika ada
            if ($user->komisariat) {
                $query->where('member_komisariat', $user->komisariat);
            }

            // 4. Sorting dan Eksekusi
            $data = $query->orderBy('member_komisariat')
                ->orderBy('member_kelompok')
                ->get();

            return ResponseSuccess::successFound([
                'reports' => $data,
            ]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Report by Komisariat
     *
     * display a listing of the resource.
     */
    public function byKomisariat(Request $request)
    {
        try {
            // 1. Validasi parameter query
            $validated = $request->validate([
                'th_ajaran_h' => 'required|string',
                'nama' => 'required|string',
                'lingkup' => 'required|string',
            ]);

            // 2. Query menggunakan data yang sudah tervalidasi
            $data = DB::table('activity_absences_by_komisariat')
                ->where('th_ajaran_h', $validated['th_ajaran_h'])
                ->where('activity_nama', $validated['nama'])
                ->where('activity_lingkup', $validated['lingkup'])
                ->orderBy('komisariat')
                ->get();

            // 3. Return response
            return ResponseSuccess::successFound([
                'reports' => $data,
            ]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
