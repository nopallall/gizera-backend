<?php

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Widgets\QuickActionsWidget;
use App\Filament\Widgets\RecentContentActivityWidget;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Filament\Widgets\WelcomeAdminWidget;
use App\Models\Article;
use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Industry;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create([
        'name' => 'Budi Administrator',
        'email' => 'admin@gizera.id',
    ]);

    $this->category = Category::factory()->create([
        'name' => 'Teknologi AI',
        'slug' => 'teknologi-ai',
    ]);

    $this->industry = Industry::create([
        'name' => 'Fintech & Perbankan',
        'slug' => 'fintech-perbankan',
    ]);
});

test('unauthenticated guest is redirected from dashboard to admin login', function () {
    $response = $this->get('/admin');

    $response->assertRedirect('/admin/login');
});

test('authenticated admin can access dashboard with glassmorphism overview', function () {
    $this->actingAs($this->user)
        ->get('/admin')
        ->assertSuccessful()
        ->assertSee('CMS Overview')
        ->assertSee('Budi Administrator')
        ->assertSee('Total Artikel Wawasan')
        ->assertSee('Total Portofolio')
        ->assertSee('Total Published')
        ->assertSee('Aktivitas Konten Terbaru')
        ->assertSee('Akses Cepat')
        ->assertSee('fi-wi-btn-primary')
        ->assertSee('fi-wi-activity-card')
        ->assertSee('fi-wi-qa-card')
        ->assertSee('.fi-wi-welcome-title');
});

test('welcome admin widget renders greeting and quick action buttons', function () {
    $this->actingAs($this->user);

    Livewire::test(WelcomeAdminWidget::class)
        ->assertSuccessful()
        ->assertSee('Budi Administrator')
        ->assertSee('Tulis Artikel Baru')
        ->assertSee('Tambah Portofolio');
});

test('stats overview widget calculates and displays accurate database counts', function () {
    $this->actingAs($this->user);

    // Create articles with distinct statuses
    Article::factory()->create([
        'category_id' => $this->category->id,
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);
    Article::factory()->create([
        'category_id' => $this->category->id,
        'status' => 'draft',
    ]);
    Article::factory()->create([
        'category_id' => $this->category->id,
        'status' => 'scheduled',
        'published_at' => now()->addDays(2),
    ]);
    Article::factory()->create([
        'category_id' => $this->category->id,
        'status' => 'archived',
    ]);

    // Create case studies with distinct statuses
    CaseStudy::create([
        'industry_id' => $this->industry->id,
        'title' => 'Implementasi Core Banking Modern',
        'slug' => 'implementasi-core-banking-modern',
        'client_name' => 'Bank Mandiri',
        'location' => 'Jakarta',
        'service_name' => 'Banking Solution',
        'result_metric' => 'Efisiensi transaksi naik 80%',
        'challenge' => '<p>Tantangan perbankan</p>',
        'approach' => '<p>Solusi arsitektur cloud</p>',
        'outcome' => '<p>Hasil implementasi sukses</p>',
        'metrics' => [
            ['value' => '99.99%', 'label' => 'SLA Uptime'],
            ['value' => '10M+', 'label' => 'Transaksi Harian'],
            ['value' => '50%', 'label' => 'Penghematan Biaya'],
        ],
        'status' => 'published',
        'published_at' => now()->subDays(3),
    ]);

    CaseStudy::create([
        'industry_id' => $this->industry->id,
        'title' => 'Digitalisasi Pembayaran UMKM',
        'slug' => 'digitalisasi-pembayaran-umkm',
        'client_name' => 'Fintech Prima',
        'location' => 'Surabaya',
        'service_name' => 'Payment Gateway',
        'result_metric' => '100k merchant onboarded',
        'challenge' => '<p>Tantangan</p>',
        'approach' => '<p>Solusi</p>',
        'outcome' => '<p>Hasil</p>',
        'metrics' => [
            ['value' => '100k', 'label' => 'Merchants'],
            ['value' => '99.9%', 'label' => 'Uptime'],
            ['value' => '3x', 'label' => 'Growth'],
        ],
        'status' => 'draft',
    ]);

    Livewire::test(StatsOverviewWidget::class)
        ->assertSuccessful()
        ->assertSee('Total Artikel Wawasan')
        ->assertSee('4') // 4 articles total
        ->assertSee('Total Portofolio')
        ->assertSee('2') // 2 case studies total
        ->assertSee('Total Published')
        ->assertSee('2') // 1 article + 1 case study
        ->assertSee('Total Draft')
        ->assertSee('2') // 1 article + 1 case study
        ->assertSee('Total Scheduled')
        ->assertSee('1') // 1 article scheduled
        ->assertSee('Total Archived')
        ->assertSee('1'); // 1 article archived
});

test('recent content activity widget displays both articles and case studies', function () {
    $this->actingAs($this->user);

    Article::factory()->create([
        'category_id' => $this->category->id,
        'title' => 'Masa Depan AI di Indonesia',
        'status' => 'published',
    ]);

    CaseStudy::create([
        'industry_id' => $this->industry->id,
        'title' => 'Transformasi Layanan Finansial',
        'slug' => 'transformasi-layanan-finansial',
        'client_name' => 'Bank ABC',
        'location' => 'Jakarta',
        'service_name' => 'Financial Transformation',
        'result_metric' => 'Pertumbuhan 200%',
        'challenge' => '<p>Tantangan</p>',
        'approach' => '<p>Solusi</p>',
        'outcome' => '<p>Hasil</p>',
        'metrics' => [
            ['value' => '1', 'label' => 'Platform'],
            ['value' => '2x', 'label' => 'Speed'],
            ['value' => '100%', 'label' => 'Secure'],
        ],
        'status' => 'published',
        'published_at' => now(),
    ]);

    Livewire::test(RecentContentActivityWidget::class)
        ->assertSuccessful()
        ->assertSee('Masa Depan AI di Indonesia')
        ->assertSee('Artikel Wawasan')
        ->assertSee('Transformasi Layanan Finansial')
        ->assertSee('Portofolio');
});

test('quick actions widget renders links to create and list resources', function () {
    $this->actingAs($this->user);

    Livewire::test(QuickActionsWidget::class)
        ->assertSuccessful()
        ->assertSee('Tambah Artikel')
        ->assertSee('Tambah Portofolio')
        ->assertSee('Daftar Artikel')
        ->assertSee('Daftar Portofolio')
        ->assertSee('Pesan Kontak');
});

test('stats overview widget displays unread contact messages and active newsletter subscribers', function () {
    $this->actingAs($this->user);

    ContactMessage::factory()->count(2)->create([
        'status' => ContactMessage::STATUS_UNREAD,
    ]);
    ContactMessage::factory()->create([
        'status' => ContactMessage::STATUS_READ,
    ]);

    NewsletterSubscriber::factory()->count(3)->create([
        'is_active' => true,
    ]);
    NewsletterSubscriber::factory()->create([
        'is_active' => false,
    ]);

    Livewire::test(StatsOverviewWidget::class)
        ->assertSuccessful()
        ->assertSee('Pesan Kontak Belum Dibaca')
        ->assertSee('2')
        ->assertSee('3 total pesan masuk')
        ->assertSee('Total Subscriber Aktif')
        ->assertSee('3')
        ->assertSee('4 total subscriber');
});

test('recent content activity widget renders empty state and keeps skeleton hidden by default', function () {
    $this->actingAs($this->user);

    Livewire::test(RecentContentActivityWidget::class)
        ->assertSuccessful()
        ->assertSee('Belum ada aktivitas konten')
        ->assertSeeHtml('wire:loading wire:target="$refresh" style="display: none;"')
        ->assertSeeHtml('wire:loading.remove wire:target="$refresh"')
        ->assertDontSeeHtml('wire:loading.flex class="fi-wi-activity-list"');
});

test('recent content activity widget renders error state when data retrieval fails', function () {
    $this->actingAs($this->user);

    $widget = new class extends RecentContentActivityWidget
    {
        public function getActivities(): array
        {
            $this->hasError = true;

            return [];
        }
    };

    Livewire::test($widget::class)
        ->assertSuccessful()
        ->assertSee('Gagal memuat aktivitas konten')
        ->assertSee('Coba Lagi');
});

test('unread contact messages navigation badge reflects unread count', function () {
    expect(ContactMessageResource::getNavigationBadge())->toBeNull();

    ContactMessage::factory()->count(3)->create([
        'status' => ContactMessage::STATUS_UNREAD,
    ]);
    ContactMessage::factory()->create([
        'status' => ContactMessage::STATUS_READ,
    ]);

    expect(ContactMessageResource::getNavigationBadge())->toBe('3')
        ->and(ContactMessageResource::getNavigationBadgeColor())->toBe('danger');
});
