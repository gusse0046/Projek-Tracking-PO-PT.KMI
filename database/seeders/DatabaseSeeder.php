<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Only seed buyers
        // Purchase Order data will come from SAP API sync
        $this->call([
            BuyerSeeder::class,
        ]);
        
        $this->command->info('');
        $this->command->info('✅ Buyers seeded successfully!');
        $this->command->info('📊 To populate Purchase Orders, run: php artisan sap:sync-api --all');
        $this->command->info('');
    }
}