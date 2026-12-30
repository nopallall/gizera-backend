<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ServiceDetailResource;
use App\Http\Resources\Api\V1\ServiceResource;
use App\Models\Service;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    /**
     * Get all active services ordered by display_order ascending.
     */
    public function index(): JsonResponse
    {
        $services = Service::query()
            ->active()
            ->ordered()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => ServiceResource::collection($services),
        ]);
    }

    /**
     * Get an active service by slug.
     */
    public function show(string $slug): JsonResponse
    {
        $service = Service::query()
            ->active()
            ->where('slug', $slug)
            ->first();

        if (! $service) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => new ServiceDetailResource($service),
        ]);
    }
}
