<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\User;
use App\Policies\ConstantTrait;
use App\Policies\RoleTrait;
use Illuminate\Auth\Access\Response;

class ActivityPolicy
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
    public function view(User $user, Activity $activity): Response
    {
        if (strtolower($activity->lingkup) === 'wilayah') {
            return Response::allow();
        }

        if (!$this->hasRole($user, $activity->lingkup)) {
            return Response::deny(self::ERROR_ROLE);
        }

        if (strtolower($activity->lingkup) === 'komisariat' && !$this->sameKomisariat($user, $activity->komisariat)) {
            return Response::deny(self::ERROR_KOMISARIAT);
        }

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
    public function update(User $user, Activity $activity, array $newData): Response
    {
        if (!$this->checkLingkup($newData['lingkup'])) {
            return Response::deny(self::ERROR_UNKNOWN_SCOPE);
        }

        if (strtolower($activity->lingkup) !== strtolower($newData['lingkup'])) {
            return Response::deny(self::ERROR_DIFF_SCOPE);
        }

        if (!$this->hasRole($user, $activity->lingkup)) {
            return Response::deny(self::ERROR_ROLE);
        }

        if (strtolower($activity->lingkup) === 'komisariat') {
            if (!$this->sameKomisariat($user, $activity->komisariat)) {
                return Response::deny(self::ERROR_KOMISARIAT);
            } elseif (strtolower($activity->komisariat) != strtolower($newData['komisariat'])) {
                return Response::deny(self::ERROR_DIFF_KOMISARIAT);
            }
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Activity $activity): Response
    {
        if (!$this->hasRole($user, $activity->lingkup)) {
            return Response::deny(self::ERROR_ROLE);
        }

        if (strtolower($activity->lingkup) === 'komisariat') {
            if (!$this->sameKomisariat($user, $activity->komisariat)) {
                return Response::deny(self::ERROR_KOMISARIAT);
            }
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Activity $activity): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Activity $activity): bool
    {
        return false;
    }
}
