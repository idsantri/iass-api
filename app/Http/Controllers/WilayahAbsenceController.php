<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Member;
use App\Models\Status;
use Illuminate\Http\Request;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\ActivityAbsence;
use App\Models\Activity;

/**
 * @deprecated use ActivityAbsenceController
 */
class WilayahAbsenceController extends Controller
{

    private function belongsToUser(Activity $activity, $user): bool
    {
        return strtolower($activity->komisariat) === strtolower($user->komisariat);
    }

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
            'activity_id' => 'required',
            'member_id' => 'required',
        ]);
        $activity = Activity::find($validated['activity_id']);
        $member = Member::find($validated['member_id']);

        if (!$activity || !$member) {
            return ResponseFail::failNotFound();
        }

        // if (!$this->belongsToUser($activity, $request->user())) {
        //     return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
        // }

        try {
            $absence = ActivityAbsence::updateOrCreate($validated, ['hadir' => true]);
            $absence->member_nama = $member->nama;
            $absence->activity_komisariat = $activity->komisariat;
            return ResponseSuccess::successCreated(
                data: ['absence' => $absence],
                message: "Selamat datang $member->nama di kegiatan $activity->nama $activity->komisariat"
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
            'activity_id' => 'required|exists:activities,id',
        ]);

        $activity = Activity::find($validated['activity_id']);
        // if (!$this->belongsToUser($activity, $request->user())) {
        //     return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
        // }

        if ($activity->locked) {
            return ResponseFail::failUnauthorized("Kegiatan sudah terkunci");
        }

        try {
            $actives = Status::getAktif()
                ->join('members', 'members.id', '=', 'member_id')
                // ->where('members.komisariat', $activity->komisariat)
                ->select('member_id')->get();
            $data = $actives->map(function ($item) use ($validated) {
                $item->activity_id = $validated['activity_id'];
                return (array) $item;
            });

            ActivityAbsence::query()->insertOrIgnore($data->toArray());
            $report = ActivityAbsence::reportByActivityId($validated['activity_id']);
            return ResponseSuccess::successCreated(['absence_summaries' => $report], 'Absensi berhasil dibuat');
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

    public function showActivityAbsence(string|int $activity_id, Request $request)
    {
        $user = $request->user();

        $activity = Activity::find($activity_id);
        if (!$activity) {
            return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
        }

        // if (!$this->belongsToUser($activity, $user)) {
        //     return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
        // }

        $absences = ActivityAbsence::AbsenceByActivityId($activity_id);
        // if ($user->komisariat) {
        //     $absences->where('komisariat', $user->komisariat);
        // }
        $absences = $absences->get();
        return ResponseSuccess::successFound([
            'activity' => $activity,
            'absences' => $absences
        ]);
    }

    public function showActivityReport(string|int $activity_id, Request $request)
    {
        $activity = Activity::find($activity_id);
        if (!$activity) {
            return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
        }

        // if (!$this->belongsToUser($activity, $request->user())) {
        //     return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
        // }

        try {
            $report = ActivityAbsence::reportByActivityId($activity_id);
            return ResponseSuccess::successFound(['absence_summaries' => $report]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string|int $id)
    {
        try {
            $validated = $request->validate([
                'hadir' => 'required|boolean'
            ]);
            $absence = ActivityAbsence::findOrFail($id);

            // $activity = Activity::find($absence->activity_id);
            // if (!$this->belongsToUser($activity, $request->user())) {
            //     return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
            // }

            $absence->update($validated);
            return ResponseSuccess::successUpdated(['absence' => $absence]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string|int $id)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    public function destroyByActivity(string|int $activity_id, Request $request)
    {
        $activity = Activity::find($activity_id);
        if (!$activity) {
            return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
        }
        if ($activity->locked) {
            return ResponseFail::failUnauthorized("Kegiatan sudah terkunci");
        }

        // if (!$this->belongsToUser($activity, $request->user())) {
        //     return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
        // }

        try {
            $absences = ActivityAbsence::where('activity_id', $activity_id);
            $absences->delete();
            return ResponseSuccess::successDeleted('Data absen untuk kegiatan ini berhasil dihapus');
        } catch (Exception $e) {
            return ResponseFail::failDelete();
        }
    }
}
