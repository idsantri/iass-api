<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Activity;
use Dedoc\Scramble\Attributes\QueryParameter;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

class ActivityController extends Controller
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
            'Wilayah' => Activity::wilayah(),
            'Komisariat' => Activity::komisariat(),
            'Bansus' => Activity::bansus(),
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

    private function findActivity(string|int $id)
    {
        $activity = $this->getQuery()->find($id);

        if (!$activity) {
            throw new Exception("Tidak ada kegiatan {$this->lingkup} ditemukan");
        }

        return $activity;
    }

    private function belongsToKomisariatUser(Activity $activity, $user): bool
    {
        return strtolower($activity->komisariat) === strtolower($user->komisariat);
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
    #[QueryParameter('lingkup', description: 'Lingkup kegiatan.', type: 'string', default: 'wilayah', example: 'wilayah', required: true)]
    public function index(Request $request)
    {
        $query = $this->getQuery()->where($request->query());

        // Komisariat hanya bisa lihat milik sendiri
        // if ($this->shouldCheckKomisariat()) {
        //     $query->where('komisariat', $request->user()->komisariat);
        // }

        $activities = $query->orderBy('tgl_m', 'desc')->get();

        return ResponseSuccess::successFound(['activities' => $activities]);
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
    #[QueryParameter('lingkup', description: 'Lingkup kegiatan.', type: 'string', default: 'wilayah', example: 'wilayah', required: true)]
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(Activity::rules());

            $this->validateKomisariat($validated, $request->user());

            $activity = Activity::create($validated);

            return ResponseSuccess::successCreated(['activity' => $activity]);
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
    #[QueryParameter('lingkup', description: 'Lingkup kegiatan.', type: 'string', default: 'wilayah', example: 'wilayah', required: true)]
    public function show(string|int $id, Request $request)
    {
        try {
            $activity = $this->findActivity($id);

            if ($this->komisariatRoute() && !$this->belongsToKomisariatUser($activity, $request->user())) {
                return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
            }

            return ResponseSuccess::successFound(['activity' => $activity]);
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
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
    #[QueryParameter('lingkup', description: 'Lingkup kegiatan.', type: 'string', default: 'wilayah', example: 'wilayah', required: true)]
    public function update(Request $request, string|int $id)
    {
        try {
            $activity = $this->findActivity($id);

            // Check komisariat asal
            if ($this->komisariatRoute() && !$this->belongsToKomisariatUser($activity, $request->user())) {
                return ResponseFail::failUnauthorized("Komisariat tidak sesuai #1");
            }

            $validated = $request->validate(Activity::rules($id));

            // Check komisariat tujuan
            $this->validateKomisariat($validated, $request->user(), '#2');

            $activity->update($validated);

            return ResponseSuccess::successUpdated(['activity' => $activity]);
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
    #[QueryParameter('lingkup', description: 'Lingkup kegiatan.', type: 'string', default: 'wilayah', example: 'wilayah', required: true)]
    public function destroy(string|int $id, Request $request)
    {
        try {
            $activity = $this->findActivity($id);

            if ($this->komisariatRoute() && !$this->belongsToKomisariatUser($activity, $request->user())) {
                return ResponseFail::failUnauthorized("Komisariat tidak sesuai");
            }

            $activity->delete();

            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
