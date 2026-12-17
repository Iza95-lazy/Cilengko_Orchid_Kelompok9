<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            PartnerUserSeeder::class,
            OrchidProductSeeder::class,
            CatalogSeeder::class,  
            TestimoniSeeder::class,
        ]);
    }
}