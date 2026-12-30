<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->unique()->words(3, true);

        return [
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'tagline' => $this->faker->sentence(10),
            'description' => $this->faker->paragraph(),
            'icon' => $this->faker->randomElement(array_keys(Service::ICON_OPTIONS)),
            'image' => null,
            'image_position' => '50% 50%',
            'overview' => [
                $this->faker->paragraph(),
                $this->faker->paragraph(),
            ],
            'scope' => [
                'intro' => $this->faker->sentence(),
                'items' => [
                    $this->faker->sentence(5),
                    $this->faker->sentence(5),
                ],
                'footer' => $this->faker->sentence(),
            ],
            'approach' => [
                $this->faker->paragraph(),
            ],
            'why_important' => [
                $this->faker->paragraph(),
            ],
            'results' => [
                'intro' => $this->faker->sentence(),
                'items' => [
                    $this->faker->sentence(5),
                    $this->faker->sentence(5),
                ],
            ],
            'seo_title' => null,
            'seo_description' => null,
            'display_order' => 0,
            'is_featured' => false,
            'is_active' => true,
        ];
    }
}
