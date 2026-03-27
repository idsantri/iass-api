<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\Bansus;
use App\Models\Member;
use App\Models\User;
use App\Policies\ConstantTrait;
use Illuminate\Auth\Access\Response;

/**
 * Summary of AbsencePolicy
 *
 * @note Do not forget to REGISTER this policy in Model or Service
 * @see \App\Models\ActivityAbsence
 */
class AbsencePolicy
{
    use ConstantTrait;
    private const ERROR_DELETE_WILAYAH = 'Akses ditolak: hanya Admin yang dapat menghapus data absen pada lingkup Wilayah';
    private const ERROR_NOT_BANSUS = 'Akses ditolak: hanya anggota Bansus yang dapat melakukan absensi';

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

    public function view(User $user, Activity $activity): Response
    {
        $lingkup = $this->getLingkup($activity);

        if ($lingkup === 'Wilayah') {
            return Response::allow();
        }

        if (!$this->hasRole($activity, $user)) {
            return Response::deny(self::ERROR_ROLE);
        }

        if (!$this->sameKomisariat($activity, $user)) {
            return Response::deny(self::ERROR_KOMISARIAT);
        }

        return Response::allow();
    }

    public function create(User $user, Activity $activity): Response
    {
        if ($activity->locked) {
            return Response::deny(self::ERROR_LOCKED);
        }

        if (!$this->hasRole($activity, $user)) {
            return Response::deny(self::ERROR_ROLE);
        }

        if (strtolower($activity->lingkup) === 'komisariat' && !$this->sameKomisariat($activity, $user)) {
            return Response::deny(self::ERROR_KOMISARIAT);
        }

        return Response::allow();
    }

    public function update(User $user, Activity $activity, Member $member): Response
    {
        if ($activity->locked) {
            return Response::deny(self::ERROR_LOCKED);
        }

        $lingkup = $this->getLingkup($activity);
        switch ($lingkup) {
            case 'Wilayah':
                if (!$user->hasRole(self::ROLE_WILAYAH) && !$user->hasRole(self::ROLE_KOMISARIAT)) {
                    return Response::deny(self::ERROR_ROLE_WILAYAH);
                }
                break;

            case 'Komisariat':
                if (!$user->hasRole(self::ROLE_KOMISARIAT)) {
                    return Response::deny(self::ERROR_ROLE_KOMISARIAT);
                }
                if (!$this->sameKomisariat($activity, $user)) {
                    return Response::deny(self::ERROR_KOMISARIAT);
                }
                break;

            case 'Bansus':
                if (!$user->hasRole(self::ROLE_BANSUS)) {
                    return Response::deny(self::ERROR_ROLE_BANSUS);
                }
                $exists = Bansus::where('member_id', $member->id)->exists();
                if (!$exists) {
                    return Response::deny(self::ERROR_NOT_BANSUS);
                }
                break;

            default:
                return Response::deny(self::ERROR_UNKNOWN_SCOPE);
        }

        return Response::allow();
    }

    public function delete(User $user, Activity $activity): Response
    {
        // Panggil pengecekan create() terlebih dahulu
        $createAccess = $this->create($user, $activity);
        if ($createAccess->denied()) {
            return $createAccess;
        }

        // Hanya Admin yang dapat menghapus data pada lingkup Wilayah
        if (strtolower($activity->lingkup) == 'wilayah' && !$user->hasRole('Admin')) {
            return Response::deny(self::ERROR_DELETE_WILAYAH);
        }

        return Response::allow();
    }
}
