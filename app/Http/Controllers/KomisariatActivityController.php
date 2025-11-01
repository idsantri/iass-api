<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\KomisariatActivity;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;

class KomisariatActivityController extends Controller
{

    private function belongsToUser(KomisariatActivity $activity, $user): bool
    {
        return strtolower($activity->komisariat) === strtolower($user->komisariat);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        // $user = $request->user();
        $param = $request->query();

        $activities = KomisariatActivity::query()
            // ->where('komisariat', $user->komisariat)
            ->where($param)
            ->orderBy('tgl_m', 'desc')->get();
        return ResponseSuccess::successFound(['activities' => $activities]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(KomisariatActivity::rules());

            if (strtolower($validated['komisariat']) !== strtolower($request->user()->komisariat)) {
                return ResponseFail::failUnauthorized('Komisariat tidak sesuai');
            }

            $activity = KomisariatActivity::create($validated);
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
        $activity = KomisariatActivity::find($id);
        if (!$activity) {
            return ResponseFail::failNotFound();
        }

        if (!$this->belongsToUser($activity, $request->user())) {
            return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
        }

        return ResponseSuccess::successFound(['activity' => $activity]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string|int $id)
    {
        $activity = KomisariatActivity::find($id);
        if (!$activity) {
            return ResponseFail::failNotFound();
        }

        // komisariat asal
        if (!$this->belongsToUser($activity, $request->user())) {
            return ResponseFail::failUnauthorized("Komisariat tidak sesuai #1");
        }

        try {
            $validated = $request->validate(KomisariatActivity::rules($id));

            // komisariat tujuan
            if (isset($validated['komisariat']) && strtolower($validated['komisariat']) !== strtolower($request->user()->komisariat)) {
                return ResponseFail::failUnauthorized("Komisariat tidak sesuai #2");
            }

            $activity->update($validated);
            return ResponseSuccess::successUpdated(['activity' => $activity]);
        } catch (Exception $e) {
            return $e;
            // return ResponseFail::exception($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string|int $id, Request $request)
    {
        $activity = KomisariatActivity::find($id);
        if (!$activity) {
            return ResponseFail::failNotFound();
        }

        if (!$this->belongsToUser($activity, $request->user())) {
            return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
        }

        try {
            $activity->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
