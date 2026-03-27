<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Activity;
use App\Models\ActivityAbsence;
use App\Models\Member;
use App\Models\Status;
use Dedoc\Scramble\Attributes\QueryParameter;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

class ActivityAbsenceController extends Controller
{
    private function findActivity(string|int $id): Activity
    {
        if (!$id) {
            throw new HttpResponseException(ResponseFail::failValidation('Parameter activity_id diperlukan'));
        }

        $activity = Activity::find($id);
        if (!$activity) {
            throw new HttpResponseException(ResponseFail::failNotFound("Tidak ada kegiatan ditemukan"));
        }
        return $activity;
    }

    private function findMember(string|int $id): Member
    {
        $member = Member::find($id);
        if (!$member) {
            throw new HttpResponseException(ResponseFail::failNotFound("Anggota tidak ditemukan."));
        }
        return $member;
    }

    private function getLingkup(Activity $activity): string
    {
        return ucfirst(strtolower($activity->lingkup));
    }

    /**
     * Summary of authorizePolicy
     * 
     * use without try-catch block
     * @param string $action
     * @param mixed[] $args
     * @return void
     */
    private function authorizePolicy(string $action, mixed ...$args): void
    {
        $response = Gate::inspect($action, [ActivityAbsence::class, ...$args]);

        if ($response->denied()) {
            throw new HttpResponseException(ResponseFail::failForbidden($response->message()));
        }
    }

    /**
     * Summary of tryAuthorizePolicy
     * 
     * use in try-catch block
     * @param string $action
     * @param mixed[] $args
     * @return void
     */
    private function tryAuthorizePolicy(string $action, mixed ...$args)
    {
        Gate::authorize($action, [ActivityAbsence::class, ...$args]);
    }

    // --------------------------------------
    // CRUD functions/ public endpoints
    // --------------------------------------

    /**
     * Index
     *
     * Display a listing of the resource.
     */
    #[QueryParameter('activity_id', description: 'id kegiatan.', type: 'int|string', default: '', example: 1, required: true)]
    public function index(Request $request)
    {
        $activityId = $request->query('activity_id');
        $activity = $this->findActivity($activityId);

        $this->authorizePolicy('view', $activity);

        $absences = ActivityAbsence::AbsenceByActivityId($activity->id)->get();

        return ResponseSuccess::successFound([
            'activity' => $activity,
            'absences' => $absences
        ]);
    }

    /**
     * Store
     *
     * * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Set to Hadir
     *
     * * Update or Create - QR Code Attendance
     */
    public function markAsHadir(Request $request)
    {
        $validated = $request->validate([
            'activity_id' => 'required',
            'member_id' => 'required',
        ]);

        $activity = $this->findActivity($validated['activity_id']);
        $member = $this->findMember($validated['member_id']);

        $this->authorizePolicy('update', $activity, $member);

        // create or update to hadir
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
                    // update to hadir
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
     * Create Bulk
     *
     * * Create bulk absences for active members
     * * * Used to create absences before the activity starts
     * * * Only for Wilayah and Komisariat lingkup
     * * * Bansus lingkup should use QR code attendance one by one
     */
    public function createBulk(Request $request)
    {
        $validated = $request->validate([
            'activity_id' => 'required',
        ]);
        $activity = $this->findActivity($validated['activity_id']);

        // Bansus one by one: use function setHadir instead
        $lingkup = $this->getLingkup($activity);
        if ($lingkup === 'Bansus') {
            return ResponseFail::failUnprocessableEntity('Silakan input kehadiran via scan QR Code');
        }

        $this->authorizePolicy('create', $activity);

        // Wilayah & Komisariat:
        // create bulk absences for all active members in the same komisariat (for komisariat lingkup)
        // create bulk absences for all active members (for wilayah lingkup)
        try {
            $query = Status::getAktif()
                ->join('members', 'members.id', '=', 'member_id')
                ->select('member_id');

            // Filter by komisariat untuk lingkup Komisariat
            if ($lingkup === 'Komisariat') {
                $query->where('members.komisariat', $activity->komisariat);
            }

            $actives = $query->get();

            $data = $actives->map(function ($item) use ($validated) {
                $item->activity_id = $validated['activity_id'];
                return (array) $item;
            });

            $data->chunk(500)->each(function ($chunk) {
                ActivityAbsence::query()->insertOrIgnore($chunk->toArray());
            });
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
     * * Not used, use index instead
     */
    public function show(string|int $id)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Summary
     *
     * Show absence summary/report for a specific activity
     */
    public function summaries(Request $request)
    {
        $activity_id = $request->query('activity_id');
        if (!$activity_id) {
            return ResponseFail::failValidation('Parameter activity_id diperlukan');
        }

        $activity = $this->findActivity($activity_id);

        $this->authorizePolicy('view', $activity);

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
            $activity = $this->findActivity($absence->activity_id);
            $member = $this->findMember($absence->member_id);

            $this->tryAuthorizePolicy('update', $activity, $member);

            // validate if lingkup is bansus, only hadir can be updated, not batal hadir
            if ($this->getLingkup($activity) === 'Bansus' && !$validated['hadir']) {
                return ResponseFail::failForbidden('Tidak dapat membatalkan kehadiran pada kegiatan lingkup Bansus');
            }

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
     */
    public function destroy(string|int $id)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Destroy By Activity
     *
     * Delete all absences for a specific activity
     */
    #[QueryParameter('activity_id', description: 'id kegiatan.', type: 'int|string', default: '', example: 1, required: true)]
    public function destroyAll(Request $request)
    {
        $validated = $request->validate([
            'activity_id' => 'required',
        ]);
        $activity = $this->findActivity($validated['activity_id']);

        $this->authorizePolicy('delete', $activity);

        try {
            ActivityAbsence::where('activity_id', $activity->id)->delete();
            return ResponseSuccess::successDeleted('Data absen untuk kegiatan ini berhasil dihapus');
        } catch (Exception $e) {
            return ResponseFail::failDelete();
        }
    }
}
