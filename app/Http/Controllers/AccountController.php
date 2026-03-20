<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Account;
use Dedoc\Scramble\Attributes\QueryParameter;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    private string $lingkup;


    public function __construct(Request $request)
    {
        $lingkup = $request->query('lingkup');

        if (blank($lingkup)) {
            throw new HttpResponseException(ResponseFail::failValidation("Nilai 'lingkup' tidak boleh kosong."));
        }

        $normalized = ucfirst(strtolower($lingkup));

        if (!\in_array($normalized, ['Komisariat', 'Wilayah', 'Bansus'])) {
            throw new HttpResponseException(ResponseFail::failValidation("Nilai 'lingkup' tidak valid. Nilai yang diterima: Komisariat, Wilayah, Bansus."));
        }

        $this->lingkup = $normalized;
        $request->merge(['lingkup' => $this->lingkup]);
    }

    private function getQuery()
    {
        return match ($this->lingkup) {
            'Wilayah' => Account::wilayah(),
            'Komisariat' => Account::komisariat(),
            'Bansus' => Account::bansus(),
            default => throw new Exception("Lingkup tidak dikenali"),
        };
    }

    private function komisariatRoute(): bool
    {
        return $this->lingkup === 'Komisariat';
    }

    private function bansusRoute(): bool
    {
        return $this->lingkup === 'Bansus';
    }

    private function findAccount(string|int $id)
    {
        $account = $this->getQuery()->find($id);

        if (!$account) {
            throw new Exception("Tidak ada rekening {$this->lingkup} ditemukan");
        }

        return $account;
    }

    private function belongsToKomisariatUser(Account $account, $user): bool
    {
        return strtolower($account->komisariat) === strtolower($user->komisariat);
    }

    private function validateKomisariat(array $validated, $user, string $context = ''): void
    {
        if (!$this->komisariatRoute()) {
            return;
        }

        $komisariat = $validated['komisariat'] ?? null;

        if ($komisariat && strtolower($komisariat) !== strtolower($user->komisariat)) {
            throw new Exception("Komisariat tidak sesuai" . ($context ? " $context" : ''));
        }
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
        $query = $this->getQuery()->where($request->query());

        // Komisariat hanya bisa lihat milik sendiri
        // if ($this->komisariatRoute()) {
        //     $query->where('komisariat', $request->user()->komisariat);
        // }
        $accounts = $query->orderBy('id', 'desc')->get();
        return ResponseSuccess::successFound(['accounts' => $accounts]);
    }

    /**
     * Store
     *
     * * Store a newly created resource in storage.
     * * Query parameter [lingkup] (required) in ['wilayah', 'komisariat', 'bansus'].
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    #[QueryParameter('lingkup', description: 'Lingkup rekening.', type: 'string', default: 'wilayah', example: 'wilayah', required: true)]
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(Account::rules());
            $validated['lingkup'] = $this->lingkup;

            $this->validateKomisariat($validated, $request->user());
            if (!$this->komisariatRoute()) {
                unset($validated['komisariat']);
            }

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
     * * Query parameter [lingkup] (required) in ['wilayah', 'komisariat', 'bansus'].
     *
     * @param string|int $id
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    #[QueryParameter('lingkup', description: 'Lingkup rekening.', type: 'string', default: 'wilayah', example: 'wilayah', required: true)]
    public function show(string|int $id, Request $request)
    {
        return ResponseFail::failMethodNotAllowed();
        // try {
        //     $account = $this->findAccount($id);

        //     if ($this->komisariatRoute() && !$this->belongsToKomisariatUser($account, $request->user())) {
        //         return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
        //     }

        //     return ResponseSuccess::successFound(['account' => $account]);
        // } catch (Exception $e) {
        //     return ResponseFail::exception($e);
        // }
    }

    /**
     * Update
     *
     * * Update the specified resource in storage.
     * * Query parameter [lingkup] (required) in ['wilayah', 'komisariat', 'bansus'].
     *
     * @param Request $request
     * @param string|int $id
     * @return \Illuminate\Http\JsonResponse
     */
    #[QueryParameter('lingkup', description: 'Lingkup rekening.', type: 'string', default: 'wilayah', example: 'wilayah', required: true)]
    public function update(Request $request, string|int $id)
    {
        try {
            $account = $this->findAccount($id);

            // Check komisariat asal
            if ($this->komisariatRoute() && !$this->belongsToKomisariatUser($account, $request->user())) {
                return ResponseFail::failUnauthorized("Komisariat tidak sesuai #1");
            }

            $validated = $request->validate(Account::rules());

            // Check komisariat tujuan
            $this->validateKomisariat($validated, $request->user(), '#2');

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
     * * Query parameter [lingkup] (required) in ['wilayah', 'komisariat', 'bansus'].
     *
     * @param string|int $id
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    #[QueryParameter('lingkup', description: 'Lingkup rekening.', type: 'string', default: 'wilayah', example: 'wilayah', required: true)]
    public function destroy(string|int $id, Request $request)
    {
        try {
            $account = $this->findAccount($id);

            if ($this->komisariatRoute() && !$this->belongsToKomisariatUser($account, $request->user())) {
                return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
            }

            $account->delete();

            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
