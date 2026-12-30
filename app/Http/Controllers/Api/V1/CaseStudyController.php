<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\CaseStudyIndexRequest;
use App\Http\Resources\Api\V1\CaseStudyDetailResource;
use App\Http\Resources\Api\V1\CaseStudyResource;
use App\Models\CaseStudy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CaseStudyController extends Controller
{
    /**
     * Get published case studies.
     */
    public function index(CaseStudyIndexRequest $request): JsonResponse
    {
        $query = CaseStudy::query()
            ->published()
            ->with('industry');

        if ($request->filled('search')) {
            $search = trim((string) preg_replace('/\s+/u', ' ', (string) $request->string('search')->trim()));

            if ($search !== '') {
                $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower($search));
                $query->whereRaw("LOWER(title) LIKE ? ESCAPE '!'", ["%{$escaped}%"]);
            }
        }

        if ($request->filled('industry')) {
            $industry = (string) $request->string('industry')->trim();

            $query->whereHas('industry', function ($q) use ($industry) {
                $q->where('slug', $industry);
            });
        }

        $query->orderBy('published_at', $request->getSortDirection());

        $caseStudies = $query->paginate($request->getPerPage());

        return response()->json([
            'success' => true,
            'message' => 'Case studies retrieved successfully',
            'data' => CaseStudyResource::collection($caseStudies),
            'meta' => [
                'current_page' => $caseStudies->currentPage(),
                'last_page' => $caseStudies->lastPage(),
                'per_page' => $caseStudies->perPage(),
                'total' => $caseStudies->total(),
            ],
        ]);
    }

    /**
     * Get a published case study by slug.
     */
    public function show(Request $request, string $slug): JsonResponse
    {
        $caseStudy = CaseStudy::query()
            ->published()
            ->with('industry')
            ->where('slug', $slug)
            ->first();

        if (! $caseStudy) {
            return response()->json([
                'success' => false,
                'message' => 'Studi kasus tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Case study retrieved successfully',
            'data' => new CaseStudyDetailResource($caseStudy),
        ]);
    }

    /**
     * Get related published case studies / portfolios in the same industry.
     */
    public function related(Request $request, string $slug): JsonResponse
    {
        $validated = $request->validate([
            'limit' => ['nullable', 'integer', 'min:1', 'max:20'],
        ], [
            'limit.integer' => 'Parameter limit harus berupa bilangan bulat positif.',
            'limit.min' => 'Parameter limit minimal 1 item.',
            'limit.max' => 'Parameter limit tidak boleh lebih dari 20 item.',
        ]);

        $caseStudy = CaseStudy::query()
            ->published()
            ->where('slug', $slug)
            ->first();

        if (! $caseStudy) {
            return response()->json([
                'success' => false,
                'message' => 'Studi kasus tidak ditemukan.',
            ], 404);
        }

        $limit = (int) ($validated['limit'] ?? 2);

        $related = CaseStudy::query()
            ->published()
            ->with('industry')
            ->where('industry_id', $caseStudy->industry_id)
            ->where('id', '!=', $caseStudy->id)
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Related case studies retrieved successfully',
            'data' => CaseStudyResource::collection($related),
        ]);
    }
}
