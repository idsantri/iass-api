<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\BansusPosition;
use Illuminate\Validation\ValidationException;

class BansusPositionController extends Controller
{

    private function rules()
    {
        return [
            'bansus_id' => ['required', 'numeric', 'exists:bansuses,id'],
            'jabatan' => 'required|string',
            'keterangan' => 'nullable|string'
        ];
    }

    /**
     * Index: Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $positions = BansusPosition::query()
            ->where($request->query())
            ->orderBy('id', 'desc')
            ->get();
        return ResponseSuccess::successFound(['positions' => $positions]);
    }

    /**
     * Store: Add a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate($this->rules());
            $position = BansusPosition::create($data);
            return ResponseSuccess::successCreated(['position' => $position]);
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->first();
            return ResponseFail::failValidation($errors);
        } catch (Exception $e) {
            return ResponseFail::failSave();
        }
    }

    /**
     * Show: Display the specified resource.
     */
    public function show(string|int $id)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Update: Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $position = BansusPosition::find($id);
        if (!$position) {
            return ResponseFail::failNotFound();
        }

        try {
            $data = $request->validate($this->rules());
            $position->update($data);
            return ResponseSuccess::successUpdated(['position' => $position]);
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->first();
            return ResponseFail::failValidation($errors);
        } catch (Exception $e) {
            return ResponseFail::failSave();
        }
    }

    /**
     * Destroy: Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $position = BansusPosition::find($id);
        if (!$position) {
            return ResponseFail::failNotFound();
        }

        try {
            $position->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::failDelete();
        }
    }
}
