<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\CashFlow;
use App\Models\User;
use App\Policies\ConstantTrait;
use App\Policies\RoleTrait;
use Illuminate\Auth\Access\Response;

class CashFlowPolicy
{
    use RoleTrait, ConstantTrait;
    private const ERROR_PRIVATE_ACCOUNT = 'Akses ditolak: bukan rekening publik';
    private const ERROR_ACCOUNT_NOT_FOUND = 'Akses ditolak: rekening tidak ditemukan';

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user, Account $account): Response
    {
        if ($account->private) {
            if (!$this->hasRole($user, $account->lingkup)) {
                return Response::deny(self::ERROR_PRIVATE_ACCOUNT);
            }
            if (strtolower($account->lingkup) === 'komisariat' && !$this->sameKomisariat($user, $account->komisariat)) {
                return Response::deny(self::ERROR_PRIVATE_ACCOUNT);
            }
        }
        return Response::allow();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CashFlow $cashFlow): Response
    {
        return Response::allow();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, string $rekening): Response
    {
        $account = Account::where('slug', $rekening)->first();
        if (!$account) {
            return Response::deny(self::ERROR_ACCOUNT_NOT_FOUND);
        }

        if (!$this->hasRole($user, $account->lingkup)) {
            return Response::deny(self::ERROR_ROLE);
        }

        if (strtolower($account->lingkup) === 'komisariat' && !$this->sameKomisariat($user, $account->komisariat)) {
            return Response::deny(self::ERROR_KOMISARIAT);
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CashFlow $cashFlow): Response
    {
        return $this->create($user, $cashFlow->rekening);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CashFlow $cashFlow): Response
    {
        return $this->create($user, $cashFlow->rekening);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CashFlow $cashFlow): Response
    {
        return Response::allow();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CashFlow $cashFlow): Response
    {
        return Response::allow();
    }
}
