<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Member;
use Illuminate\Http\Request;
use App\Exports\MemberExport;
use App\Http\Responses\ResponseFail;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Responses\ResponseSuccess;
use Dedoc\Scramble\Attributes\Response;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    protected function findMember(string $id): Member|null
    {
        $member = Member::find($id);
        if (!$member) {
            throw new Exception('Anggota dengan ID ' . $id . ' tidak ditemukan', 404);
        }
        return $member;
    }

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

    public function search(Request $request)
    {
        $query = strtolower($request->query('s'));
        $members = Member::query()
            ->whereRaw("LOWER(`nama`) LIKE '%$query%'")
            ->orWhereRaw("`id` LIKE '%$query%'")
            ->select('id', 'nama', 'kelompok', 'komisariat', 'alumni')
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

    #[Response(
        status: 200,
        description: 'Successful Response',
        type: 'array{error: false, message: string, type: "success", data : array{member: Member}}',
    )]
    public function uploadImage(int|string $id, Request $request)
    {

        try {
            $request->validate(['avatar' => 'required|image|file|max:1024']);
            $member = $this->findMember($id);
            $storage = Storage::disk('images');

            // remove old image
            if ($member->avatar) {
                $storage->delete($member->avatar);
            }

            $file = $request->file('avatar');
            $fileName = uuid_create() . '.' . $file->getClientOriginalExtension();
            $path = strtolower("/images/members/$fileName");

            $storage->put($path, file_get_contents($file));
            $member->update(['avatar' => $path]);

            return ResponseSuccess::successUpdated(
                ['member' => $member],
                'Gambar berhasil diupload'
            );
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
    #[Response(
        status: 404,
        description: 'Not Found Response',
        type: 'array{error: true, message: "Tidak ada anggota ditemukan", type: "error"}',
    )]
    public function destroy(string|int $id)
    {
        try {
            $member = $this->findMember($id);
            $member->delete();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
        return ResponseSuccess::successDeleted();
    }

    public function export(Request $request)
    {
        $filters = $request->query();
        $user = Auth::user();
        if ($user?->komisariat) {
            $filters['komisariat'] = $user->komisariat;
        }
        try {
            $xlsx = new MemberExport($filters);
            return Excel::download(
                $xlsx,
                'daftar-anggota.xlsx'
            );
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
