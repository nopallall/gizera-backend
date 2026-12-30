<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ClientResource;
use App\Models\Client;
use Illuminate\Http\JsonResponse;

class ClientController extends Controller
{
    /**
     * Get all active clients ordered by display_order ascending.
     */
    public function index(): JsonResponse
    {
        $clients = Client::query()
            ->active()
            ->ordered()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => ClientResource::collection($clients),
        ]);
    }
}
