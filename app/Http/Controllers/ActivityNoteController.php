<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Activity;
use App\Models\ActivityNote;

class ActivityNoteController extends Controller
{
    private string $lingkup;

    public function __construct(Request $request)
    {
        // Deteksi lingkup dari route name (konsisten dengan ActivityController)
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

    private function shouldCheckKomisariat(): bool
    {
        return $this->lingkup === 'Komisariat';
    }

    private function shouldCheckBansus(): bool
    {
        return $this->lingkup === 'Bansus';
    }


    private function belongsToUser(Activity $activity, $user): bool
    {
        return strtolower($activity->komisariat) === strtolower($user->komisariat);
    }

    private function belongsToBansus(Activity $activity, $user): bool
    {
        return $activity->lingkup === 'Bansus' && $user->hasRole('Bansus');
    }

    private function findNote(string|int $id)
    {
        $note = ActivityNote::find($id);
        if (!$note) {
            throw new Exception('Tidak ada catatan ditemukan');
        }
        return $note;
    }

    private function validateActivityAccess(Activity $activity, $user): void
    {
        if ($this->shouldCheckKomisariat() && !$this->belongsToUser($activity, $user)) {
            throw new Exception('Komisariat tidak sesuai');
        }

        if ($this->shouldCheckBansus() && !$this->belongsToBansus($activity, $user)) {
            throw new Exception('Akses bansus!', 403);
        }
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

        try {
            $this->validateActivityAccess($activity, $request->user());
        } catch (Exception $e) {
            return ResponseFail::failUnauthorized($e->getMessage());
        }

        $notes = ActivityNote::query()
            ->where($params)
            ->orderBy('created_at', 'desc')
            ->get();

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

            $activity = Activity::find($validated['activity_id']);

            if (!$activity) {
                return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
            }

            if ($activity->locked) {
                return ResponseFail::failUnauthorized("Kegiatan sudah terkunci");
            }

            $this->validateActivityAccess($activity, $request->user());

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

            if (!$activity) {
                return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
            }

            $this->validateActivityAccess($activity, $request->user());

            return ResponseSuccess::successFound([
                'note' => $note,
                'activity' => $activity
            ]);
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

            $activity = Activity::find($note->activity_id);

            if (!$activity) {
                return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
            }

            if ($activity->locked) {
                return ResponseFail::failUnauthorized("Kegiatan sudah terkunci");
            }

            $this->validateActivityAccess($activity, $request->user());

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

            $activity = Activity::find($note->activity_id);

            if (!$activity) {
                return ResponseFail::failNotFound('Kegiatan tidak ditemukan');
            }

            if ($activity->locked) {
                return ResponseFail::failUnauthorized("Kegiatan sudah terkunci");
            }

            $this->validateActivityAccess($activity, $request->user());

            $note->delete();

            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}