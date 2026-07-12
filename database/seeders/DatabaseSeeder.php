<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            UserSeeder::class,
            RequestOfferSeeder::class,
            DealSeeder::class,
            IntegrationSettingSeeder::class,
        ]);
    }
}
