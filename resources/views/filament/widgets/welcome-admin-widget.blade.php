<x-filament-widgets::widget class="fi-wi-welcome-widget">
    <div class="fi-wi-welcome">
        <!-- Ambient decorative glow -->
        <div class="fi-wi-welcome-glow-1"></div>
        <div class="fi-wi-welcome-glow-2"></div>

        <div class="fi-wi-welcome-inner">
            <div class="fi-wi-welcome-content">
                <!-- Date Pill Badge -->
                <div class="fi-wi-welcome-date">
                    <svg style="width: 14px; height: 14px; min-width: 14px; min-height: 14px;" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ $this->getFormattedDate() }}</span>
                </div>

                <!-- Greeting Headline & User Name -->
                <h1 class="fi-wi-welcome-title">
                    {{ $this->getGreeting() }}, <span class="fi-wi-welcome-name">{{ $this->getUserName() }}</span> 👋
                </h1>

                <!-- Concise Description -->
                <p class="fi-wi-welcome-desc">
                    Selamat datang di panel kendali CMS Gizera. Pantau metrik publikasi, kelola artikel wawasan, dan portofolio teknologi dalam tampilan modern terpadu.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="fi-wi-welcome-actions">
                <a href="{{ route('filament.admin.resources.articles.create') }}"
                   class="fi-wi-btn-primary">
                    <svg style="width: 16px; height: 16px; min-width: 16px; min-height: 16px;" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tulis Artikel Baru</span>
                </a>

                <a href="{{ route('filament.admin.resources.case-studies.create') }}"
                   class="fi-wi-btn-secondary">
                    <svg style="width: 16px; height: 16px; min-width: 16px; min-height: 16px;" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <span>Tambah Portofolio</span>
                </a>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
