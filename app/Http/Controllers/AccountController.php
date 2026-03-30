<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Account;
use Dedoc\Scramble\Attributes\QueryParameter;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AccountController extends Controller
{
    /**
     * Summary of authorizePolicy
     * 
     * use without try-catch block
     * @param string $action
     * @param mixed[] $args
     * @return void
     */
    private function authorizePolicy(string $action, mixed ...$args): void
    {
        $response = Gate::inspect($action, [Account::class, ...$args]);

        if ($response->denied()) {
            throw new HttpResponseException(ResponseFail::failForbidden($response->message()));
        }
    }

    /**
     * Summary of tryAuthorizePolicy
     * 
     * use in try-catch block
     * @param string $action
     * @param mixed[] $args
     * @return void
     */
    private function tryAuthorizePolicy(string $action, mixed ...$args)
    {
        Gate::authorize($action, [Account::class, ...$args]);
    }

    private function getQuery(string $lingkup)
    {
        return match (strtolower($lingkup)) {
            'wilayah' => Account::wilayah(),
            'komisariat' => Account::komisariat(),
            'bansus' => Account::bansus(),
            default => throw new Exception("Lingkup tidak dikenali"),
        };
    }

    private function findAccount(string|int $id)
    {
        $account = Account::find($id);
        if (!$account) {
            throw new HttpResponseException(ResponseFail::failNotFound("Rekening tidak ditemukan"));
        }
        return $account;
    }

    /**
     * Index
     *
     * * Display a listing of the resource.
     * * Query parameter [lingkup] (required) in ['wilayah', 'komisariat', 'bansus'].
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    #[QueryParameter('lingkup', description: 'Lingkup rekening.', type: 'string', default: 'wilayah', example: 'wilayah', required: true)]
    public function index(Request $request)
    {
        $lingkup = $request->query('lingkup');
        if (!$lingkup) {
            return ResponseFail::failValidation("Query parameter 'lingkup' diperlukan");
        }
        $query = $this->getQuery($lingkup)->where($request->query());

        $accounts = $query->orderBy('id', 'desc')->get();
        return ResponseSuccess::successFound(['accounts' => $accounts]);
    }

    /**
     * Store
     *
     * * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(Account::rules());
            $validated['lingkup'] = ucfirst(strtolower($validated['lingkup']));
            $validated['komisariat'] = ucfirst(strtolower($validated['komisariat'] ?? ''));

            $this->tryAuthorizePolicy('create', $validated);

            $account = Account::create($validated);
            $account->refresh();

            return ResponseSuccess::successCreated(['account' => $account]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Show
     *
     * * Display the specified resource.
     *
     * @param string|int $id
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(string|int $id, Request $request)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Update
     *
     * * Update the specified resource in storage.
     *
     * @param Request $request
     * @param string|int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, string|int $id)
    {
        $account = $this->findAccount($id);
        try {
            $validated = $request->validate(Account::rules());

            $this->tryAuthorizePolicy('update', $account, $validated);

            $account->update($validated);
            return ResponseSuccess::successUpdated(['account' => $account]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Destroy
     *
     * * Remove the specified resource from storage.
     *
     * @param string|int $id
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(string|int $id, Request $request)
    {
        $account = $this->findAccount($id);
        $this->authorizePolicy('delete', $account);
        try {
            $account->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
