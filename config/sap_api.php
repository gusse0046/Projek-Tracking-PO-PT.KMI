<?php

return [
    
    /*
    |--------------------------------------------------------------------------
    | SAP API Service Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for connecting to SAP API service running on Windows Server
    | 
    | UPDATED: Enhanced timeout configuration for handling large datasets
    |
    */
    
    'base_url' => env('SAP_API_URL', 'http://192.168.254.248:3399'),
    
    'api_key' => env('SAP_API_KEY', 'kayu-mebel-sap-api-key-2026'),
    
    /*
    |--------------------------------------------------------------------------
    | Timeout Configuration (seconds)
    |--------------------------------------------------------------------------
    | 
    | Increased from 60s to 180s (3 minutes) to handle:
    | - Large datasets (e.g., ETHAN ALLEN with many POs)
    | - Slow SAP queries
    | - Network latency
    |
    | You can adjust this value based on your needs:
    | - 60s:  Small buyers (< 50 POs)
    | - 120s: Medium buyers (50-200 POs)
    | - 180s: Large buyers (200+ POs)
    | - 300s: Very large buyers (500+ POs)
    |
    */
    
    'timeout' => env('SAP_API_TIMEOUT', 180), // Default 3 minutes (was 60s)
    
    /*
    |--------------------------------------------------------------------------
    | Connection Timeout (seconds)
    |--------------------------------------------------------------------------
    |
    | Maximum time to wait for initial connection to SAP API service
    |
    */
    
    'connect_timeout' => env('SAP_API_CONNECT_TIMEOUT', 30), // 30 seconds
    
    /*
    |--------------------------------------------------------------------------
    | Retry Configuration
    |--------------------------------------------------------------------------
    |
    | Automatic retry for failed requests
    |
    */
    
    'retry' => [
        'enabled' => env('SAP_RETRY_ENABLED', false),
        'times' => env('SAP_RETRY_TIMES', 2),
        'delay' => env('SAP_RETRY_DELAY', 1000), // milliseconds
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Cache Settings
    |--------------------------------------------------------------------------
    */
    
    'cache' => [
        'enabled' => env('SAP_CACHE_ENABLED', true),
        'ttl' => env('SAP_CACHE_TTL', 1800), // 30 minutes in seconds
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Windows Server Details (for reference)
    |--------------------------------------------------------------------------
    */
    
    'server' => [
        'host' => '192.168.254.248',
        'port' => 3399,
        'description' => 'Windows Server - SAP API Service',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Large Dataset Configuration
    |--------------------------------------------------------------------------
    |
    | Buyers that typically have large datasets and may need special handling
    |
    */
    
    'large_buyers' => [
        'B0001', // ETHAN ALLEN - typically has many POs
        // Add other large buyers here if needed
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Timeout per Buyer (optional override)
    |--------------------------------------------------------------------------
    |
    | You can set custom timeout for specific buyers
    | This will override the default timeout
    |
    */
    
    'buyer_timeout' => [
        // 'B0001' => 300, // 5 minutes for ETHAN ALLEN
        // 'B0004' => 240, // 4 minutes for VANGUARD
    ],
    
];