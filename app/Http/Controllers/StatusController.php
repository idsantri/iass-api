<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Views;
use App\Models\Santri;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class StatusController extends Controller
{

    private function rules()
    {
        return [
            'member_id' => ['required', 'numeric', 'exists:members,id'],
            'status' => 'required|string',
            'keterangan' => 'nullable|string'
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate($this->rules());
            $status = Status::create($data);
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
    public function show(Status $status)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $status = Status::find($id);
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
        $status = Status::find($id);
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
