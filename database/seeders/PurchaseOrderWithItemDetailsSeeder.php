<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\PurchaseOrder;

class PurchaseOrderWithItemDetailsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample item types for furniture
        $itemTypes = [
            'Chair' => ['Executive Chair', 'Office Chair', 'Dining Chair', 'Lounge Chair'],
            'Table' => ['Dining Table', 'Coffee Table', 'Conference Table', 'Desk'],
            'Cabinet' => ['Filing Cabinet', 'Storage Cabinet', 'Display Cabinet', 'TV Cabinet'],
            'Sofa' => ['3-Seater Sofa', '2-Seater Sofa', 'L-Shape Sofa', 'Recliner Sofa'],
            'Bed' => ['King Bed', 'Queen Bed', 'Single Bed', 'Bunk Bed'],
        ];

        $buyers = DB::table('buyers')->where('role', 'buyer')->get();

        foreach ($buyers as $buyer) {
            // Create 5-8 parent POs per buyer
            $poCount = rand(5, 8);

            for ($i = 1; $i <= $poCount; $i++) {
                $poNumber = 'PO-' . $buyer->buyer_code . '-' . date('Y') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT);
                
                // Create parent PO
                $parentPO = PurchaseOrder::create([
                    'buyer_code' => $buyer->buyer_code,
                    'po_number' => $poNumber,
                    'item_code' => 'PARENT-' . rand(1000, 9999),
                    'description' => 'Main Purchase Order ' . $i,
                    'qty' => 0, // Will be calculated from item details
                    'qty_in_production' => 0,
                    'qty_in_warehouse' => 0,
                    'qty_shipped' => 0,
                    'price' => rand(100, 500),
                    'status' => PurchaseOrder::STATUS_IN_PRODUCTION,
                    'created_at' => now()->subDays(rand(1, 90)),
                ]);

                // Create 2-5 item details per parent PO
                $itemCount = rand(2, 5);
                $totalQty = 0;
                $totalInProduction = 0;
                $totalInWarehouse = 0;
                $totalShipped = 0;

                for ($j = 1; $j <= $itemCount; $j++) {
                    // Random item type
                    $categoryKeys = array_keys($itemTypes);
                    $category = $categoryKeys[array_rand($categoryKeys)];
                    $itemName = $itemTypes[$category][array_rand($itemTypes[$category])];
                    
                    $qty = rand(50, 500);
                    
                    // Create different distribution patterns for item details
                    $pattern = rand(1, 5);
                    
                    switch ($pattern) {
                        case 1: // Mostly in production
                            $qtyInProduction = (int)($qty * 0.7);
                            $qtyInWarehouse = (int)($qty * 0.2);
                            $qtyShipped = $qty - $qtyInProduction - $qtyInWarehouse;
                            $status = PurchaseOrder::STATUS_IN_PRODUCTION;
                            break;
                        
                        case 2: // Mostly in warehouse
                            $qtyInProduction = (int)($qty * 0.1);
                            $qtyInWarehouse = (int)($qty * 0.7);
                            $qtyShipped = $qty - $qtyInProduction - $qtyInWarehouse;
                            $status = PurchaseOrder::STATUS_IN_WAREHOUSE;
                            break;
                        
                        case 3: // Mostly shipped
                            $qtyInProduction = (int)($qty * 0.1);
                            $qtyInWarehouse = (int)($qty * 0.1);
                            $qtyShipped = $qty - $qtyInProduction - $qtyInWarehouse;
                            $status = PurchaseOrder::STATUS_SHIPPED;
                            break;
                        
                        case 4: // All shipped (completed)
                            $qtyInProduction = 0;
                            $qtyInWarehouse = 0;
                            $qtyShipped = $qty;
                            $status = PurchaseOrder::STATUS_SHIPPED;
                            break;
                        
                        case 5: // Mixed evenly
                            $third = (int)($qty / 3);
                            $qtyInProduction = $third;
                            $qtyInWarehouse = $third;
                            $qtyShipped = $qty - ($third * 2);
                            $status = PurchaseOrder::STATUS_IN_PRODUCTION;
                            break;
                    }

                    PurchaseOrder::create([
                        'parent_id' => $parentPO->id,
                        'buyer_code' => $buyer->buyer_code,
                        'po_number' => $poNumber . '-ITEM-' . str_pad($j, 2, '0', STR_PAD_LEFT),
                        'item_code' => 'ITEM-' . $category . '-' . rand(1000, 9999),
                        'description' => $itemName . ' - ' . ['Oak Finish', 'Walnut', 'Cherry Wood', 'Modern Style', 'Classic Design'][rand(0, 4)],
                        'qty' => $qty,
                        'qty_in_production' => $qtyInProduction,
                        'qty_in_warehouse' => $qtyInWarehouse,
                        'qty_shipped' => $qtyShipped,
                        'price' => rand(50, 800),
                        'status' => $status,
                        'created_at' => $parentPO->created_at,
                    ]);

                    $totalQty += $qty;
                    $totalInProduction += $qtyInProduction;
                    $totalInWarehouse += $qtyInWarehouse;
                    $totalShipped += $qtyShipped;
                }

                // Update parent PO with totals
                $parentPO->update([
                    'qty' => $totalQty,
                    'qty_in_production' => $totalInProduction,
                    'qty_in_warehouse' => $totalInWarehouse,
                    'qty_shipped' => $totalShipped,
                    // Update status based on overall progress
                    'status' => $totalShipped >= $totalQty 
                        ? PurchaseOrder::STATUS_SHIPPED 
                        : ($totalInWarehouse > $totalInProduction 
                            ? PurchaseOrder::STATUS_IN_WAREHOUSE 
                            : PurchaseOrder::STATUS_IN_PRODUCTION)
                ]);
            }
        }

        $this->command->info('✓ Purchase orders with multiple item details seeded successfully!');
        $this->command->info('  - Total Parent POs: ' . PurchaseOrder::whereNull('parent_id')->count());
        $this->command->info('  - Total Item Details: ' . PurchaseOrder::whereNotNull('parent_id')->count());
        $this->command->info('  - Buyers: ' . $buyers->count());
    }
}