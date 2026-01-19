<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Bansus;
use Exception;
use Illuminate\Http\Request;

class BansusController extends Controller
{

    private function findBansus(string $id): Bansus|null
    {
        $bansus = Bansus::find($id);
        if (!$bansus) {
            throw new Exception('Bansus dengan ID ' . $id . ' tidak ditemukan', 404);
        }
        return $bansus;
    }

    public function index()
    {
        $bansuses = Bansus::joins()->get();
        $bansuses->load('member');
        return ResponseSuccess::successFound(['bansuses' => $bansuses]);
    }

    public function show(string $id)
    {
        try {
            $bansus = $this->findBansus($id);
            $bansus = $bansus->joins()->where('bansuses.id', $bansus->id)->first();
            $bansus->load('member');
            return ResponseSuccess::successFound(['bansus' => $bansus]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    public function store(Request $request)
    {
        try {
            $validate = $request->validate(Bansus::rules());
            $bansus = Bansus::create($validate);
            $bansus = $bansus->joins()->where('bansuses.id', $bansus->id)->first();
            $bansus->load('member');
            return ResponseSuccess::successCreated(['bansus' => $bansus]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    public function update(Request $request, string $id)
    {
        return ResponseFail::failMethodNotAllowed();
        // try {
        //     $bansus = $this->findBansus($id);
        //     $validated = $request->validate(Bansus::rules());
        //     $bansus->update($validated);
        //     // $bansus->load('member');
        //     return ResponseSuccess::successUpdated(['bansus' => $bansus]);
        // } catch (Exception $e) {
        //     return ResponseFail::exception($e);
        // }

    }

    public function destroy(string $id)
    {
        try {
            $bansus = $this->findBansus($id);
            $bansus->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
