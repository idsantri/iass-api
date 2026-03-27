<?php
namespace App\Policies;

use App\Models\Activity;
use App\Models\User;
use App\Policies\ConstantTrait;

trait RoleTrait
{
    use ConstantTrait;

    private function getLingkup(Activity $activity): string
    {
        return ucfirst(strtolower($activity->lingkup));
    }

    private function hasRole(Activity $activity, User $user): bool
    {
        $lingkup = $this->getLingkup($activity);
        return $user->hasRole($this->roleMap[$lingkup]);
    }

    private function sameKomisariat(Activity $activity, User $user): bool
    {
        return strtolower($activity->komisariat) === strtolower($user->komisariat);
    }
}