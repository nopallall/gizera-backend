<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ArticleIndexRequest;
use App\Http\Resources\Api\V1\ArticleDetailResource;
use App\Http\Resources\Api\V1\ArticleResource;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ArticleController extends Controller
{
    /**
     * Display a paginated listing of published articles.
     */
    public function index(ArticleIndexRequest $request): JsonResponse
    {
        $query = Article::query()
            ->published()
            ->with('category');

        // Search by title
        if ($request->filled('search')) {
            $search = (string) $request->string('search')->trim();
            $query->where('title', 'like', "%{$search}%");
        }

        // Filter by category (slug or name)
        if ($request->filled('category')) {
            $category = (string) $request->string('category')->trim();
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('slug', $category)
                    ->orWhere('name', $category);
            });
        }

        // Whitelist sorting by publication date
        $query->orderBy('published_at', $request->getSortDirection());

        // Paginate results with clamped per_page
        $articles = $query->paginate($request->getPerPage());

        return response()->json([
            'success' => true,
            'message' => 'Articles retrieved successfully',
            'data' => ArticleResource::collection($articles),
            'meta' => [
                'current_page' => $articles->currentPage(),
                'last_page' => $articles->lastPage(),
                'per_page' => $articles->perPage(),
                'total' => $articles->total(),
            ],
        ]);
    }

    /**
     * Display the most popular published articles.
     */
    public function popular(): JsonResponse
    {
        $articles = Article::query()
            ->published()
            ->with('category')
            ->orderByDesc('views')
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Popular articles retrieved successfully',
            'data' => ArticleResource::collection($articles),
        ]);
    }

    public function related(string $slug): JsonResponse
    {
        $article = Article::query()
            ->published()
            ->where('slug', $slug)
            ->first();

        if (! $article) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found',
            ], 404);
        }

        $articles = Article::query()
            ->published()
            ->with('category')
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Related articles retrieved successfully',
            'data' => ArticleResource::collection($articles),
        ]);
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $article = Article::query()
            ->published()
            ->with('category')
            ->where('slug', $slug)
            ->first();

        if (! $article) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found',
            ], 404);
        }

        // Generate an anonymous visitor identity.
        $visitorIdentity = hash_hmac(
            'sha256',
            ($request->ip() ?? 'unknown').'|'.$request->userAgent(),
            config('app.key')
        );

        // Count one view per visitor per article within 24 hours.
        $cacheKey = "article:view:{$article->id}:{$visitorIdentity}";

        if (Cache::add($cacheKey, true, now()->addHours(24))) {
            $article->increment('views');
        }

        return response()->json([
            'success' => true,
            'message' => 'Article retrieved successfully',
            'data' => new ArticleDetailResource($article),
        ]);
    }
}
