<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\ActivityNote;
use App\Models\User;
use App\Policies\ConstantTrait;
use App\Policies\RoleTrait;
use Illuminate\Auth\Access\Response;

/**
 * Summary of NotePolicy
 *
 * Do not forget to REGISTER this policy in Model or Service
 * @see \App\Models\ActivityNote
 */
class NotePolicy
{
    use RoleTrait, ConstantTrait;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user, Activity $activity): Response
    {
        $lingkup = $this->getLingkup($activity);

        if (strtolower($lingkup) === 'wilayah' || strtolower($lingkup) === 'bansus') {
            return Response::allow();
        }

        if (!$this->hasRole($user, $lingkup)) {
            return Response::deny(self::ERROR_ROLE);
        }

        if (!$this->sameKomisariat($user, $activity->komisariat)) {
            return Response::deny(self::ERROR_KOMISARIAT);
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Activity $activity): Response
    {
        return $this->viewAny($user, $activity);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Activity $activity): Response
    {
        if ($activity->locked) {
            return Response::deny(self::ERROR_LOCKED);
        }

        if (!$this->hasRole($user, $this->getLingkup($activity))) {
            return Response::deny(self::ERROR_ROLE);
        }

        if (strtolower($activity->lingkup) === 'komisariat' && !$this->sameKomisariat($user, $activity->komisariat)) {
            return Response::deny(self::ERROR_KOMISARIAT);
        }

        return Response::allow();

    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Activity $activity): Response
    {
        return $this->create($user, $activity);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Activity $activity): Response
    {
        return $this->create($user, $activity);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ActivityNote $activityNote): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ActivityNote $activityNote): bool
    {
        return false;
    }
}
