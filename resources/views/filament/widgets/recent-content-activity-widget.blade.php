<x-filament-widgets::widget class="fi-wi-activity-widget">
    <div class="fi-wi-activity">
        <!-- Widget Header -->
        <div class="fi-wi-activity-header">
            <div>
                <h2 class="fi-wi-activity-heading">
                    Aktivitas Konten Terbaru
                </h2>
                <p class="fi-wi-activity-subheading">
                    Pembaruan artikel wawasan dan studi kasus terkini dari database.
                </p>
            </div>
            <div>
                <a href="{{ route('filament.admin.resources.articles.index') }}"
                   class="fi-wi-activity-link-all">
                    <span>Semua Konten</span>
                    <svg style="width: 12px; height: 12px; min-width: 12px; min-height: 12px;" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>

        @php
            $activities = $this->getActivities();
        @endphp

        <div wire:loading wire:target="$refresh" style="display: none;">
            <div class="fi-wi-activity-list">
                @for($i = 0; $i < 4; $i++)
                    <div class="fi-wi-activity-card" aria-hidden="true">
                        <div class="fi-wi-activity-card-left" style="width: 100%;">
                            <div class="gizera-skeleton" style="width: 2.5rem; height: 2.5rem; border-radius: 0.65rem;"></div>
                            <div style="flex: 1; display: flex; flex-direction: column; gap: 0.4rem;">
                                <div class="gizera-skeleton" style="height: 0.9rem; width: 62%;"></div>
                                <div class="gizera-skeleton" style="height: 0.7rem; width: 38%;"></div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <div wire:loading.remove wire:target="$refresh">
        @if($this->hasError)
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2.5rem 1rem; text-align: center; flex: 1;">
                <p style="font-size: 0.875rem; font-weight: 600; color: #9F1239; margin: 0;">Gagal memuat aktivitas konten</p>
                <p style="font-size: 0.75rem; color: #64748B; margin-top: 0.25rem;">Terjadi kesalahan saat mengambil data terbaru.</p>
                <button type="button" wire:click="$refresh" class="fi-wi-activity-link-all" style="margin-top: 0.75rem; cursor: pointer;">
                    Coba Lagi
                </button>
            </div>
        @elseif(empty($activities))
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2.5rem 1rem; text-align: center; flex: 1;">
                <div style="width: 3rem; height: 3rem; border-radius: 0.75rem; background: #EFF6FF; color: #2563EB; display: flex; align-items: center; justify-content: center; margin-bottom: 0.75rem;">
                    <svg style="width: 22px; height: 22px; min-width: 22px; min-height: 22px;" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p style="font-size: 0.875rem; font-weight: 600; color: #334155; margin: 0;">Belum ada aktivitas konten</p>
                <p style="font-size: 0.75rem; color: #64748B; margin-top: 0.25rem;">Mulai publikasikan artikel wawasan atau studi kasus pertama Anda.</p>
            </div>
        @else
            <div class="fi-wi-activity-list">
                @foreach($activities as $item)
                    @php
                        $isArticle = $item['type_key'] === 'article';
                        $statusClass = match ($item['status']) {
                            'published' => 'status-published',
                            'scheduled' => 'status-scheduled',
                            'draft' => 'status-draft',
                            'archived' => 'status-archived',
                            default => 'status-draft',
                        };
                    @endphp
                    <div class="fi-wi-activity-card">
                        <div class="fi-wi-activity-card-left">
                            <!-- Type Icon Container -->
                            <div class="fi-wi-activity-icon-badge {{ $isArticle ? 'badge-icon-article' : 'badge-icon-case-study' }}">
                                @if($isArticle)
                                    <svg style="width: 18px; height: 18px; min-width: 18px; min-height: 18px;" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                    </svg>
                                @else
                                    <svg style="width: 18px; height: 18px; min-width: 18px; min-height: 18px;" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                @endif
                            </div>

                            <!-- Content Titles & Metadata Hierarchy -->
                            <div class="fi-wi-activity-card-info">
                                <a href="{{ $item['url'] }}" class="fi-wi-activity-item-title">
                                    {{ $item['title'] }}
                                </a>
                                <div class="fi-wi-activity-item-meta">
                                    <span class="meta-type-pill {{ $isArticle ? 'meta-type-article' : 'meta-type-case-study' }}">
                                        {{ $item['type'] }}
                                    </span>
                                    <span class="meta-divider">&bull;</span>
                                    <span class="meta-category">{{ $item['meta'] }}</span>
                                    <span class="meta-divider">&bull;</span>
                                    <span class="meta-time">{{ \Carbon\Carbon::parse($item['date'])->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Status Badge & Edit Action -->
                        <div class="fi-wi-activity-card-right">
                            <span class="fi-wi-status-badge {{ $statusClass }}">
                                <span class="status-dot"></span>
                                <span>{{ $item['status_label'] }}</span>
                            </span>

                            <a href="{{ $item['url'] }}"
                               class="fi-wi-activity-edit-btn"
                               title="Ubah Konten">
                                <svg style="width: 14px; height: 14px; min-width: 14px; min-height: 14px;" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        </div>
    </div>
</x-filament-widgets::widget>
