<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\TestimonialResource;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;

class TestimonialController extends Controller
{
    /**
     * Get all active testimonials ordered by display_order ascending.
     */
    public function index(): JsonResponse
    {
        $testimonials = Testimonial::query()
            ->active()
            ->ordered()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => TestimonialResource::collection($testimonials),
        ]);
    }
}
