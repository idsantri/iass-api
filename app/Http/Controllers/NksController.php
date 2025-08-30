<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Nks;
use Exception;
use Illuminate\Http\Request;

class NksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nks = Nks::orderBy('id', 'desc')->get();
        return ResponseSuccess::successFound(['nks' => $nks]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(Nks::rules());
            $nks = Nks::create($validated);
            return ResponseSuccess::successCreated(['nks' => $nks]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string|int $id)
    {
        $nks = Nks::find($id);
        if (!$nks) {
            return ResponseFail::failNotFound();
        }
        return ResponseSuccess::successFound(['nks' => $nks]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string|int $id)
    {
        $nks = Nks::find($id);
        if (!$nks) {
            return ResponseFail::failNotFound('Tidak ada anggota ditemukan');
        }

        try {
            $validated = $request->validate(Nks::rules($id));
            $nks->update($validated);
            return ResponseSuccess::successUpdated(['nks' => $nks]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Nks $nks)
    {
        $nks->delete();
        return ResponseSuccess::successDeleted();
    }
}
