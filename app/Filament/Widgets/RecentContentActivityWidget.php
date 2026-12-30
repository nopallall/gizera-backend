<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\CaseStudy;
use Filament\Widgets\Widget;

class RecentContentActivityWidget extends Widget
{
    protected static ?int $sort = 3;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 2,
    ];

    protected string $view = 'filament.widgets.recent-content-activity-widget';

    public bool $hasError = false;

    public function getActivities(): array
    {
        $this->hasError = false;

        try {
            $articles = Article::with('category')
                ->latest('updated_at')
                ->take(6)
                ->get()
                ->map(fn (Article $article) => [
                    'id' => $article->id,
                    'title' => $article->title,
                    'type' => 'Artikel Wawasan',
                    'type_key' => 'article',
                    'meta' => $article->category?->name ?? 'Tanpa Kategori',
                    'status' => $article->status,
                    'status_label' => match ($article->status) {
                        'published' => 'Dipublikasikan',
                        'scheduled' => 'Terjadwal',
                        'draft' => 'Draft',
                        'archived' => 'Diarsipkan',
                        default => ucfirst($article->status),
                    },
                    'date' => $article->updated_at ?? $article->created_at,
                    'url' => route('filament.admin.resources.articles.edit', $article),
                ]);

            $caseStudies = CaseStudy::with('industry')
                ->latest('updated_at')
                ->take(6)
                ->get()
                ->map(fn (CaseStudy $caseStudy) => [
                    'id' => $caseStudy->id,
                    'title' => $caseStudy->title,
                    'type' => 'Portofolio',
                    'type_key' => 'case_study',
                    'meta' => $caseStudy->industry?->name ?? ($caseStudy->client_name ?? 'Portofolio'),
                    'status' => $caseStudy->status,
                    'status_label' => match ($caseStudy->status) {
                        'published' => 'Dipublikasikan',
                        'scheduled' => 'Terjadwal',
                        'draft' => 'Draft',
                        'archived' => 'Diarsipkan',
                        default => ucfirst($caseStudy->status),
                    },
                    'date' => $caseStudy->updated_at ?? $caseStudy->created_at,
                    'url' => route('filament.admin.resources.case-studies.edit', $caseStudy),
                ]);

            return $articles->concat($caseStudies)
                ->sortByDesc('date')
                ->take(7)
                ->values()
                ->all();
        } catch (\Throwable $exception) {
            report($exception);
            $this->hasError = true;

            return [];
        }
    }
}
