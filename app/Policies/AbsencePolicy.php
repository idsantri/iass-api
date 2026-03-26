<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\Bansus;
use App\Models\Member;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Summary of AbsencePolicy
 * 
 * @note Do not forget to REGISTER this policy in Model or Service
 * @see \App\Models\ActivityAbsence
 */
class AbsencePolicy
{
    use RoleTrait;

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
            return Response::deny('Akses tidak sesuai dengan lingkup kegiatan', 403);
        }

        if (!$this->sameKomisariat($activity, $user)) {
            return Response::deny('Komisariat tidak sesuai', 403);
        }

        return Response::allow();
    }

    public function create(User $user, Activity $activity): Response
    {
        if ($activity->locked) {
            // Menggunakan kode 401 agar Controller men-trigger failUnauthorized
            return Response::deny('Kegiatan sudah terkunci', 401);
        }

        if (!$this->hasRole($activity, $user)) {
            return Response::deny('Akses tidak sesuai dengan lingkup kegiatan', 403);
        }

        if (strtolower($activity->lingkup) === 'komisariat' && !$this->sameKomisariat($activity, $user)) {
            return Response::deny('Komisariat tidak sesuai', 403);
        }

        return Response::allow();
    }

    public function update(User $user, Activity $activity, Member $member): Response
    {
        if ($activity->locked) {
            return Response::deny('Kegiatan sudah terkunci', 401);
        }

        $lingkup = $this->getLingkup($activity);
        switch ($lingkup) {
            case 'Wilayah':
                if (!$user->hasRole(self::ROLE_WILAYAH) && !$user->hasRole(self::ROLE_KOMISARIAT)) {
                    return Response::deny('Akses tidak sesuai dengan lingkup kegiatan', 403);
                }
                break;

            case 'Komisariat':
                if (!$user->hasRole(self::ROLE_KOMISARIAT) || !$this->sameKomisariat($activity, $user)) {
                    return Response::deny('Akses tidak sesuai dengan lingkup kegiatan atau komisariat tidak sesuai', 403);
                }
                break;

            case 'Bansus':
                if (!$user->hasRole(self::ROLE_BANSUS)) {
                    return Response::deny('Akses tidak sesuai dengan lingkup kegiatan', 403);
                }
                $exists = Bansus::where('member_id', $member->id)->exists();
                if (!$exists) {
                    return Response::deny('Hanya anggota Bansus yang dapat melakukan absensi pada kegiatan lingkup Bansus', 403);
                }
                break;

            default:
                return Response::deny('Lingkup kegiatan tidak dikenal', 403);
        }

        return Response::allow();
    }

    public function delete(User $user, Activity $activity): Response
    {
        // Panggil pengecekan create() terlebih dahulu (menggantikan accessWrite)
        $createAccess = $this->create($user, $activity);
        if ($createAccess->denied()) {
            return $createAccess;
        }

        // Hanya Admin yang dapat menghapus data pada lingkup Wilayah
        if (strtolower($activity->lingkup) == 'wilayah' && !$user->hasRole('Admin')) {
            return Response::deny('Hanya Admin yang dapat menghapus data absen pada kegiatan lingkup Wilayah', 401);
        }

        return Response::allow();
    }
}