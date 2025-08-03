<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\CatalogActivity;
use Illuminate\Database\Seeder;
use Database\Seeders\CatalogPaymentFormSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        CatalogActivity::factory()->count(10)->create();
        Client::factory()->count(10)->create();
        
        $this->call([
            CatalogCfdiUseSeeder::class,
            CatalogPaymentFormSeeder::class,
            CatalogTaxRegimeSeeder::class
        ]);
    }
}
