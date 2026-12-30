<?php

namespace Database\Factories;

use App\Models\CaseStudy;
use App\Models\Industry;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CaseStudy>
 */
class CaseStudyFactory extends Factory
{
    protected $model = CaseStudy::class;

    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'industry_id' => Industry::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'client_name' => fake()->company(),
            'location' => fake()->city().', Indonesia',
            'service_name' => fake()->words(3, true),
            'result_metric' => fake()->sentence(),
            'excerpt' => fake()->paragraph(),
            'challenge' => '<p>'.fake()->paragraph().'</p>',
            'approach' => '<p>'.fake()->paragraph().'</p>',
            'outcome' => '<p>'.fake()->paragraph().'</p>',
            'metrics' => [
                ['label' => 'Modul utama', 'value' => '3'],
                ['label' => 'Data terintegrasi', 'value' => '100%'],
            ],
            'quote' => null,
            'thumbnail' => null,
            'thumbnail_alt' => null,
            'seo_title' => null,
            'seo_description' => null,
            'og_image' => null,
            'status' => 'draft',
            'published_at' => null,
            'created_by' => null,
            'updated_by' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn () => [
            'status' => 'scheduled',
            'published_at' => now()->addDays(2),
        ]);
    }
}
