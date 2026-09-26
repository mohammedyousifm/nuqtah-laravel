<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Editable page blocks (hero, about, section intros, CTA, contact intro)
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50)->unique();
            $table->string('eyebrow_ar')->nullable();
            $table->string('eyebrow_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('title_en')->nullable();
            $table->string('highlight_ar')->nullable(); // part of the title shown in the accent colour
            $table->string('highlight_en')->nullable();
            $table->text('subtitle_ar')->nullable();
            $table->text('subtitle_en')->nullable();
            $table->text('body_ar')->nullable();
            $table->text('body_en')->nullable();
            $table->string('primary_text_ar')->nullable();
            $table->string('primary_text_en')->nullable();
            $table->string('primary_url')->nullable();
            $table->string('secondary_text_ar')->nullable();
            $table->string('secondary_text_en')->nullable();
            $table->string('secondary_url')->nullable();
            $table->foreignId('image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('image2_id')->nullable()->constrained('media')->nullOnDelete();
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        // Repeatable bullet items inside a section (about benefits, hero checks)
        Schema::create('section_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->string('icon', 40)->nullable();
            $table->string('title_ar');
            $table->string('title_en')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['section_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('section_items');
        Schema::dropIfExists('sections');
    }
};
