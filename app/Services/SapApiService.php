<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Exception;

class SapApiService
{
    protected $baseUrl;
    protected $apiKey;
    protected $timeout;
    
    public function __construct()
    {
        $this->baseUrl = config('sap_api.base_url');
        $this->apiKey = config('sap_api.api_key');
        $this->timeout = config('sap_api.timeout', 60);
    }
    
    /**
     * Make HTTP request to SAP API
     */
    private function makeRequest(string $endpoint, array $params = [])
    {
        try {
            $url = $this->baseUrl . $endpoint;
            
            Log::info("SAP API Request", [
                'url' => $url,
                'params' => $params
            ]);
            
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'X-API-Key' => $this->apiKey,
                    'Accept' => 'application/json',
                ])
                ->get($url, $params);
            
            if ($response->successful()) {
                $data = $response->json();
                
                Log::info("SAP API Response", [
                    'success' => $data['success'] ?? false,
                    'endpoint' => $endpoint
                ]);
                
                return $data;
            }
            
            Log::error("SAP API Error", [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
            
            return [
                'success' => false,
                'error' => 'HTTP ' . $response->status() . ': ' . $response->body()
            ];
            
        } catch (Exception $e) {
            Log::error("SAP API Exception", [
                'message' => $e->getMessage(),
                'endpoint' => $endpoint
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Health check
     */
    public function health()
    {
        return $this->makeRequest('/health');
    }
    
    /**
     * Test SAP connection
     */
    public function testConnection()
    {
        return $this->makeRequest('/api/test-connection');
    }
    
    /**
     * Get list of buyers
     */
    public function getBuyers()
    {
        // Cache for 1 hour
        return Cache::remember('sap_buyers_list', 3600, function () {
            return $this->makeRequest('/api/buyers');
        });
    }
    
    /**
     * Fetch data for specific buyer
     * 
     * @param string $buyerCode Laravel buyer code (e.g., B0007)
     * @param bool $useCache Whether to use cache
     * @return array
     */
    public function fetchBuyerData(string $buyerCode, bool $useCache = true)
    {
        $cacheKey = "sap_data_{$buyerCode}";
        
        if ($useCache && Cache::has($cacheKey)) {
            Log::info("Using cached data for {$buyerCode}");
            return Cache::get($cacheKey);
        }
        
        $result = $this->makeRequest("/api/fetch/{$buyerCode}");
        
        if ($result['success'] ?? false) {
            // Cache for 30 minutes
            Cache::put($cacheKey, $result, 1800);
        }
        
        return $result;
    }
    
    /**
     * Fetch data for all buyers
     * 
     * @param bool $useCache Whether to use cache
     * @return array
     */
    public function fetchAllBuyers(bool $useCache = true)
    {
        $cacheKey = 'sap_data_all_buyers';
        
        if ($useCache && Cache::has($cacheKey)) {
            Log::info("Using cached data for all buyers");
            return Cache::get($cacheKey);
        }
        
        $result = $this->makeRequest('/api/fetch-all');
        
        if ($result['success'] ?? false) {
            // Cache for 30 minutes
            Cache::put($cacheKey, $result, 1800);
        }
        
        return $result;
    }
    
    /**
     * Clear cache for specific buyer
     */
    public function clearCache(string $buyerCode = null)
    {
        if ($buyerCode) {
            Cache::forget("sap_data_{$buyerCode}");
            Log::info("Cleared cache for {$buyerCode}");
        } else {
            Cache::forget('sap_data_all_buyers');
            
            // Clear all buyer caches
            $buyers = ['B0001', 'B0002', 'B0003', 'B0004', 'B0005', 'B0006', 'B0007', 'B0008'];
            foreach ($buyers as $buyer) {
                Cache::forget("sap_data_{$buyer}");
            }
            
            Log::info("Cleared all SAP caches");
        }
    }
    
    /**
     * Get API status
     */
    public function getApiStatus()
    {
        try {
            $response = Http::timeout(5)->get($this->baseUrl . '/');
            
            return [
                'online' => $response->successful(),
                'status_code' => $response->status(),
                'data' => $response->json()
            ];
        } catch (Exception $e) {
            return [
                'online' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}