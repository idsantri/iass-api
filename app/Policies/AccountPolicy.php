<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\User;
use App\Policies\ConstantTrait;
use App\Policies\RoleTrait;
use Illuminate\Auth\Access\Response;

class AccountPolicy
{
    use ConstantTrait, RoleTrait;
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Account $account): Response
    {
        return Response::allow();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, array $data): Response
    {
        $lingkup = $data['lingkup'];

        if (!$this->checkLingkup($lingkup)) {
            return Response::deny(self::ERROR_UNKNOWN_SCOPE);
        }

        if (!$this->hasRole($user, $lingkup)) {
            return Response::deny(self::ERROR_ROLE);
        }

        if (strtolower($lingkup) === 'komisariat' && !$this->sameKomisariat($user, $data['komisariat'])) {
            return Response::deny(self::ERROR_KOMISARIAT);
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Account $account, array $newData): Response
    {
        if (!$this->checkLingkup($newData['lingkup'])) {
            return Response::deny(self::ERROR_UNKNOWN_SCOPE);
        }

        if (strtolower($account->lingkup) !== strtolower($newData['lingkup'])) {
            return Response::deny(self::ERROR_DIFF_SCOPE);
        }

        if (!$this->hasRole($user, $account->lingkup)) {
            return Response::deny(self::ERROR_ROLE);
        }

        if (strtolower($account->lingkup) === 'komisariat') {
            if (!$this->sameKomisariat($user, $account->komisariat)) {
                return Response::deny(self::ERROR_KOMISARIAT);
            } elseif (strtolower($account->komisariat) != strtolower($newData['komisariat'])) {
                return Response::deny(self::ERROR_DIFF_KOMISARIAT);
            }
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Account $account): Response
    {
        if (!$this->hasRole($user, $account->lingkup)) {
            return Response::deny(self::ERROR_ROLE);
        }

        if (strtolower($account->lingkup) === 'komisariat') {
            if (!$this->sameKomisariat($user, $account->komisariat)) {
                return Response::deny(self::ERROR_KOMISARIAT);
            }
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Account $account): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Account $account): bool
    {
        return false;
    }
}
