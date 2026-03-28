<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Account;
use App\Models\CashFlow;
use Dedoc\Scramble\Attributes\QueryParameter;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CashFlowController extends Controller
{

    private function findCashFlow(string|int $id)
    {
        $cashFlow = CashFlow::find($id);
        if (!$cashFlow) {
            throw new HttpResponseException(ResponseFail::failNotFound("Arus kas tidak ditemukan."));
        }

        return $cashFlow;
    }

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
        $response = Gate::inspect($action, [CashFlow::class, ...$args]);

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
        Gate::authorize($action, [CashFlow::class, ...$args]);
    }

    /**
     * Index 
     * 
     * Display a listing of the resource.
     */
    #[QueryParameter('rekening', description: 'slug rekening.', type: 'string', default: '', example: 'xxxx', required: true)]
    public function index(Request $request)
    {
        $rekening = $request->query('rekening');
        if (!$rekening) {
            return ResponseFail::failValidation("Tentukan rekening.");
        }

        $account = Account::where('slug', $rekening)->first();
        if (!$account) {
            return ResponseFail::failNotFound("Rekening tidak ditemukan.");
        }

        $this->authorizePolicy('viewAny', $account);

        $cash_flows = CashFlow::CashFlowSum()->where('rekening', $rekening)->orderBy('id')->get();

        return ResponseSuccess::successFound([
            'cash_flows' => $cash_flows
        ]);
    }

    /**
     * Store
     * 
     * Store a newly created resource in storage.
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(CashFlow::rules());

            $this->tryAuthorizePolicy('create', $validated['rekening']);

            $cashFlow = CashFlow::create($validated);
            return ResponseSuccess::successCreated(['cash_flow' => $cashFlow]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Show
     * 
     * Display the specified resource.
     * - Note: This endpoint is not implemented and will always return 405 Method Not Allowed.
     */
    public function show(string|int $id)
    {
        return ResponseFail::failMethodNotAllowed();
    }

    /**
     * Update
     * 
     * Update the specified resource in storage.
     * 
     * @param Request $request
     * @param string|int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, string|int $id)
    {

        $cashFlow = $this->findCashFlow($id);
        try {
            $validated = $request->validate(CashFlow::rules());

            if (strtolower($validated['rekening']) !== strtolower($cashFlow->rekening)) {
                return ResponseFail::failValidation("Rekening tidak sesuai.");
            }

            $this->tryAuthorizePolicy('update', $cashFlow);

            $cashFlow->update($validated);
            return ResponseSuccess::successUpdated(['cash_flow' => $cashFlow]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }

    /**
     * Destroy
     * 
     * Remove the specified resource from storage.
     * 
     * @param Request $request
     * @param string|int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(string|int $id)
    {
        $cashFlow = $this->findCashFlow($id);

        $this->authorizePolicy('delete', $cashFlow);

        try {
            $cashFlow->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
