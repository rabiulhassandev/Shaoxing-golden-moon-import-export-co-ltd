<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Site Administrator', 'password' => 'password']
        );

        $this->call([
            SiteSettingSeeder::class,
            CatalogSeeder::class,
            ContentSeeder::class,
            InquirySeeder::class,
            NewsSeeder::class,
        ]);
    }
}
