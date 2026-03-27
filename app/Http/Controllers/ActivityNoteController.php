<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Activity;
use App\Models\ActivityNote;
use Dedoc\Scramble\Attributes\PathParameter;
use Dedoc\Scramble\Attributes\QueryParameter;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ActivityNoteController extends Controller
{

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
        $response = Gate::inspect($action, [ActivityNote::class, ...$args]);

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
        Gate::authorize($action, [ActivityNote::class, ...$args]);
    }

    /**
     * Index
     *
     * * Display a listing of the resource.
     */
    #[QueryParameter('activity_id', description: 'id kegiatan.', type: 'int|string', default: '', example: 1, required: true)]
    public function index(Request $request)
    {
        $activityId = $request->query('activity_id');
        $activity = $this->findActivity($activityId);

        $this->authorizePolicy('viewAny', $activity);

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
        $validated = $request->validate(ActivityNote::rules());
        $activity = $this->findActivity($validated['activity_id']);

        $this->authorizePolicy('create', $activity);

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
        $note = $this->findNote($id);
        $activity = $this->findActivity($note->activity_id);

        $this->authorizePolicy('view', $activity);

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
        $note = $this->findNote($id);
        $activity = $this->findActivity($note->activity_id);

        $this->authorizePolicy('update', $activity);

        try {
            $validated = $request->validate(ActivityNote::rules());
            $note->update($validated);
            return ResponseSuccess::successUpdated(['note' => $note]);
        } catch (Exception $e) {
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
        $note = $this->findNote($id);
        $activity = $this->findActivity($note->activity_id);

        $this->authorizePolicy('delete', $activity);

        try {
            $note->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
