<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Botble\RealEstate\Models\PFApiLog;
use Exception;

class PropertyFinderService
{
    protected $baseUrl;
    protected $apiKey;
    protected $apiSecret;
    protected $accessToken;

    public function __construct()
    {
        $this->baseUrl = config('services.property_finder.base_url', 'https://atlas.propertyfinder.com');
        $this->apiKey = config('services.property_finder.api_key');
        $this->apiSecret = config('services.property_finder.api_secret');
        
        if (empty($this->apiKey) || empty($this->apiSecret)) {
            throw new Exception('Property Finder API credentials are not configured properly.');
        }
    }

    /**
     * Get authenticated access token
     */
    protected function getAccessToken()
    {
        // Try to get token from cache first
        $token = Cache::get('property_finder_access_token');
        
        if ($token) {
            return $token;
        }
        
        // If not in cache, request a new token
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post("{$this->baseUrl}/v1/auth/token", [
            'apiKey' => $this->apiKey,
            'apiSecret' => $this->apiSecret
        ]);
        
        if ($response->failed()) {
            throw new Exception('Failed to authenticate with Property Finder API: ' . $response->body());
        }
        
        $data = $response->json();
        $token = $data['accessToken'];
        
        // Store token in cache with expiration (minus 60 seconds for safety)
        $expiresIn = $data['expiresIn'] - 60;
        Cache::put('property_finder_access_token', $token, $expiresIn);
        
        return $token;
    }

    /**
     * Make an authenticated API request
     */
    protected function request($method, $endpoint, $data = [], $projectId = null)
    {
         
        $token = $this->getAccessToken();
        
        $headers = [
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
        
        $url = $this->baseUrl . $endpoint;
        
        // Prepare request data for logging
        // $requestJson = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $requestJson = json_encode($data);
        $methodUpper = strtoupper($method);

        try {
            $response = Http::withHeaders($headers)->$method($url, $data);
            $responseJson = $response->body();
            if($projectId){
              PFApiLog::create([
                  'project_id' => $projectId ?? null,
                  'status' => $response->successful(),
                  'request' => $requestJson,
                  'response' => $responseJson,
                  'endpoint' => $endpoint,
                  'method' => $methodUpper,
              ]);
            }
            

            if ($response->failed()) {
                throw new Exception("Property Finder API request failed ({$response->status()}): {$responseJson}");
            }
            return $response->json();

        } catch (\Exception $e) {
            if($projectId){
                PFApiLog::create([
                    'project_id' => $projectId ?? null,
                    'status' => false,
                    'request' => $requestJson,
                    'response' => json_encode([
                        'error' => $e->getMessage(),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                    ], JSON_PRETTY_PRINT),
                    'endpoint' => $endpoint,
                    'method' => $methodUpper,
                ]);
            }
        }
        $response = Http::withHeaders($headers)->$method($url, $data);
        
        if ($response->failed()) {
            $errorBody = $response->body();
            $statusCode = $response->status();
            
            throw new Exception("Property Finder API request failed ({$statusCode}): {$errorBody}");
        }
        
        return $response->json();
    }

    public function getPublicProfile($projectId = null)
    {
      
        $queryParams = [
            'status' => 'active',
            'roleId' => 3
        ];
        
        
        return $this->request('get', '/v1/users?' . http_build_query($queryParams),[],$projectId);
    }

}