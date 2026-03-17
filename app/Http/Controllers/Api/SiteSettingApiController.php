<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreSiteSettingRequest;
use App\Http\Requests\Api\UpdateSiteSettingRequest;
use App\Http\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SiteSettingApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return SiteSettingResource::collection(
            SiteSetting::query()->latest('id')->paginate(10)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSiteSettingRequest $request): SiteSettingResource
    {
        $item = SiteSetting::query()->create($request->validated());

        return new SiteSettingResource($item);
    }

    /**
     * Display the specified resource.
     */
    public function show(SiteSetting $siteSetting): SiteSettingResource
    {
        return new SiteSettingResource($siteSetting);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSiteSettingRequest $request, SiteSetting $siteSetting): SiteSettingResource
    {
        $siteSetting->update($request->validated());

        return new SiteSettingResource($siteSetting->refresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SiteSetting $siteSetting): JsonResponse
    {
        $siteSetting->delete();

        return response()->json([
            'success' => true,
            'message' => 'SiteSetting deleted successfully',
        ]);
    }
}
