<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Responses\ResponseFail;
use Illuminate\Support\Facades\Auth;
use App\Http\Responses\ResponseSuccess;

class ReportAbsenceNksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function byMember(Request $request)
    {
        $params = $request->query();
        $params = array_filter($params);
        if (!isset($params['th_ajaran_h'])) {
            return ResponseFail::failUnprocessableEntity('Parameter th_ajaran_h is required');
        }

        $data = DB::table('nks_absences_sum_by_members')
            ->where('th_ajaran_h', $params['th_ajaran_h']);
        $user = Auth::user();
        if ($user->komisariat) {
            $data->where('member_komisariat', $user->komisariat);
        }
        $data = $data->orderBy('member_komisariat')->orderBy('member_kelompok');
        $data = $data->get();

        return ResponseSuccess::successFound([
            'reports' => $data,
        ]);
    }

    /**
     * display a listing of the resource.
     */
    public function byKomisariat(Request $request)
    {
        $params = $request->query();
        $params = array_filter($params);
        if (!isset($params['th_ajaran_h'])) {
            return ResponseFail::failUnprocessableEntity('Parameter th_ajaran_h is required');
        }


        $data = DB::table('nks_absences_sum_by_komisariat')
            ->where('th_ajaran_h', $params['th_ajaran_h']);
        $data = $data->orderBy('komisariat');
        $data = $data->get();

        return ResponseSuccess::successFound([
            'reports' => $data,
        ]);
    }

}
