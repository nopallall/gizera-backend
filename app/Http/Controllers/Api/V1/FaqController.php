<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\FaqIndexRequest;
use App\Http\Resources\Api\V1\FaqResource;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;

class FaqController extends Controller
{
    /**
     * Get all active FAQs ordered by display_order ascending, with optional category filter.
     */
    public function index(FaqIndexRequest $request): JsonResponse
    {
        $query = Faq::query()
            ->active()
            ->ordered();

        if ($request->filled('category')) {
            $category = (string) $request->string('category')->trim();
            $query->where('category', $category);
        }

        $faqs = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => FaqResource::collection($faqs),
        ]);
    }
}
