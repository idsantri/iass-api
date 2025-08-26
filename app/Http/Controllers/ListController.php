<?php

namespace App\Http\Controllers;

use Exception;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Exceptions\UnauthorizedException;

class ListController extends Controller
{
    protected function listModel()
    {
        return DB::table('lists');
    }

    protected function validateInput(Request $request): array
    {
        $rules = [
            'key' => ['required',],
            'val0' => ['required',],
        ];
        $messages = [
            'key' => "Key list diperlukan!",
            'val0' => "Data list tidak boleh kosong!",
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $data = $request->input();
        unset($data['id']);
        return $data;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lists = $this->listModel()->select('key')->groupBy('key')->get();
        return ResponseSuccess::successFound(['lists' => $lists->pluck('key')]);
    }

    public function getByKey($key)
    {
        $lists = $this->listModel()->where(['key' => $key])->orderBy('val0', 'asc')->get();
        $rep = str_replace('-', '_', $key);
        return ResponseSuccess::successFound(['lists' => $lists->pluck('val0'), $rep => $lists,]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $list = [];
        try {
            $data = $this->validateInput($request);

            $id = $this->listModel()->insertGetId($data);
            $list = $this->listModel()->find($id);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
        return ResponseSuccess::successCreated(['list' => $list]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $list = $this->listModel()->find($id);
        if (!$list) {
            return ResponseFail::failNotFound();
        }

        try {
            $data = $this->validateInput($request);
            $this->listModel()->where('id', $id)->update($data);
            return ResponseSuccess::successUpdated(['list' => $this->listModel()->find($id)]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, Request $request)
    {
        $list = $this->listModel()->find($id);
        if (!$list) {
            return ResponseFail::failNotFound();
        }

        try {
            $this->listModel()->delete($id);
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
