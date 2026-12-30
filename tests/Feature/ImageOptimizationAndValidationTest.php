<?php

use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\CaseStudies\Pages\EditCaseStudy;
use App\Models\Article;
use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\Industry;
use App\Models\User;
use App\Services\ImageOptimizationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createTempImageFile(string $format, int $width, int $height): string
{
    $image = imagecreatetruecolor($width, $height);
    $bg = imagecolorallocate($image, 37, 99, 235);
    imagefilledrectangle($image, 0, 0, $width, $height, $bg);

    // Add deterministic visual detail so compression ratios are realistic
    for ($i = 0; $i < 40; $i++) {
        $accent = imagecolorallocate($image, ($i * 7) % 255, ($i * 13) % 255, 240);
        imagefilledellipse($image, ($i * 31) % $width, ($i * 19) % $height, 60, 60, $accent);
    }

    $path = tempnam(sys_get_temp_dir(), 'gizera_test_').'.'.$format;

    match ($format) {
        'jpg' => imagejpeg($image, $path, 95),
        'png' => imagepng($image, $path, 6),
        'webp' => imagewebp($image, $path, 95),
    };

    imagedestroy($image);

    return $path;
}

test('image optimization service converts jpg, png, and webp to webp with real size metrics', function (string $format) {
    Storage::fake('public');
    $service = app(ImageOptimizationService::class);
    $tempFile = createTempImageFile($format, 1200, 675);

    try {
        $result = $service->optimizeAndStore($tempFile, 'articles/thumbnails', 'public');

        expect($result['path'])->toEndWith('.webp')
            ->and($result['mime_type'])->toBe('image/webp')
            ->and($result['width'])->toBe(1200)
            ->and($result['height'])->toBe(675)
            ->and($result['original_size'])->toBeGreaterThan(0)
            ->and($result['optimized_size'])->toBeGreaterThan(0)
            ->and(Storage::disk('public')->exists($result['path']))->toBeTrue();
    } finally {
        @unlink($tempFile);
    }
})->with(['jpg', 'png', 'webp']);

test('image optimization service downscales large images proportionally without enlarging smaller ones', function () {
    Storage::fake('public');
    $service = app(ImageOptimizationService::class);

    $largeFile = createTempImageFile('jpg', 2400, 1350);
    $smallFile = createTempImageFile('jpg', 960, 540);

    try {
        $largeResult = $service->optimizeAndStore($largeFile, 'articles/thumbnails', 'public');
        $smallResult = $service->optimizeAndStore($smallFile, 'articles/thumbnails', 'public');

        expect($largeResult['width'])->toBe(1600)
            ->and($largeResult['height'])->toBe(900)
            ->and($smallResult['width'])->toBe(960)
            ->and($smallResult['height'])->toBe(540);
    } finally {
        @unlink($largeFile);
        @unlink($smallFile);
    }
});

test('image validation rejects spoofed mime types, oversized files, out-of-range dimensions, and bad aspect ratios', function () {
    $service = app(ImageOptimizationService::class);

    // 1. Spoofed non-image file with .jpg extension
    $spoofed = tempnam(sys_get_temp_dir(), 'spoof_').'.jpg';
    file_put_contents($spoofed, '<svg xmlns="http://www.w3.org/2000/svg"></svg>');
    try {
        expect(fn () => $service->validateThumbnail($spoofed))->toThrow(ValidationException::class);
    } finally {
        @unlink($spoofed);
    }

    // 2. Exceeds 5 MB limit
    $validTemp = createTempImageFile('jpg', 1200, 675);
    try {
        expect(fn () => $service->validateThumbnail($validTemp, 6 * 1024 * 1024))->toThrow(ValidationException::class);
    } finally {
        @unlink($validTemp);
    }

    // 3. Below minimum resolution (640x360 < 800x450)
    $tooSmall = createTempImageFile('jpg', 640, 360);
    try {
        expect(fn () => $service->validateThumbnail($tooSmall))->toThrow(ValidationException::class);
    } finally {
        @unlink($tooSmall);
    }

    // 4. Exceeds maximum dimensions (4000x2250 > 3840x2160)
    $tooLarge = createTempImageFile('jpg', 4000, 2250);
    try {
        expect(fn () => $service->validateThumbnail($tooLarge))->toThrow(ValidationException::class);
    } finally {
        @unlink($tooLarge);
    }

    // 5. Portrait aspect ratio (800x1200)
    $portrait = createTempImageFile('jpg', 800, 1200);
    try {
        expect(fn () => $service->validateThumbnail($portrait))->toThrow(ValidationException::class);
    } finally {
        @unlink($portrait);
    }
});

test('article edit safely replaces existing thumbnail with optimized webp', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $category = Category::factory()->create();

    $oldFile = UploadedFile::fake()->image('old-cover.jpg', 1200, 675);
    $oldPath = $oldFile->store('articles/thumbnails', 'public');

    $article = Article::factory()->create([
        'category_id' => $category->id,
        'thumbnail' => $oldPath,
    ]);

    $this->actingAs($user);

    $newFile = UploadedFile::fake()->image('new-cover.png', 1200, 675);

    Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
        ->set('data.thumbnail', [])
        ->fillForm([
            'thumbnail' => $newFile,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $article->refresh();

    expect($article->thumbnail)->not->toBe($oldPath)
        ->and($article->thumbnail)->toEndWith('.webp')
        ->and(Storage::disk('public')->exists($article->thumbnail))->toBeTrue()
        ->and(Storage::disk('public')->exists($oldPath))->toBeFalse()
        ->and($article->thumbnail_url)->toContain($article->thumbnail);
});

test('case study edit safely replaces existing thumbnail with optimized webp', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $industry = Industry::create([
        'name' => 'Enterprise SaaS',
        'slug' => 'enterprise-saas',
    ]);

    $oldFile = UploadedFile::fake()->image('old-cs.jpg', 1200, 675);
    $oldPath = $oldFile->store('case-studies', 'public');

    $caseStudy = CaseStudy::create([
        'industry_id' => $industry->id,
        'title' => 'Cloud Migration Project',
        'slug' => 'cloud-migration-project',
        'client_name' => 'PT Maju Jaya',
        'location' => 'Jakarta',
        'service_name' => 'Cloud Architecture',
        'result_metric' => '40% cost reduction',
        'challenge' => '<p>Legacy infrastructure</p>',
        'approach' => '<p>Containerized microservices</p>',
        'outcome' => '<p>Zero downtime migration</p>',
        'metrics' => [
            ['value' => '99.9%', 'label' => 'Uptime'],
            ['value' => '40%', 'label' => 'Cost Savings'],
            ['value' => '2x', 'label' => 'Deployment Speed'],
        ],
        'thumbnail' => $oldPath,
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    $this->actingAs($user);

    $newFile = UploadedFile::fake()->image('new-cs.png', 1200, 675);

    Livewire::test(EditCaseStudy::class, ['record' => $caseStudy->getRouteKey()])
        ->set('data.thumbnail', [])
        ->fillForm([
            'thumbnail' => $newFile,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $caseStudy->refresh();

    expect($caseStudy->thumbnail)->not->toBe($oldPath)
        ->and($caseStudy->thumbnail)->toEndWith('.webp')
        ->and(Storage::disk('public')->exists($caseStudy->thumbnail))->toBeTrue()
        ->and(Storage::disk('public')->exists($oldPath))->toBeFalse()
        ->and($caseStudy->thumbnail_url)->toContain($caseStudy->thumbnail);
});

test('image optimization service center-crops non-16:9 landscape images to 16:9 without distortion', function (int $srcW, int $srcH, int $expectedW, int $expectedH) {
    Storage::fake('public');
    $service = app(ImageOptimizationService::class);
    $tempFile = createTempImageFile('png', $srcW, $srcH);

    try {
        $result = $service->optimizeAndStore($tempFile, 'articles/thumbnails', 'public');

        expect($result['path'])->toEndWith('.webp')
            ->and($result['mime_type'])->toBe('image/webp')
            ->and($result['width'])->toBe($expectedW)
            ->and($result['height'])->toBe($expectedH)
            ->and(Storage::disk('public')->exists($result['path']))->toBeTrue();
    } finally {
        @unlink($tempFile);
    }
})->with([
    '4:3 cropped to 16:9' => [1200, 900, 1200, 675],
    'minimum 800x450 exact' => [800, 450, 800, 450],
    'maximum 3840x2160 downscaled' => [3840, 2160, 1600, 900],
    'wide 2:1 cropped and downscaled' => [1800, 900, 1600, 900],
]);

test('article edit without replacing thumbnail preserves existing image on disk', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $category = Category::factory()->create();

    $oldFile = UploadedFile::fake()->image('keep-cover.jpg', 1200, 675);
    $oldPath = $oldFile->store('articles/thumbnails', 'public');

    $article = Article::factory()->create([
        'category_id' => $category->id,
        'title' => 'Judul Sebelum Edit',
        'thumbnail' => $oldPath,
        'status' => 'scheduled',
        'published_at' => now()->addDays(2),
    ]);

    $this->actingAs($user);

    Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
        ->fillForm([
            'title' => 'Judul Baru Tanpa Ganti Thumbnail',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $article->refresh();

    expect($article->title)->toBe('Judul Baru Tanpa Ganti Thumbnail')
        ->and($article->thumbnail)->toBe($oldPath)
        ->and($article->status)->toBe('scheduled')
        ->and(Storage::disk('public')->exists($oldPath))->toBeTrue();
});

test('case study edit without replacing thumbnail preserves existing image and relations', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $industry = Industry::create([
        'name' => 'FinTech',
        'slug' => 'fintech',
    ]);

    $oldFile = UploadedFile::fake()->image('keep-cs.jpg', 1200, 675);
    $oldPath = $oldFile->store('case-studies', 'public');

    $caseStudy = CaseStudy::create([
        'industry_id' => $industry->id,
        'title' => 'Portofolio Awal',
        'slug' => 'portofolio-awal',
        'client_name' => 'PT Fintech Maju',
        'location' => 'Jakarta',
        'service_name' => 'Core Banking',
        'result_metric' => '50% faster',
        'challenge' => '<p>Legacy system</p>',
        'approach' => '<p>API modernization</p>',
        'outcome' => '<p>Faster onboarding</p>',
        'metrics' => [
            ['value' => '50%', 'label' => 'Speed'],
            ['value' => '99.9%', 'label' => 'Uptime'],
            ['value' => '2x', 'label' => 'Scale'],
        ],
        'thumbnail' => $oldPath,
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    $this->actingAs($user);

    Livewire::test(EditCaseStudy::class, ['record' => $caseStudy->getRouteKey()])
        ->fillForm([
            'title' => 'Portofolio Diperbarui',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $caseStudy->refresh();

    expect($caseStudy->title)->toBe('Portofolio Diperbarui')
        ->and($caseStudy->industry_id)->toBe($industry->id)
        ->and($caseStudy->thumbnail)->toBe($oldPath)
        ->and(Storage::disk('public')->exists($oldPath))->toBeTrue();
});

test('admin custom styling does not trap dropdown or date picker stacking contexts', function () {
    $styling = file_get_contents(resource_path('views/filament/custom-styling.blade.php'));

    expect($styling)->toBeString()
        ->and($styling)->toContain('overflow: visible !important;')
        ->and($styling)->toContain('.fi-section:focus-within')
        ->and($styling)->toContain('.fi-fo-date-time-picker-panel')
        ->and($styling)->not->toContain(".fi-section {\n        background: rgba(255, 255, 255, 0.68) !important;\n        backdrop-filter:")
        ->and($styling)->not->toContain(".fi-dropdown-panel,\n    .fi-modal-window,\n    .fi-no-notification {\n        animation: gizeraOverlayEnter");
});
