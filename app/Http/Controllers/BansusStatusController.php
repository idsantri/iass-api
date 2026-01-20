<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\BansusStatus;
use Illuminate\Validation\ValidationException;

class BansusStatusController extends Controller
{

    private function rules()
    {
        return [
            'bansus_id' => ['required', 'numeric', 'exists:bansuses,id'],
            'status' => 'required|string',
            'keterangan' => 'nullable|string'
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $statuses = BansusStatus::query()
            ->where($request->query())
            ->orderBy('id', 'desc')
            ->get();

        return ResponseSuccess::successFound(['statuses' => $statuses]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate($this->rules());
            $status = BansusStatus::create($data);
            return ResponseSuccess::successCreated(['status' => $status]);
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->first();
            return ResponseFail::failValidation($errors);
        } catch (Exception $e) {
            return ResponseFail::failSave();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string|int $id)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $status = BansusStatus::find($id);
        if (!$status) {
            return ResponseFail::failNotFound();
        }

        try {
            $data = $request->validate($this->rules());
            $status->update($data);
            return ResponseSuccess::successUpdated(['status' => $status]);
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->first();
            return ResponseFail::failValidation($errors);
        } catch (Exception $e) {
            return ResponseFail::failSave();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $status = BansusStatus::find($id);
        if (!$status) {
            return ResponseFail::failNotFound();
        }

        try {
            $status->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::failDelete();
        }
    }
}
