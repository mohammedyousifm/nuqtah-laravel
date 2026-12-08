<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->string('url', 500);
            $table->string('referrer', 500)->nullable();
            $table->string('referrer_host', 255)->nullable();
            $table->char('country', 2)->nullable();
            $table->enum('device', ['desktop', 'mobile', 'tablet'])->default('desktop');
            $table->string('browser', 100)->nullable();
            $table->string('ip_hash', 64);
            $table->boolean('is_bot')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->index('created_at');
            $table->index('url');
            $table->index('referrer_host');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_visits');
    }
};
