<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Bansus;
use App\Models\Member;
use App\Models\Status;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\ActivityAbsence;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;

class ActivityAbsenceController extends Controller
{
    private string $lingkup;

    public function __construct(Request $request)
    {
        // Deteksi lingkup dari route name (konsisten dengan controller lain)
        $routeName = $request->route()->getName() ?? '';
        switch ($routeName) {
            case str_starts_with($routeName, 'wilayah.'):
                $this->lingkup = 'Wilayah';
                break;
            case str_starts_with($routeName, 'komisariat.'):
                $this->lingkup = 'Komisariat';
                break;
            case str_starts_with($routeName, 'bansus.'):
                $this->lingkup = 'Bansus';
                break;
            default:
                throw new Exception("Lingkup tidak dikenali");
        }
    }

    private function komisariatRoute(): bool
    {
        return $this->lingkup === 'Komisariat';
    }

    private function bansusRoute(): bool
    {
        return $this->lingkup === 'Bansus';
    }

    private function belongsToKomisariatUser(Activity $activity, $user): bool
    {
        return strtolower($activity->komisariat) === strtolower($user->komisariat);
    }

    private function belongsToBansus(Activity $activity, $user): bool
    {
        return $activity->lingkup === 'Bansus' && $user->hasRole('Bansus');
    }

    private function validateBansus(Member $member): void
    {
        if ($this->bansusRoute()) {
            $exists = Bansus::where('member_id', $member->id)->first();
            if (!$exists) {
                throw new Exception('Bansus tidak ditemukan', 422);
            }
        }
    }

    private function validateActivityAccess(Activity $activity, $user): void
    {
        if ($this->komisariatRoute() && !$this->belongsToKomisariatUser($activity, $user)) {
            throw new Exception('Komisariat tidak sesuai', 403);
        }

        if ($this->bansusRoute() && !$this->belongsToBansus($activity, $user)) {
            throw new Exception('Akses bansus!', 403);
        }
    }

    /**
     * Index
     *
     * * Display a listing of the resource.
     * * [wilayah/activities, komisariat/activities, bansus/activities]
     */
    public function index(Request $request)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Store
     *
     * * Store a newly created resource in storage.
     * * [wilayah/activities, komisariat/activities, bansus/activities]
     */
    public function store(Request $request)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Set Hadir
     *
     * * Update or Create - QR Code Attendance
     * * [wilayah/activities, komisariat/activities, bansus/activities]
     */
    public function setHadir(Request $request)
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

        if ($activity->locked) {
            return ResponseFail::failUnauthorized("Kegiatan sudah terkunci");
        }

        // validate
        try {
            $this->validateActivityAccess($activity, $request->user());
            $this->validateBansus($member);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }

        // update or create
        try {

            $absence = ActivityAbsence::where($validated)->first();
            if ($absence) {
                // exists, update or not
                if ($absence->hadir) {
                    // do not update if already hadir, just return
                    $absence->member_nama = $member->nama;
                    $absence->activity_komisariat = $activity->komisariat;

                    return ResponseSuccess::successUpdated(
                        ['absence' => $absence],
                        "Salam $member->nama. Data Anda sudah tercatat ($activity->nama — $activity->komisariat)",
                    );

                } else {
                    // update
                    $absence->update(['hadir_at' => Carbon::now('UTC')]);
                }

            } else {
                // does not exists, create new
                $absence = ActivityAbsence::create($validated + ['hadir_at' => Carbon::now('UTC')]);
            }


            $absence->member_nama = $member->nama;
            $absence->activity_komisariat = $activity->komisariat;

            return ResponseSuccess::successUpdated(
                data: ['absence' => $absence],
                message: "Selamat datang $member->nama di kegiatan $activity->nama $activity->komisariat"
            );
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Create
     *
     * * Create bulk absences for active members
     * * * Used to create absences before the activity starts
     * * * Only for Wilayah and Komisariat lingkup
     * * * Bansus lingkup should use QR code attendance one by one
     * * [wilayah/activities, komisariat/activities, bansus/activities]
     */
    public function create(Request $request)
    {
        // Bansus one by one
        if ($this->bansusRoute()) {
            return ResponseFail::failUnprocessableEntity('Silakan input kehadiran via scan QR Code');
        }

        $validated = $request->validate([
            'activity_id' => 'required|exists:activities,id',
        ]);

        $activity = Activity::find($validated['activity_id']);

        if (!$activity) {
            return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
        }

        if ($activity->locked) {
            return ResponseFail::failUnauthorized("Kegiatan sudah terkunci");
        }

        try {
            $this->validateActivityAccess($activity, $request->user());
        } catch (Exception $e) {
            return ResponseFail::failUnauthorized($e->getMessage());
        }

        try {
            $query = Status::getAktif()
                ->join('members', 'members.id', '=', 'member_id')
                ->select('member_id');

            // Filter by komisariat untuk lingkup Komisariat
            if ($this->komisariatRoute()) {
                $query->where('members.komisariat', $activity->komisariat);
            }

            $actives = $query->get();

            $data = $actives->map(function ($item) use ($validated) {
                $item->activity_id = $validated['activity_id'];
                return (array) $item;
            });

            ActivityAbsence::query()->insertOrIgnore($data->toArray());
            $report = ActivityAbsence::reportByActivityId($validated['activity_id']);

            return ResponseSuccess::successCreated(
                ['absence_summaries' => $report],
                'Absensi berhasil dibuat'
            );
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Show
     *
     * * Display the specified resource.
     * * [wilayah/activities, komisariat/activities, bansus/activities]
     * * Not used, use absenceByActivity instead
     */
    public function show(string|int $id)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Index
     *
     * Show all absences for a specific activity, including member details
     * [wilayah/activities, komisariat/activities, bansus/activities]
     */
    public function absenceByActivity(string|int $activity_id, Request $request)
    {
        $activity = Activity::find($activity_id);

        if (!$activity) {
            return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
        }

        try {
            $this->validateActivityAccess($activity, $request->user());
        } catch (Exception $e) {
            return ResponseFail::failUnauthorized($e->getMessage());
        }

        $absences = ActivityAbsence::AbsenceByActivityId($activity_id)->get();

        return ResponseSuccess::successFound([
            'activity' => $activity,
            'absences' => $absences
        ]);
    }

    /**
     * Index Summary
     *
     * Show absence summary/report for a specific activity
     * [wilayah/activities, komisariat/activities, bansus/activities]
     */
    public function absenceSummaryByActivity(string|int $activity_id, Request $request)
    {
        $activity = Activity::find($activity_id);

        if (!$activity) {
            return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
        }

        try {
            $this->validateActivityAccess($activity, $request->user());
        } catch (Exception $e) {
            return ResponseFail::failUnauthorized($e->getMessage());
        }

        try {
            $report = ActivityAbsence::reportByActivityId($activity_id);
            return ResponseSuccess::successFound(['absence_summaries' => $report]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Update
     *
     * Update the specified resource in storage.
     * * Set hadir or not hadir for an absence record
     * * [wilayah/activities, komisariat/activities, bansus/activities]
     */
    public function update(Request $request, string|int $id)
    {
        try {
            $validated = $request->validate([
                'hadir' => 'required|boolean'
            ]);

            $data = [
                'hadir_at' => $validated['hadir'] ? Carbon::now('UTC') : null
            ];

            $absence = ActivityAbsence::findOrFail($id);
            $activity = Activity::find($absence->activity_id);

            if (!$activity) {
                return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
            }

            if ($activity->locked) {
                return ResponseFail::failUnauthorized("Kegiatan sudah terkunci");
            }

            $this->validateActivityAccess($activity, $request->user());

            $absence->update($data);
            $absence->refresh();

            return ResponseSuccess::successUpdated(['absence' => $absence]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Destroy
     *
     * Remove the specified resource from storage.
     * * Not allowed, use destroyByActivity instead
     * * [wilayah/activities, komisariat/activities, bansus/activities]
     */
    public function destroy(string|int $id)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Destroy By Activity
     *
     * Delete all absences for a specific activity
     * * [wilayah/activities, komisariat/activities, bansus/activities]
     */
    public function destroyByActivity(string|int $activity_id, Request $request)
    {
        $activity = Activity::find($activity_id);

        if (!$activity) {
            return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
        }

        if ($activity->locked) {
            return ResponseFail::failUnauthorized("Kegiatan sudah terkunci");
        }

        // kegiatan wilayah
        $user = $request->user();
        if (strtolower($activity->lingkup) == 'wilayah' && !$user->hasRole('Admin')) {
            return ResponseFail::failUnauthorized("Hanya Admin yang dapat menghapus data absen pada kegiatan lingkup Wilayah");
        }

        try {
            $this->validateActivityAccess($activity, $request->user());
        } catch (Exception $e) {
            return ResponseFail::failUnauthorized($e->getMessage());
        }

        try {
            ActivityAbsence::where('activity_id', $activity_id)->delete();
            return ResponseSuccess::successDeleted('Data absen untuk kegiatan ini berhasil dihapus');
        } catch (Exception $e) {
            return ResponseFail::failDelete();
        }
    }
}
