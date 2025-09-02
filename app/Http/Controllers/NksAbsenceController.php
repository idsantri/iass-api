<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Nks;
use App\Models\Member;
use App\Models\Status;
use App\Models\NksAbsence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Responses\ResponseFail;
use Illuminate\Support\Facades\Auth;
use App\Http\Responses\ResponseSuccess;

class NksAbsenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Update or Create
     * QR
     */
    public function hadir(Request $request)
    {
        $validated = $request->validate([
            'nks_id' => 'required',
            'member_id' => 'required',
        ]);
        $nks = Nks::find($validated['nks_id']);
        $member = Member::find($validated['member_id']);
        if (!$nks || !$member) {
            return ResponseFail::failNotFound();
        }

        try {
            $absence = NksAbsence::updateOrCreate($validated, ['hadir' => true]);
            $absence->member_nama = $member->nama;
            $absence->nks_komisariat = $nks->komisariat;
            return ResponseSuccess::successCreated(
                data: ['absence' => $absence],
                message: "Selamat datang $member->nama di NKS $nks->komisariat"
            );
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nks_id' => 'required|exists:nks,id',
        ]);
        try {
            $actives = Status::getAktif()->select('member_id')->get();
            $data = $actives->map(function ($item) use ($validated) {
                $item->nks_id = $validated['nks_id'];
                return (array) $item;
            });

            NksAbsence::insertOrIgnore($data->toArray());
            $report = NksAbsence::reportByNksId($validated['nks_id']);
            return ResponseSuccess::successCreated(['report' => $report], 'Absensi berhasil dibuat');
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string|int $id)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    public function showNksAbsence(string|int $nks_id)
    {
        $user = Auth::user();

        $nks = Nks::find($nks_id);
        if (!$nks) {
            return ResponseFail::failNotFound('NKS tidak ditemukan');
        }

        $absences = NksAbsence::AbsenceByNksId($nks_id);
        if ($user->komisariat) {
            $absences->where('komisariat', $user->komisariat);
        }
        $absences = $absences->get();
        return ResponseSuccess::successFound([
            'nks' => $nks,
            'absences' => $absences
        ]);
    }

    public function showNksReport(string|int $nks_id)
    {
        $nks = Nks::find($nks_id);
        if (!$nks) {
            return ResponseFail::failNotFound('NKS tidak ditemukan');
        }

        try {
            $report = NksAbsence::reportByNksId($nks_id);
            return ResponseSuccess::successFound(['report' => $report]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string|int $id)
    {
        $validated = $request->validate([
            'hadir' => 'required|boolean'
        ]);
        try {
            $absence = NksAbsence::findOrFail($id)->update($validated);
            return ResponseSuccess::successUpdated(['absence' => $absence]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Nks $nks)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    public function destroyByNks(string|int $nks_id)
    {
        $nks = Nks::find($nks_id);
        if (!$nks) {
            return ResponseFail::failNotFound('NKS tidak ditemukan');
        }
        try {
            $abs = NksAbsence::where('nks_id', $nks_id);
            $abs->delete();
            return ResponseSuccess::successDeleted('Data absen untuk NKS ini berhasil dihapus');
        } catch (Exception $e) {
            return ResponseFail::failDelete();
        }
    }
}
