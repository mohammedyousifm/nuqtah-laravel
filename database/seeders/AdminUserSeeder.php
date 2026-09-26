<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@nuqtahweb.com');
        // Local installs get a known password; anywhere else a random one is generated and printed once.
        $password = env('ADMIN_PASSWORD') ?: (app()->isLocal() ? 'password' : Str::password(16));

        User::updateOrCreate(['email' => $email], [
            'name' => 'مدير الموقع',
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->command?->info("Admin login: {$email} / {$password}");
    }
}
