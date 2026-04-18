<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PurchaseOrderWithQuantitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create buyers if not exists
        DB::table('buyers')->insertOrIgnore([
            [
                'buyer_code' => 'B0001',
                'buyer_name' => 'ABC Corporation',
                'username' => 'buyer1',
                'password' => Hash::make('password123'),
                'role' => 'buyer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'buyer_code' => 'B0002',
                'buyer_name' => 'XYZ Industries',
                'username' => 'buyer2',
                'password' => Hash::make('password123'),
                'role' => 'buyer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'buyer_code' => 'ADMIN',
                'buyer_name' => 'System Administrator',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create sample POs with quantity details
        $purchaseOrders = [
            // POs with different quantity distributions
            [
                'buyer_code' => 'B0001',
                'po_number' => 'PO-B0001-2026-0001',
                'item_code' => 'ITEM-1001',
                'description' => 'Premium Office Chair - Ergonomic Design',
                'qty' => 500,
                'qty_in_production' => 200,
                'qty_in_warehouse' => 150,
                'qty_shipped' => 150,
                'price' => 125.50,
                'status' => 'IN_PRODUCTION',
                'created_at' => now()->subDays(15),
                'updated_at' => now(),
            ],
            [
                'buyer_code' => 'B0001',
                'po_number' => 'PO-B0001-2026-0002',
                'item_code' => 'ITEM-2045',
                'description' => 'Standing Desk - Height Adjustable',
                'qty' => 300,
                'qty_in_production' => 0,
                'qty_in_warehouse' => 300,
                'qty_shipped' => 0,
                'price' => 450.00,
                'status' => 'IN_WAREHOUSE',
                'created_at' => now()->subDays(10),
                'updated_at' => now(),
            ],
            [
                'buyer_code' => 'B0001',
                'po_number' => 'PO-B0001-2026-0003',
                'item_code' => 'ITEM-3012',
                'description' => 'Conference Table - 8 Seater',
                'qty' => 150,
                'qty_in_production' => 0,
                'qty_in_warehouse' => 0,
                'qty_shipped' => 150,
                'price' => 850.75,
                'status' => 'SHIPPED',
                'created_at' => now()->subDays(5),
                'updated_at' => now(),
            ],
            [
                'buyer_code' => 'B0002',
                'po_number' => 'PO-B0002-2026-0001',
                'item_code' => 'ITEM-4521',
                'description' => 'Executive Desk - Premium Wood Finish',
                'qty' => 1000,
                'qty_in_production' => 600,
                'qty_in_warehouse' => 250,
                'qty_shipped' => 150,
                'price' => 1250.00,
                'status' => 'IN_PRODUCTION',
                'created_at' => now()->subDays(20),
                'updated_at' => now(),
            ],
            [
                'buyer_code' => 'B0002',
                'po_number' => 'PO-B0002-2026-0002',
                'item_code' => 'ITEM-5678',
                'description' => 'Bookshelf - 5 Tier Storage',
                'qty' => 750,
                'qty_in_production' => 250,
                'qty_in_warehouse' => 500,
                'qty_shipped' => 0,
                'price' => 180.25,
                'status' => 'IN_WAREHOUSE',
                'created_at' => now()->subDays(12),
                'updated_at' => now(),
            ],
            [
                'buyer_code' => 'B0002',
                'po_number' => 'PO-B0002-2026-0003',
                'item_code' => 'ITEM-6789',
                'description' => 'Filing Cabinet - 4 Drawer Metal',
                'qty' => 400,
                'qty_in_production' => 100,
                'qty_in_warehouse' => 200,
                'qty_shipped' => 100,
                'price' => 220.00,
                'status' => 'IN_PRODUCTION',
                'created_at' => now()->subDays(8),
                'updated_at' => now(),
            ],
            // Fully allocated POs
            [
                'buyer_code' => 'B0001',
                'po_number' => 'PO-B0001-2026-0004',
                'item_code' => 'ITEM-7890',
                'description' => 'Office Partition Panel - Sound Proof',
                'qty' => 200,
                'qty_in_production' => 0,
                'qty_in_warehouse' => 0,
                'qty_shipped' => 200,
                'price' => 350.50,
                'status' => 'SHIPPED',
                'created_at' => now()->subDays(3),
                'updated_at' => now(),
            ],
            // Large order in production
            [
                'buyer_code' => 'B0002',
                'po_number' => 'PO-B0002-2026-0004',
                'item_code' => 'ITEM-8901',
                'description' => 'Modular Cubicle System - Complete Set',
                'qty' => 2000,
                'qty_in_production' => 1500,
                'qty_in_warehouse' => 500,
                'qty_shipped' => 0,
                'price' => 2500.00,
                'status' => 'IN_PRODUCTION',
                'created_at' => now()->subDays(25),
                'updated_at' => now(),
            ],
        ];

        DB::table('purchase_orders')->insert($purchaseOrders);

        $this->command->info('✓ Purchase orders with quantity details seeded successfully!');
        $this->command->info('  - Total POs: ' . count($purchaseOrders));
        $this->command->info('  - Buyers: 3 (2 regular + 1 admin)');
        $this->command->info('');
        $this->command->info('Login credentials:');
        $this->command->info('  Buyer 1: buyer1 / password123');
        $this->command->info('  Buyer 2: buyer2 / password123');
        $this->command->info('  Admin:   admin / admin123');
    }
}