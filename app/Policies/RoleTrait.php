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

    private function checkLingkup($lingkup): bool
    {
        return \array_key_exists(ucfirst(strtolower($lingkup)), $this->roleMap);
    }

    private function hasRole(User $user, string $lingkup): bool
    {
        if (!$this->checkLingkup($lingkup)) {
            return false;
        }
        return $user->hasRole($this->roleMap[ucfirst(strtolower($lingkup))]);
    }

    private function sameKomisariat(User $user, string $activityKomisariat): bool
    {
        return strtolower($activityKomisariat) === strtolower($user->komisariat);
    }
}