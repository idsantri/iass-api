<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use App\Models\Activity;
use Dedoc\Scramble\Attributes\QueryParameter;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ActivityController extends Controller
{

    /**
     * Summary of authorizePolicy
     * 
     * use without try-catch block
     * @param string $action
     * @param mixed[] $args
     * @return void
     */
    private function authorizePolicy(string $action, mixed ...$args): void
    {
        $response = Gate::inspect($action, [Activity::class, ...$args]);

        if ($response->denied()) {
            throw new HttpResponseException(ResponseFail::failForbidden($response->message()));
        }
    }

    /**
     * Summary of tryAuthorizePolicy
     * 
     * use in try-catch block
     * @param string $action
     * @param mixed[] $args
     * @return void
     */
    private function tryAuthorizePolicy(string $action, mixed ...$args)
    {
        Gate::authorize($action, [Activity::class, ...$args]);
    }

    private function getQuery($lingkup = null)
    {
        return match (strtolower($lingkup)) {
            'wilayah' => Activity::wilayah(),
            'komisariat' => Activity::komisariat(),
            'bansus' => Activity::bansus(),
            default => throw new Exception("Lingkup tidak dikenali"),
        };
    }

    private function findActivity(string|int $id)
    {
        $activity = Activity::find($id);
        if (!$activity) {
            throw new HttpResponseException(ResponseFail::failNotFound("Tidak ada kegiatan ditemukan"));
        }

        return $activity;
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
        $lingkup = $request->query('lingkup');
        $query = $this->getQuery($lingkup)->where($request->query());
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
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(Activity::rules());
            $validated['lingkup'] = ucfirst(strtolower($validated['lingkup']));
            $validated['komisariat'] = ucfirst(strtolower($validated['komisariat']));

            $this->tryAuthorizePolicy('create', $validated);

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
    public function show(string|int $id, Request $request)
    {
        $activity = $this->findActivity($id);
        $this->authorizePolicy('view', $activity);
        return ResponseSuccess::successFound(['activity' => $activity]);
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
    public function update(Request $request, string|int $id)
    {
        $activity = $this->findActivity($id);
        try {
            $validated = $request->validate(Activity::rules());

            $this->tryAuthorizePolicy('update', $activity, $validated);

            $activity->update($validated);

            return ResponseSuccess::successUpdated(['activity' => $activity]);
        } catch (Exception $e) {
            // throw $e;
            // \Illuminate\Support\Facades\Log::error($e);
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
    public function destroy(string|int $id, Request $request)
    {
        $activity = $this->findActivity($id);
        $this->authorizePolicy('delete', $activity);

        try {
            $activity->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }
    }
}
