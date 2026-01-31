<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Member;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Exports\MemberExport;
use Illuminate\Support\Facades\Log;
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
     * Index
     *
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
     * Search
     *
     * Search members by name or ID.
     */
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
     * Store
     *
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
     * Upload Image
     *
     * Upload member avatar image.
     */
    #[Response(
        status: 200,
        description: 'Successful Response',
        type: 'array{error: false, message: string, type: "success", data : array{member: Member}}',
    )]
    public function uploadImage(int|string $id, Request $request)
    {
        try {
            // 1. Tambah validasi mime type untuk keamanan ekstra
            $request->validate([
                'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|file|max:1024'
            ]);

            $member = $this->findMember($id);
            $storage = Storage::disk('images');

            // 2. Gunakan hash nama file untuk keamanan
            $file = $request->file('avatar');
            $fileName = hash('sha256', $file->getContent() . time()) . '.' . $file->getClientOriginalExtension();

            // 3. Normalize path dengan helper
            $path = Str::lower("/images/members/{$fileName}");

            // 4. Simpan dengan metode yang lebih aman
            $storage->putFileAs('images/members', $file, $fileName);

            // 5. Hapus file lama hanya setelah upload berhasil
            $oldAvatar = $member->avatar;
            $member->update(['avatar' => $path]);

            if ($oldAvatar && $storage->exists($oldAvatar)) {
                $storage->delete($oldAvatar);
            }

            return ResponseSuccess::successUpdated(
                ['member' => $member->fresh()], // Fresh data
                'Gambar berhasil diupload'
            );
        } catch (Exception $e) {
            // 6. Log error untuk debugging
            Log::error('Upload image failed: ' . $e->getMessage(), [
                'member_id' => $id,
                'error' => $e->getTraceAsString()
            ]);
            return ResponseFail::exception($e);
        }
    }

    /**
     * Get Image
     *
     * Retrieve member avatar image with caching headers.
     */
    public function getImage(int|string $id, Request $request)
    {
        try {
            $member = $this->findMember($id);

            if (!$member->avatar) {
                return ResponseFail::failNotFound('Gambar belum diunggah');
            }

            $storage = Storage::disk('images');
            $avatarPath = $member->avatar;

            // Validasi path
            if (!$storage->exists($avatarPath)) {
                return ResponseFail::failNotFound('Gambar tidak ditemukan');
            }

            $absolutePath = $storage->path($avatarPath);

            // Return dengan headers cache
            return response()->file($absolutePath, [
                'Content-Type' => $this->getMimeType($avatarPath),
                'Cache-Control' => 'public, max-age=86400', // Cache 1 hari
            ]);

        } catch (Exception $e) {
            Log::error('Get image failed: ' . $e->getMessage());
            return ResponseFail::exception($e);
        }
    }

    private function getMimeType($path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        // 9. Tambah validasi dan default lebih aman
        if (empty($extension)) {
            return 'application/octet-stream';
        }

        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'bmp' => 'image/bmp',
            'ico' => 'image/x-icon',
        ];

        return $mimeTypes[$extension] ?? 'application/octet-stream';
    }

    /**
     * Show
     *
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
     * Update
     *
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
     * Destroy
     *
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

    /**
     * Export
     *
     * Export members data to Excel.
     */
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
