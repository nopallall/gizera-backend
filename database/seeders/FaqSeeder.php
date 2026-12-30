<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Layanan apa saja yang disediakan oleh Gizera?',
                'answer' => 'Gizera menyediakan layanan komprehensif mulai dari Konsultan IT, Transformasi Digital, Spesialis Perangkat Lunak, Infrastruktur & Jaringan IT, hingga Konsultan Organisasi & Tenaga Alih Daya (Outsourcing).',
                'category' => 'Layanan',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'Bagaimana pendekatan Gizera dalam setiap proyek atau konsultasi?',
                'answer' => 'Kami memulai dengan mendalami alur dan tantangan bisnis Anda (Pahami), menyusun rancangan solusi teknologi yang realistis (Rancang), lalu mendampingi eksekusi sistem hingga tuntas bersama tim Anda (Akselerasi).',
                'category' => 'Metodologi',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Berapa lama durasi implementasi sistem atau proyek berlangsung?',
                'answer' => 'Durasi kerja sama disesuaikan dengan skala kebutuhan bisnis Anda, mulai dari konsultasi terfokus beberapa minggu hingga pendampingan transformasi sistem terpadu yang berlangsung beberapa bulan secara bertahap.',
                'category' => 'Kerja Sama',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'Bagaimana cara memulai kerja sama dan konsultasi dengan Gizera?',
                'answer' => 'Anda dapat memulai dengan menjadwalkan sesi konsultasi awal bersama tim ahli kami guna mendiskusikan prioritas kebutuhan teknologi, alur operasional, serta potensi peningkatan bisnis Anda.',
                'category' => 'Kerja Sama',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'Siapa saja profil klien yang biasanya bekerja sama dengan Gizera?',
                'answer' => 'Kami bermitra dengan korporasi, institusi keuangan, layanan kesehatan, manufaktur, ritel, hingga startup berkembang yang ingin memperkuat infrastruktur IT, skalabilitas sistem, dan kapabilitas SDM.',
                'category' => 'Umum',
                'display_order' => 5,
                'is_active' => true,
            ],
            [
                'question' => 'Apakah Gizera dapat berkolaborasi langsung dengan tim internal klien?',
                'answer' => 'Ya, kami berkolaborasi erat dengan jajaran pimpinan dan tim internal klien. Kami memadukan keahlian teknis kami dengan wawasan industri perusahaan Anda agar transfer keahlian berjalan optimal.',
                'category' => 'Kerja Sama',
                'display_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $item) {
            if (! Faq::query()->where('question', $item['question'])->exists()) {
                Faq::query()->create($item);
            }
        }
    }
}
