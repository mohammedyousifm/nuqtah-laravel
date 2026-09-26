<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Never write test images into the real public/uploads folder.
        Storage::fake('uploads');
    }

    protected function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    protected function editor(): User
    {
        return User::factory()->create(['role' => 'editor', 'is_active' => true]);
    }
}
