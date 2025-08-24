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
        $anggota = Anggota::joinStatusMax()->get();
        return ResponseSuccess::successFound(['anggota' => $anggota]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {
            $validated = $request->validate(Anggota::rules());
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
        $anggota = Anggota::joinStatusMax()->find($id);
        if (!$anggota) {
            return ResponseFail::failNotFound('Tidak ada anggota ditemukan');
        }
        $anggota->load('status');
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

        try {
            $validated = $request->validate(Anggota::rules($id));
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
