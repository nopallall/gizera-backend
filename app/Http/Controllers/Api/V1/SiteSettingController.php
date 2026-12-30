<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\SiteSettingResource;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;

class SiteSettingController extends Controller
{
    /**
     * Get the site settings.
     */
    public function show(): JsonResponse
    {
        $settings = SiteSetting::cached();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => new SiteSettingResource($settings),
        ]);
    }
}
