<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Account;
use App\Models\CashFlow;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Exception;

class CashFlowController extends Controller
{
    private string $rekening;
    private Account|null $account;
    private string $lingkup;
    private bool $hasRole;

    public function __construct(Request $request)
    {
        $user = $request->user();
        $rekening = $request->get('rekening');
        if (blank($rekening)) {
            throw new HttpResponseException(ResponseFail::failValidation("Tentukan rekening."));
        }
        $this->rekening = $rekening;
        $this->account = Account::where('slug', $rekening)->first();
        if (!$this->account) {
            throw new HttpResponseException(ResponseFail::failValidation("Rekening tidak ditemukan."));
        }

        $this->lingkup = ucfirst(strtolower($this->account->lingkup));

        $roleMap = [
            'Wilayah' => 'Pengurus Wilayah',
            'Komisariat' => 'Pengurus Komisariat',
            'Bansus' => 'Bansus',
        ];
        $this->hasRole = $user->hasRole($roleMap[$this->lingkup]);

    }

    private function findCashFlow(string|int $id)
    {
        $cashFlow = CashFlow::find($id);
        if (!$cashFlow) {
            throw new HttpResponseException(ResponseFail::failNotFound("Arus kas tidak ditemukan."));
        }

        if ($cashFlow->rekening !== $this->account->slug) {
            throw new HttpResponseException(ResponseFail::failForbidden("Arus kas tidak berada di rekening ini."));
        }
        return $cashFlow;
    }

    /**
     * Index 
     * 
     * Display a listing of the resource.
     */
    #[QueryParameter('rekening', description: 'slug rekening.', type: 'string', default: '', example: 'xxxx', required: true)]
    public function index(Request $request)
    {
        if (!$this->hasRole && $this->account->private) {
            return ResponseFail::failForbidden("Bukan rekening publik");
        }
        $cash_flows = CashFlow::CashFlowSum()->where('rekening', $this->rekening)->orderBy('id')->get();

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
        if (!$this->hasRole) {
            return ResponseFail::failForbidden("Tidak memiliki akses ke rekening ini");
        }
        try {
            $validated = $request->validate(CashFlow::rules());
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
    #[QueryParameter('rekening', description: 'slug rekening.', type: 'string', default: '', example: 'xxxx', required: true)]
    public function update(Request $request, string|int $id)
    {
        $cashFlow = $this->findCashFlow($id);
        if (!$this->hasRole) {
            return ResponseFail::failForbidden("Tidak memiliki akses ke rekening ini");
        }

        try {
            $validated = $request->validate(CashFlow::rules());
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
    #[QueryParameter('rekening', description: 'slug rekening.', type: 'string', default: '', example: 'xxxx', required: true)]
    public function destroy(Request $request, string|int $id)
    {
        $cashFlow = $this->findCashFlow($id);
        if (!$this->hasRole) {
            return ResponseFail::failForbidden("Tidak memiliki akses ke rekening ini");
        }

        try {
            $cashFlow->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
