<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeds the live website content (Arabic + English) taken from the original Nuqtah Web site.
     * Safe to run on an empty database only: `php artisan migrate:fresh --seed`.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SettingsSeeder::class,
            ContentSeeder::class,
            BlogSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
