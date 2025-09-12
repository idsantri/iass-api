<?php

namespace App\Http\Controllers;

use App\Models\Nks;
use App\Models\NksNote;
use Exception;
use Illuminate\Http\Request;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;

class NksNoteController extends Controller
{

    private function findNote(string|int $id)
    {
        $note = NksNote::find($id);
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
        if (!isset($params['nks_id'])) {
            return ResponseFail::failUnprocessableEntity('Parameter nks diperlukan');
        }

        $notes = NksNote::where($params)->orderBy('created_at', 'desc')->get();
        $nks = Nks::where('id', $params['nks_id'])->first();

        return ResponseSuccess::successFound([
            'nks' => $nks,
            'notes' => $notes,
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(NksNote::rules());
            $note = NksNote::create($validated);
            return ResponseSuccess::successCreated(['note' => $note]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string|int $id)
    {
        try {
            $note = $this->findNote($id);
            $nks = Nks::find($note->nks_id);
            return ResponseSuccess::successFound(['note' => $note, 'nks' => $nks]);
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
            $validated = $request->validate(NksNote::rules());
            $note->update($validated);
            return ResponseSuccess::successUpdated(['note' => $note]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string|int $id)
    {
        try {
            $note = $this->findNote($id);
            $note->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
