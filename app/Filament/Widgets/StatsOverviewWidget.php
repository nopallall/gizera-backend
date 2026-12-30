<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\CaseStudy;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    protected int|array|null $columns = [
        'default' => 1,
        'sm' => 2,
        'lg' => 4,
    ];

    protected function getStats(): array
    {
        $articleCounts = Article::selectRaw("
            count(*) as total,
            sum(case when status = 'published' then 1 else 0 end) as published_count,
            sum(case when status = 'draft' then 1 else 0 end) as draft_count,
            sum(case when status = 'scheduled' then 1 else 0 end) as scheduled_count,
            sum(case when status = 'archived' then 1 else 0 end) as archived_count
        ")->first();

        $caseStudyCounts = CaseStudy::selectRaw("
            count(*) as total,
            sum(case when status = 'published' then 1 else 0 end) as published_count,
            sum(case when status = 'draft' then 1 else 0 end) as draft_count,
            sum(case when status = 'scheduled' then 1 else 0 end) as scheduled_count,
            sum(case when status = 'archived' then 1 else 0 end) as archived_count
        ")->first();

        $contactCounts = ContactMessage::selectRaw("
            count(*) as total,
            sum(case when status = 'unread' then 1 else 0 end) as unread_count
        ")->first();

        $subscriberCounts = NewsletterSubscriber::selectRaw('
            count(*) as total,
            sum(case when is_active = 1 then 1 else 0 end) as active_count
        ')->first();

        $artTotal = (int) ($articleCounts?->total ?? 0);
        $artPub = (int) ($articleCounts?->published_count ?? 0);
        $artDraft = (int) ($articleCounts?->draft_count ?? 0);
        $artSched = (int) ($articleCounts?->scheduled_count ?? 0);
        $artArch = (int) ($articleCounts?->archived_count ?? 0);

        $csTotal = (int) ($caseStudyCounts?->total ?? 0);
        $csPub = (int) ($caseStudyCounts?->published_count ?? 0);
        $csDraft = (int) ($caseStudyCounts?->draft_count ?? 0);
        $csSched = (int) ($caseStudyCounts?->scheduled_count ?? 0);
        $csArch = (int) ($caseStudyCounts?->archived_count ?? 0);

        $totalPublished = $artPub + $csPub;
        $totalDraft = $artDraft + $csDraft;
        $totalScheduled = $artSched + $csSched;
        $totalArchived = $artArch + $csArch;

        $contactTotal = (int) ($contactCounts?->total ?? 0);
        $contactUnread = (int) ($contactCounts?->unread_count ?? 0);

        $subscriberTotal = (int) ($subscriberCounts?->total ?? 0);
        $subscriberActive = (int) ($subscriberCounts?->active_count ?? 0);

        return [
            Stat::make('Total Artikel Wawasan', number_format($artTotal))
                ->description("{$artPub} terbit · {$artDraft} draft")
                ->descriptionIcon(Heroicon::OutlinedDocumentText)
                ->color('primary')
                ->url(route('filament.admin.resources.articles.index')),

            Stat::make('Total Portofolio', number_format($csTotal))
                ->description("{$csPub} terbit · {$csDraft} draft")
                ->descriptionIcon(Heroicon::OutlinedBriefcase)
                ->color('info')
                ->url(route('filament.admin.resources.case-studies.index')),

            Stat::make('Pesan Kontak Belum Dibaca', number_format($contactUnread))
                ->description("{$contactTotal} total pesan masuk")
                ->descriptionIcon(Heroicon::OutlinedEnvelope)
                ->color($contactUnread > 0 ? 'warning' : 'success')
                ->url(route('filament.admin.resources.contact-messages.index')),

            Stat::make('Total Subscriber Aktif', number_format($subscriberActive))
                ->description("{$subscriberTotal} total subscriber")
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->color('info')
                ->url(route('filament.admin.resources.newsletter-subscribers.index')),

            Stat::make('Total Published', number_format($totalPublished))
                ->description("{$artPub} artikel · {$csPub} portofolio")
                ->descriptionIcon(Heroicon::OutlinedCheckCircle)
                ->color('success'),

            Stat::make('Total Draft', number_format($totalDraft))
                ->description("{$artDraft} artikel · {$csDraft} portofolio")
                ->descriptionIcon(Heroicon::OutlinedDocument)
                ->color('gray'),

            Stat::make('Total Scheduled', number_format($totalScheduled))
                ->description("{$artSched} artikel · {$csSched} portofolio")
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->color('warning'),

            Stat::make('Total Archived', number_format($totalArchived))
                ->description("{$artArch} artikel · {$csArch} portofolio")
                ->descriptionIcon(Heroicon::OutlinedArchiveBox)
                ->color('danger'),
        ];
    }
}
