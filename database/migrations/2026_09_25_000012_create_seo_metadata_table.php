<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SEO for models (services, projects, pages) via morph, or for fixed routes via route_key
        Schema::create('seo_metadata', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('seoable');
            $table->string('route_key', 50)->nullable()->unique(); // home, about, services, portfolio, contact
            $table->string('title_ar')->nullable();
            $table->string('title_en')->nullable();
            $table->string('description_ar', 500)->nullable();
            $table->string('description_en', 500)->nullable();
            $table->string('og_title_ar')->nullable();
            $table->string('og_title_en')->nullable();
            $table->string('og_description_ar', 500)->nullable();
            $table->string('og_description_en', 500)->nullable();
            $table->foreignId('og_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('canonical_url')->nullable();
            $table->boolean('noindex')->default(false);
            $table->json('schema')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_metadata');
    }
};
