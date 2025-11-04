<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\Activity;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;

/**
 * @deprecated use ActivityController
 */
class KomisariatActivityController extends Controller
{
    private $lingkup = 'Komisariat';
    public function __construct(Request $request)
    {
        $request['lingkup'] = $this->lingkup;
    }

    private function findActivity(string|int $id)
    {
        $note = Activity::komisariat()->find($id);
        if (!$note) {
            throw new Exception("Tidak ada kegiatan $this->lingkup ditemukan");
        }
        return $note;
    }

    private function belongsToUser(Activity $activity, $user): bool
    {
        return strtolower($activity->komisariat) === strtolower($user->komisariat);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $param = $request->query();
        $user = $request->user();
        $activities = Activity::komisariat()
            ->where($param)
            ->where('komisariat', $user->komisariat)
            ->orderBy('tgl_m', 'desc')->get();
        return ResponseSuccess::successFound(['activities' => $activities]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(Activity::rules());

            if (strtolower($validated['komisariat']) !== strtolower($request->user()->komisariat)) {
                return ResponseFail::failUnauthorized('Komisariat tidak sesuai');
            }

            $activity = Activity::create($validated);
            return ResponseSuccess::successCreated(['activity' => $activity]);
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
            $activity = $this->findActivity($id);

            if (!$this->belongsToUser($activity, $request->user())) {
                return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
            }

            return ResponseSuccess::successFound(['activity' => $activity]);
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
            $activity = $this->findActivity($id);

            // komisariat asal
            if (!$this->belongsToUser($activity, $request->user())) {
                return ResponseFail::failUnauthorized("Komisariat tidak sesuai #1");
            }

            $validated = $request->validate(Activity::rules($id));

            // komisariat tujuan
            if (isset($validated['komisariat']) && strtolower($validated['komisariat']) !== strtolower($request->user()->komisariat)) {
                return ResponseFail::failUnauthorized("Komisariat tidak sesuai #2");
            }

            $activity->update($validated);
            return ResponseSuccess::successUpdated(['activity' => $activity]);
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
            $activity = $this->findActivity($id);

            if (!$this->belongsToUser($activity, $request->user())) {
                return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
            }

            $activity->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
