<?php

namespace Database\Seeders;

use App\Models\Buyer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BuyerSeeder extends Seeder
{
    /**
     * SAP Customer Code to Laravel Buyer Code mapping
     */
    const BUYER_DATA = [
        [
            'buyer_code' => 'ADMIN',
            'buyer_name' => 'System Administrator',
            'username' => 'admin',
            'role' => 'admin',
            'sap_customer_code' => null,
        ],
        [
            'buyer_code' => 'B0001',
            'buyer_name' => 'ETHAN ALLEN OPERATIONS, INC.',
            'username' => 'ethanallen',
            'role' => 'buyer',
            'sap_customer_code' => '1000000001',
        ],
        [
            'buyer_code' => 'B0002',
            'buyer_name' => 'CENTURY FURNITURE',
            'username' => 'centuryfurniture',
            'role' => 'buyer',
            'sap_customer_code' => '1000000002',
        ],
        [
            'buyer_code' => 'B0003',
            'buyer_name' => 'BRUNSWICK BILLIARDS-LIFE FITNESS',
            'username' => 'brunswick',
            'role' => 'buyer',
            'sap_customer_code' => '1000000003',
        ],
        [
            'buyer_code' => 'B0004',
            'buyer_name' => 'VANGUARD FURNITURE',
            'username' => 'vanguard',
            'role' => 'buyer',
            'sap_customer_code' => '1000000005',
        ],
        [
            'buyer_code' => 'B0005',
            'buyer_name' => 'HICKORY CHAIR, LLC',
            'username' => 'hickorychair',
            'role' => 'buyer',
            'sap_customer_code' => '1000000007',
        ],
        [
            'buyer_code' => 'B0006',
            'buyer_name' => 'THE UTTERMOST CO.',
            'username' => 'uttermost',
            'role' => 'buyer',
            'sap_customer_code' => '1000000042',
        ],
        [
            'buyer_code' => 'B0007',
            'buyer_name' => 'CRATE&BARREL',
            'username' => 'cratebarrel',
            'role' => 'buyer',
            'sap_customer_code' => '1000000008',
        ],
        [
            'buyer_code' => 'B0008',
            'buyer_name' => 'ARHAUS',
            'username' => 'arhaus',
            'role' => 'buyer',
            'sap_customer_code' => '1000000009',
        ],
    ];
    
    public function run(): void
    {
        $this->command->info('Creating buyers with SAP mapping...');
        $this->command->newLine();
        
        foreach (self::BUYER_DATA as $buyerData) {
            // Default password
            $password = $buyerData['role'] === 'admin' ? 'admin123' : 'buyer123';
            
            Buyer::updateOrCreate(
                ['buyer_code' => $buyerData['buyer_code']],
                [
                    'buyer_name' => $buyerData['buyer_name'],
                    'username' => $buyerData['username'],
                    'password' => Hash::make($password),
                    'role' => $buyerData['role'],
                ]
            );
            
            $sapCode = $buyerData['sap_customer_code'] ?? 'N/A';
            $this->command->info("  ✓ {$buyerData['buyer_code']} - {$buyerData['buyer_name']} (SAP: {$sapCode})");
        }
        
        $this->command->newLine();
        $this->command->info('✓ Buyers created successfully!');
        $this->command->newLine();
        $this->command->info('Login credentials:');
        $this->command->info('  Admin:  admin / admin123');
        $this->command->info('  Buyers: [username] / buyer123');
        $this->command->newLine();
        
        $this->command->table(
            ['Username', 'Password', 'Role'],
            [
                ['admin', 'admin123', 'Admin'],
                ['ethanallen', 'buyer123', 'Buyer'],
                ['centuryfurniture', 'buyer123', 'Buyer'],
                ['brunswick', 'buyer123', 'Buyer'],
                ['vanguard', 'buyer123', 'Buyer'],
                ['hickorychair', 'buyer123', 'Buyer'],
                ['uttermost', 'buyer123', 'Buyer'],
                ['cratebarrel', 'buyer123', 'Buyer'],
                ['arhaus', 'buyer123', 'Buyer'],
            ]
        );
    }
}