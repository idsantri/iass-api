<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use Exception;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $anggota = Anggota::maxStatus()->get();
        return ResponseSuccess::successFound(['anggota' => $anggota]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|string|unique:anggota,id',
            'nama' => 'required|string|min:5|max:50',
            'nik' => 'nullable|digits:16|unique:anggota,nik',
            'tmp_lahir' => 'nullable|string|max:100',
            'tgl_lahir' => 'nullable|date',

            'jl' => 'nullable|string|max:255',
            'rt' => 'nullable|integer|min:1|max:99',
            'rw' => 'nullable|integer|min:1|max:99',
            'desa' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kabupaten' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|size:5',

            'no_hp' => 'nullable|string|max:16',
            'email' => 'nullable|email|max:100|unique:anggota,email',

            'th_berhenti' => 'nullable|digits:4',
            'wilayah' => 'required|string|max:50',
            'komisariat' => 'required|string|max:50',
            'kelompok' => 'required|string|max:50',
        ]);
        try {
            $anggota = Anggota::create($validated);
            return ResponseSuccess::successCreated(['anggota' => $anggota]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $anggota = Anggota::maxStatus()->find($id);
        if (!$anggota) {
            return ResponseFail::failNotFound('Tidak ada anggota ditemukan');
        }
        return ResponseSuccess::successFound(['anggota' => $anggota]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $anggota = Anggota::find($id);
        if (!$anggota) {
            return ResponseFail::failNotFound('Tidak ada anggota ditemukan');
        }

        $validated = $request->validate([
            'id' => 'required|string|unique:anggota,id,' . $id,
            'nama' => 'required|string|min:5|max:50',
            'nik' => 'nullable|digits:16|unique:anggota,nik,' . $id,
            'tmp_lahir' => 'nullable|string|max:100',
            'tgl_lahir' => 'nullable|date',

            'jl' => 'nullable|string|max:255',
            'rt' => 'nullable|integer|min:1|max:99',
            'rw' => 'nullable|integer|min:1|max:99',
            'desa' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kabupaten' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|size:5',

            'no_hp' => 'nullable|string|max:16',
            'email' => 'nullable|email|max:100|unique:anggota,email,' . $id,

            'th_berhenti' => 'nullable|digits:4',
            'wilayah' => 'required|string|max:50',
            'komisariat' => 'required|string|max:50',
            'kelompok' => 'required|string|max:50',
        ]);

        try {
            $anggota->update($validated);
            return ResponseSuccess::successUpdated(['anggota' => $anggota]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Anggota $id)
    {
        $id->delete();
        return ResponseSuccess::successDeleted();
    }
}
