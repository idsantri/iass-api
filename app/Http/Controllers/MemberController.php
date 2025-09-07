<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use Exception;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::joinStatusMax()
            ->orderBy('komisariat', 'asc')
            ->orderBy('kelompok', 'asc')
            ->orderBy('status_max', 'asc')
            ->orderBy('id', 'desc')
            ->get();
        return ResponseSuccess::successFound(['members' => $members]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {
            $validated = $request->validate(Member::rules());
            $member = Member::create($validated);
            return ResponseSuccess::successCreated(['member' => $member]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $member = Member::joinStatusMax()->find($id);
        if (!$member) {
            return ResponseFail::failNotFound('Tidak ada anggota ditemukan');
        }
        $member->load('statuses');
        return ResponseSuccess::successFound(['member' => $member]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $member = Member::find($id);
        if (!$member) {
            return ResponseFail::failNotFound('Tidak ada anggota ditemukan');
        }

        try {
            $validated = $request->validate(Member::rules($id));
            $member->update($validated);
            return ResponseSuccess::successUpdated(['member' => $member]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $id)
    {
        $id->delete();
        return ResponseSuccess::successDeleted();
    }
}
