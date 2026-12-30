<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();

            // Relasi industri
            $table->foreignId('industry_id')
                ->constrained('industries')
                ->restrictOnDelete();

            // Informasi utama
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('client_name');
            $table->string('location');
            $table->string('service_name');
            $table->string('result_metric');
            $table->text('excerpt')->nullable();

            // Konten terstruktur
            $table->longText('challenge');
            $table->longText('approach');
            $table->longText('outcome');
            $table->json('metrics');
            $table->json('quote')->nullable();

            // Thumbnail dan SEO
            $table->string('thumbnail')->nullable();
            $table->string('thumbnail_alt')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->string('og_image')->nullable();

            // Publikasi
            $table->string('status')->default('draft');
            $table->timestamp('published_at')->nullable();

            // Audit pengguna
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Index dan timestamps
            $table->index(['status', 'published_at']);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_studies');
    }
};
