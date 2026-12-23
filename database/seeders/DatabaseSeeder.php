<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\PCBuildProductSeeder;
use Database\Seeders\ShopOwnerSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LookupSeeder::class,
            AdminUserSeeder::class,
            ProductSeeder::class,
            PCBuildProductSeeder::class,
            ShopOwnerSeeder::class,
            ProductGallerySeeder::class, // after all product seeders
            BlogSeeder::class,
        ]);
    }
}
