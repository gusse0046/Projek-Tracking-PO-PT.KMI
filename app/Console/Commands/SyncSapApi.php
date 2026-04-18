<?php

namespace App\Console\Commands;

use App\Models\Buyer;
use App\Models\PurchaseOrder;
use App\Services\SapApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncSapApi extends Command
{
    protected $signature = 'sap:sync-api
                          {--buyer= : Specific buyer code to sync (e.g., B0007)}
                          {--all : Sync all buyers}
                          {--force : Force sync (clear existing data)}
                          {--dry-run : Preview without saving}';
    
    protected $description = 'Synchronize Purchase Order data from SAP API Service';
    
    protected $sapService;
    
    public function __construct(SapApiService $sapService)
    {
        parent::__construct();
        $this->sapService = $sapService;
    }
    
    public function handle()
    {
        $this->info('╔═══════════════════════════════════════════════════╗');
        $this->info('║   SAP API Data Synchronization Started            ║');
        $this->info('╚═══════════════════════════════════════════════════╝');
        $this->newLine();
        
        // Test API connection first
        $this->info('Testing API connection...');
        $status = $this->sapService->getApiStatus();
        
        if (!($status['online'] ?? false)) {
            $this->error('✗ API Service is not reachable!');
            $this->error('  URL: ' . config('sap_api.base_url'));
            $this->error('  Error: ' . ($status['error'] ?? 'Unknown'));
            return 1;
        }
        
        $this->info('✓ API Service is online');
        $this->info('  Server: ' . ($status['data']['server'] ?? 'Unknown'));
        $this->newLine();
        
        // Determine which buyers to sync
        $buyersToSync = $this->getBuyersToSync();
        
        if ($buyersToSync->isEmpty()) {
            $this->warn('No buyers found to sync');
            return 0;
        }
        
        $this->info("Processing " . $buyersToSync->count() . " buyer(s)...");
        $this->newLine();
        
        $successCount = 0;
        $errorCount = 0;
        $totalPOs = 0;
        $totalItems = 0;
        
        $useCache = !$this->option('force');
        $dryRun = $this->option('dry-run');
        
        foreach ($buyersToSync as $buyer) {
            $this->line("──────────────────────────────────────────────────");
            $this->info("Syncing: {$buyer->buyer_name} ({$buyer->buyer_code})");
            
            try {
                $result = $this->syncBuyerData($buyer, $useCache, $dryRun);
                
                if ($result['success']) {
                    $successCount++;
                    $totalPOs += $result['pos_created'];
                    $totalItems += $result['items_created'];
                    
                    if ($dryRun) {
                        $this->info("✓ Preview: {$result['pos_created']} POs, {$result['items_created']} items (not saved)");
                    } else {
                        $this->info("✓ Success: {$result['pos_created']} POs, {$result['items_created']} items");
                    }
                } else {
                    $errorCount++;
                    $this->error("✗ Failed: " . ($result['error'] ?? 'Unknown error'));
                }
                
            } catch (\Exception $e) {
                $errorCount++;
                $this->error("✗ Exception: " . $e->getMessage());
            }
        }
        
        $this->newLine();
        $this->info('╔═══════════════════════════════════════════════════╗');
        $this->info('║   Synchronization Summary                         ║');
        $this->info('╚═══════════════════════════════════════════════════╝');
        
        $this->table(
            ['Metric', 'Count'],
            [
                ['Buyers Processed', $buyersToSync->count()],
                ['Successful', $successCount],
                ['Failed', $errorCount],
                ['Total POs ' . ($dryRun ? '(preview)' : 'Created'), $totalPOs],
                ['Total Items ' . ($dryRun ? '(preview)' : 'Created'), $totalItems],
            ]
        );
        
        return 0;
    }
    
    protected function getBuyersToSync()
    {
        if ($this->option('buyer')) {
            $buyerCode = $this->option('buyer');
            return Buyer::where('buyer_code', $buyerCode)
                       ->where('role', 'buyer')
                       ->get();
        }
        
        if ($this->option('all')) {
            return Buyer::where('role', 'buyer')->get();
        }
        
        // Interactive selection
        $buyers = Buyer::where('role', 'buyer')->get();
        
        if ($buyers->isEmpty()) {
            return collect();
        }
        
        $choices = [];
        foreach ($buyers as $buyer) {
            $choices[] = "{$buyer->buyer_code} - {$buyer->buyer_name}";
        }
        $choices[] = 'All buyers';
        $choices[] = 'Cancel';
        
        $selection = $this->choice(
            'Which buyer would you like to sync?',
            $choices,
            count($choices) - 1
        );
        
        if ($selection === 'Cancel') {
            return collect();
        }
        
        if ($selection === 'All buyers') {
            return $buyers;
        }
        
        $buyerCode = explode(' - ', $selection)[0];
        return Buyer::where('buyer_code', $buyerCode)->get();
    }
    
    protected function syncBuyerData(Buyer $buyer, bool $useCache, bool $dryRun): array
    {
        // Fetch data from API
        $apiResponse = $this->sapService->fetchBuyerData($buyer->buyer_code, $useCache);
        
        if (!($apiResponse['success'] ?? false)) {
            return [
                'success' => false,
                'error' => $apiResponse['error'] ?? 'Failed to fetch data from API'
            ];
        }
        
        $data = $apiResponse['data'] ?? [];
        $purchaseOrders = $data['purchase_orders'] ?? [];
        
        if (empty($purchaseOrders)) {
            return [
                'success' => true,
                'pos_created' => 0,
                'items_created' => 0,
                'message' => 'No data available'
            ];
        }
        
        if ($dryRun) {
            // Just count without saving
            $posCount = count($purchaseOrders);
            $itemsCount = array_sum(array_map(fn($po) => count($po['items']), $purchaseOrders));
            
            return [
                'success' => true,
                'pos_created' => $posCount,
                'items_created' => $itemsCount
            ];
        }
        
        // Save to database
        DB::beginTransaction();
        
        try {
            // Delete existing POs for this buyer
            PurchaseOrder::where('buyer_code', $buyer->buyer_code)->delete();
            
            $posCreated = 0;
            $itemsCreated = 0;
            
            foreach ($purchaseOrders as $poData) {
                // Create parent PO dengan data lengkap dari SAP
                $parentPO = PurchaseOrder::create([
                    'parent_id' => null,
                    'buyer_code' => $buyer->buyer_code,
                    'customer_po' => $poData['customer_po'] ?? null,
                    'so_number' => $poData['so_number'] ?? null,
                    'po_number' => $poData['po_number'],  // BSTNK (Customer PO)
                    'item_code' => $poData['items'][0]['item_code'] ?? 'MULTI',
                    'description' => $poData['items'][0]['description'] ?? 'Sales Order from SAP',
                    'qty' => $poData['total_qty'],
                    'qty_in_production' => $poData['total_qty_production'],
                    'qty_in_warehouse' => $poData['total_qty_warehouse'],
                    'qty_shipped' => $poData['total_qty_shipped'],
                    'price' => $poData['price'] ?? 0.00,
                    'status' => $poData['status'],
                    'customer_code' => $poData['customer_code'] ?? null,
                    'customer_name' => $poData['customer_name'] ?? null,
                    'order_date' => $poData['order_date'] ?? null,
                    'delivery_date' => $poData['delivery_date'] ?? null,
                ]);
                
                $posCreated++;
                
                // Create item details if multiple items
                if (count($poData['items']) > 1) {
                    $itemIndex = 1; // Add counter to ensure unique po_number
                    
                    foreach ($poData['items'] as $item) {
                        // FIXED: Use item_code + index to ensure uniqueness
                        $itemPoNumber = $poData['po_number'] . '-ITEM-' . str_pad($itemIndex, 3, '0', STR_PAD_LEFT);
                        
                        PurchaseOrder::create([
                            'parent_id' => $parentPO->id,
                            'buyer_code' => $buyer->buyer_code,
                            'customer_po' => $item['customer_po'] ?? $poData['customer_po'] ?? null,
                            'so_number' => $item['so_number'] ?? $poData['so_number'] ?? null,
                            'po_number' => $itemPoNumber,  // FIXED: Now truly unique
                            'item_code' => $item['item_code'],
                            'description' => $item['description'],
                            'qty' => $item['qty'],
                            'qty_in_production' => $item['qty_in_production'],
                            'qty_in_warehouse' => $item['qty_in_warehouse'],
                            'qty_shipped' => $item['qty_shipped'],
                            'price' => $item['price'] ?? 0.00,
                            'status' => $this->calculateItemStatus($item),
                            'customer_code' => $item['customer_code'] ?? $poData['customer_code'] ?? null,
                            'customer_name' => $item['customer_name'] ?? $poData['customer_name'] ?? null,
                            'order_date' => $item['order_date'] ?? $poData['order_date'] ?? null,
                            'delivery_date' => $item['delivery_date'] ?? $poData['delivery_date'] ?? null,
                        ]);
                        
                        $itemsCreated++;
                        $itemIndex++;
                    }
                }
            }
            
            DB::commit();
            
            return [
                'success' => true,
                'pos_created' => $posCreated,
                'items_created' => $itemsCreated
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    protected function calculateItemStatus(array $item): string
    {
        if ($item['qty_shipped'] > 0) {
            return PurchaseOrder::STATUS_SHIPPED;
        } elseif ($item['qty_in_warehouse'] > 0) {
            return PurchaseOrder::STATUS_IN_WAREHOUSE;
        } else {
            return PurchaseOrder::STATUS_IN_PRODUCTION;
        }
    }
}