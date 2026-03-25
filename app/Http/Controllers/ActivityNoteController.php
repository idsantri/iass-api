<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Activity;
use App\Models\ActivityNote;
use App\Models\User;
use Dedoc\Scramble\Attributes\PathParameter;
use Dedoc\Scramble\Attributes\QueryParameter;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ActivityNoteController extends Controller
{
    public function __construct(
        private array $roleMap = [
            'Wilayah' => 'Pengurus Wilayah',
            'Komisariat' => 'Pengurus Komisariat',
            'Bansus' => 'Bansus',
        ]
    ) {
    }

    private function findNote(string|int $id): ActivityNote
    {
        $note = ActivityNote::find($id);
        if (!$note) {
            throw new HttpResponseException(ResponseFail::failNotFound("Catatan kegiatan tidak ditemukan."));
        }
        return $note;
    }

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

    private function getLingkup(Activity $activity): string
    {
        return ucfirst(strtolower($activity->lingkup));
    }

    private function hasRole(Activity $activity, User $user): bool
    {
        $lingkup = $this->getLingkup($activity);
        return $user->hasRole($this->roleMap[$lingkup]);
    }

    private function matchKomisariat(Activity $activity, User $user): bool
    {
        return strtolower($activity->komisariat) === strtolower($user->komisariat);
    }

    private function accessRead(Activity $activity, User $user): void
    {
        $lingkup = $this->getLingkup($activity);

        if ($lingkup === 'Wilayah') {
            // Semua user dengan role wilayah bisa akses
            return;
        }

        if (!$this->hasRole($activity, $user)) {
            throw new HttpResponseException(
                ResponseFail::failForbidden('Akses tidak sesuai dengan lingkup kegiatan')
            );
        }

        if (!$this->matchKomisariat($activity, $user)) {
            throw new HttpResponseException(
                ResponseFail::failForbidden('Komisariat tidak sesuai')
            );
        }
    }

    private function accessWrite(Activity $activity, User $user)
    {
        if (!$this->hasRole($activity, $user)) {
            throw new HttpResponseException(ResponseFail::failForbidden('Akses tidak sesuai dengan lingkup kegiatan'));
        }
        if (strtolower($activity->lingkup) === 'komisariat' && !$this->matchKomisariat($activity, $user)) {
            throw new HttpResponseException(ResponseFail::failForbidden('Komisariat tidak sesuai'));
        }
        if ($activity->locked) {
            throw new HttpResponseException(ResponseFail::failUnauthorized("Kegiatan sudah terkunci"));
        }
    }

    /**
     * Index
     *
     * * Display a listing of the resource.
     */
    #[QueryParameter('activity_id', description: 'id kegiatan.', type: 'int|string', default: '', example: 1, required: true)]
    public function index(Request $request)
    {
        $user = $request->user();
        $activityId = $request->query('activity_id');
        $activity = $this->findActivity($activityId);
        $this->accessRead($activity, $user);

        $notes = ActivityNote::query()
            ->where('activity_id', $activity->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return ResponseSuccess::successFound([
            'activity' => $activity,
            'notes' => $notes,
        ]);
    }

    /**
     * Store
     *
     * * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate(ActivityNote::rules());
        $activity = $this->findActivity($validated['activity_id']);
        $this->accessWrite($activity, $user);
        try {
            $note = ActivityNote::create($validated);
            return ResponseSuccess::successCreated(['note' => $note]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Show
     *
     * * Display the specified resource.
     */
    #[PathParameter('id', description: 'id catatan kegiatan.', type: 'int|string', default: '', example: 1, required: true)]
    public function show(string|int $id, Request $request)
    {
        $user = $request->user();
        $note = $this->findNote($id);
        $activity = $this->findActivity($note->activity_id);
        $this->accessRead($activity, $user);

        return ResponseSuccess::successFound([
            'note' => $note,
            'activity' => $activity
        ]);
    }

    /**
     * Update
     *
     * * Update the specified resource in storage.
     */
    public function update(Request $request, string|int $id)
    {
        $user = $request->user();
        $note = $this->findNote($id);
        $activity = $this->findActivity($note->activity_id);
        $this->accessWrite($activity, $user);
        try {
            $validated = $request->validate(ActivityNote::rules());
            $note->update($validated);
            return ResponseSuccess::successUpdated(['note' => $note]);
        } catch (Exception $e) {
            Log::error('Failed to update note', ['note_id' => $id, 'error' => $e->getMessage()]);
            return ResponseFail::exception($e);
        }
    }

    /**
     * Destroy
     *
     * Remove the specified resource from storage.
     */
    public function destroy(string|int $id, Request $request)
    {
        $user = $request->user();
        $note = $this->findNote($id);
        $activity = $this->findActivity($note->activity_id);
        $this->accessWrite($activity, $user);
        try {
            $note->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
