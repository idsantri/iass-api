<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Activity;
use App\Models\ActivityNote;

/**
 * @deprecated use ActivityNoteController
 */
class WilayahNoteController extends Controller
{
    private function belongsToUser(Activity $activity, $user): bool
    {
        return strtolower($activity->komisariat) === strtolower($user->komisariat);
    }


    private function findNote(string|int $id)
    {
        $note = ActivityNote::find($id);
        if (!$note) {
            throw new Exception('Tidak ada catatan ditemukan');
        }
        return $note;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $params = array_filter($request->query());
        if (!$params) {
            return ResponseFail::failUnprocessableEntity('Parameter diperlukan');
        }
        if (!isset($params['activity_id'])) {
            return ResponseFail::failUnprocessableEntity('Parameter kegiatan diperlukan');
        }

        $activity = Activity::where('id', $params['activity_id'])->first();
        if (!$activity) {
            return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
        }
        // if (!$this->belongsToUser($activity, $request->user())) {
        //     return ResponseFail::failUnauthorized('Komisariat tidak sesuai');
        // }

        $notes = ActivityNote::query()->where($params)->orderBy('created_at', 'desc')->get();

        return ResponseSuccess::successFound([
            'activity' => $activity,
            'notes' => $notes,
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(ActivityNote::rules());

            // $activity = Activity::find($validated['activity_id']);
            // if (!$this->belongsToUser($activity, $request->user())) {
            //     return ResponseFail::failUnauthorized('Komisariat tidak sesuai');
            // }

            $note = ActivityNote::create($validated);
            return ResponseSuccess::successCreated(['note' => $note]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string|int $id, Request $request)
    {
        try {
            $note = $this->findNote($id);
            $activity = Activity::find($note->activity_id);

            // if (!$this->belongsToUser($activity, $request->user())) {
            //     return ResponseFail::failUnauthorized('Komisariat tidak sesuai');
            // }

            return ResponseSuccess::successFound(['note' => $note, 'activity' => $activity]);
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
            $note = $this->findNote($id);
            $validated = $request->validate(ActivityNote::rules());

            // $activity = Activity::find($note->activity_id);
            // if (!$this->belongsToUser($activity, $request->user())) {
            //     return ResponseFail::failUnauthorized('Komisariat tidak sesuai');
            // }

            $note->update($validated);
            return ResponseSuccess::successUpdated(['note' => $note]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string|int $id, Request $request)
    {
        try {
            $note = $this->findNote($id);

            // $activity = Activity::find($note->activity_id);
            // if (!$this->belongsToUser($activity, $request->user())) {
            //     return ResponseFail::failUnauthorized('Komisariat tidak sesuai');
            // }

            $note->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
