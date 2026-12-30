<x-filament-widgets::widget class="fi-wi-quick-actions-widget">
    <div class="fi-wi-quick-actions">
        <!-- Widget Header -->
        <div class="fi-wi-qa-header">
            <h2 class="fi-wi-qa-heading">
                Akses Cepat
            </h2>
            <p class="fi-wi-qa-subheading">
                Pintasan cepat untuk pembuatan dan pengelolaan konten.
            </p>
        </div>

        <!-- Actions List -->
        <div class="fi-wi-qa-list">
            <!-- Action 1: Tambah Artikel -->
            <a href="{{ route('filament.admin.resources.articles.create') }}"
               class="fi-wi-qa-card qa-variant-primary">
                <div class="fi-wi-qa-card-left">
                    <div class="fi-wi-qa-icon-badge">
                        <svg style="width: 17px; height: 17px; min-width: 17px; min-height: 17px;" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <div class="fi-wi-qa-card-texts">
                        <h3 class="fi-wi-qa-card-title">
                            Tambah Artikel
                        </h3>
                        <p class="fi-wi-qa-card-desc">
                            Publikasikan artikel wawasan baru
                        </p>
                    </div>
                </div>
                <div class="fi-wi-qa-arrow-btn">
                    <svg style="width: 14px; height: 14px; min-width: 14px; min-height: 14px;" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

            <!-- Action 2: Tambah Portofolio -->
            <a href="{{ route('filament.admin.resources.case-studies.create') }}"
               class="fi-wi-qa-card qa-variant-accent">
                <div class="fi-wi-qa-card-left">
                    <div class="fi-wi-qa-icon-badge">
                        <svg style="width: 17px; height: 17px; min-width: 17px; min-height: 17px;" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <div class="fi-wi-qa-card-texts">
                        <h3 class="fi-wi-qa-card-title">
                            Tambah Portofolio
                        </h3>
                        <p class="fi-wi-qa-card-desc">
                            Buat portofolio proyek teknologi
                        </p>
                    </div>
                </div>
                <div class="fi-wi-qa-arrow-btn">
                    <svg style="width: 14px; height: 14px; min-width: 14px; min-height: 14px;" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

            <!-- Action 3: Daftar Artikel -->
            <a href="{{ route('filament.admin.resources.articles.index') }}"
               class="fi-wi-qa-card qa-variant-neutral">
                <div class="fi-wi-qa-card-left">
                    <div class="fi-wi-qa-icon-badge">
                        <svg style="width: 17px; height: 17px; min-width: 17px; min-height: 17px;" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    <div class="fi-wi-qa-card-texts">
                        <h3 class="fi-wi-qa-card-title">
                            Daftar Artikel
                        </h3>
                        <p class="fi-wi-qa-card-desc">
                            Kelola seluruh artikel wawasan
                        </p>
                    </div>
                </div>
                <div class="fi-wi-qa-arrow-btn">
                    <svg style="width: 14px; height: 14px; min-width: 14px; min-height: 14px;" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

            <!-- Action 4: Daftar Portofolio -->
            <a href="{{ route('filament.admin.resources.case-studies.index') }}"
               class="fi-wi-qa-card qa-variant-neutral">
                <div class="fi-wi-qa-card-left">
                    <div class="fi-wi-qa-icon-badge">
                        <svg style="width: 17px; height: 17px; min-width: 17px; min-height: 17px;" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="fi-wi-qa-card-texts">
                        <h3 class="fi-wi-qa-card-title">
                            Daftar Portofolio
                        </h3>
                        <p class="fi-wi-qa-card-desc">
                            Kelola seluruh portofolio
                        </p>
                    </div>
                </div>
                <div class="fi-wi-qa-arrow-btn">
                    <svg style="width: 14px; height: 14px; min-width: 14px; min-height: 14px;" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

            <!-- Action 5: Pesan Kontak -->
            <a href="{{ route('filament.admin.resources.contact-messages.index') }}"
               class="fi-wi-qa-card qa-variant-neutral">
                <div class="fi-wi-qa-card-left">
                    <div class="fi-wi-qa-icon-badge">
                        <svg style="width: 17px; height: 17px; min-width: 17px; min-height: 17px;" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="fi-wi-qa-card-texts">
                        <h3 class="fi-wi-qa-card-title">
                            Pesan Kontak
                        </h3>
                        <p class="fi-wi-qa-card-desc">
                            Tinjau pesan masuk & leads
                        </p>
                    </div>
                </div>
                <div class="fi-wi-qa-arrow-btn">
                    <svg style="width: 14px; height: 14px; min-width: 14px; min-height: 14px;" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
        </div>
    </div>
</x-filament-widgets::widget>
