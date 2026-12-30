<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Note: Gizera Web/index.html provides complete identity (name, role, company, quote)
     * for 2 testimonials (Amelia Rhodes and Daniel Foster). Two additional role/company
     * entries in the frontend translation dictionary lack person names and are left
     * for admin input rather than fabricating identities.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Amelia Rhodes',
                'role' => 'Chief Operating Officer',
                'company' => 'Quinland Group',
                'quote' => 'Gizera membantu kami melihat peta transformasi digital secara utuh, menentukan skala prioritas sistem, dan melangkah maju dengan keyakinan penuh.',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Daniel Foster',
                'role' => 'Head of Transformation',
                'company' => 'PT Moba Inspirasi Nusantara',
                'quote' => 'Solusi teknologi dari Gizera sangat praktis, tepat sasaran, dan solutif. Implementasi sistem menghadirkan arah yang jelas dan efisiensi terukur.',
                'display_order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $item) {
            if (! Testimonial::query()->where('name', $item['name'])->where('company', $item['company'])->exists()) {
                Testimonial::query()->create($item);
            }
        }
    }
}
