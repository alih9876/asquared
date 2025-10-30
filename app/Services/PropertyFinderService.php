<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Botble\RealEstate\Models\PFApiLog;
use Illuminate\Support\Facades\Log;
use Exception;

class PropertyFinderService
{
    protected $baseUrl;
    protected $apiKey;
    protected $apiSecret;
    protected $accessToken;

    public function __construct()
    {
        // $this->baseUrl = config('services.property_finder.base_url', 'https://atlas.propertyfinder.com');
        // $this->apiKey = config('services.property_finder.api_key');
        // $this->apiSecret = config('services.property_finder.api_secret');
        
        $this->baseUrl = env('PROPERTY_FINDER_BASE_URL', 'https://atlas.propertyfinder.com');
        $this->apiKey = env('PROPERTY_FINDER_API_KEY');
        $this->apiSecret = env('PROPERTY_FINDER_API_SECRET');
       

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
    protected function request($method, $endpoint, $data = [], $projectId = null, $name = null)
    {
         
        $token = $this->getAccessToken();
        
        // dd($token);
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
          
            if($method == 'get'){
                $response = Http::withHeaders($headers)->$method($url);
            }
            else{
                if($name == 'publishListing'){
                    $response = Http::withHeaders($headers)->$method($url);
                }
                else{
                    $response = Http::withHeaders($headers)->$method($url, $data);
                }
              
            }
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
             
            if($name == 'createListings'){
                // dd($response->json());
                Log::info('-----------------------JSON RESPONSE OF CREATE LISTING PF API START------------------------------');
                Log::error($response->json());
                Log::info('-----------------------JSON RESPONSE OF CREATE LISTING PF API END------------------------------');
            }
            

         
            if($name =='searchLocations'){
                   // dd($response->json());
                Log::info('-----------------------JSON RESPONSE OF GET LOCATION PF API START------------------------------');
                Log::error($response->json());
                Log::info('-----------------------JSON RESPONSE OF GET LOCATION PF API END------------------------------');
                // Log::error(json_decode($responseJson,true));
            }

            if($name == 'searchListings'){
                // dd($response->json());
          
                Log::info('-----------------------JSON RESPONSE OF SEARCH LISTING PF API START------------------------------');
                Log::error($response->json());
                Log::info('-----------------------JSON RESPONSE OF SEARCH LISTING PF API END------------------------------');
                // Log::error(json_decode($responseJson,true));
            }
            
            if($name == 'publishListing'){
                // dd($response->json());
          
                Log::info('-----------------------JSON RESPONSE OF PUBLISH LISTING PF API START------------------------------');
                Log::error($response->json());
                Log::info('-----------------------JSON RESPONSE OF PUBLISH LISTING PF API END------------------------------');
                // Log::error(json_decode($responseJson,true));
            }
          
            if ($response->failed()) {
                // throw new Exception("Property Finder API request failed ({$response->status()}): {$responseJson}");
                 Log::error("Property Finder API request failed ({$response->status()}): {$responseJson}");
                return $response->json();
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



        // $response = Http::withHeaders($headers)->$method($url, $data);
        
        // if ($response->failed()) {
        //     $errorBody = $response->body();
        //     $statusCode = $response->status();
            
        //     throw new Exception("Property Finder API request failed ({$statusCode}): {$errorBody}");
        // }
        
        // return $response->json();
    }



     /*                          LISTING MANAGEMENT                            */
    /* ====================================================================== */
    
    /**
     * Search listings with filters
     * 
     * @param array $filters
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public function searchListings(array $filters = [], $page = 1, $perPage = 1, $projectId =  null)
    {
        $queryParams = [
            'page' => $page,
            'perPage' => $perPage,
            // 'draft' => true
        ];
      
        // Process filters
        foreach ($filters as $key => $value) {
            if (is_array($value)) {
                $queryParams["filter[{$key}]"] = implode(',', $value);
            } else {
                $queryParams["filter[{$key}]"] = $value;
            }
        }
        //   dd('/v1/listings?' . http_build_query($queryParams));
        return $this->request('get', '/v1/listings?' . http_build_query($queryParams),[], $projectId,'searchListings');
    }
    
    /**
     * Create a new listing
     * 
     * @param array $listingData
     * @return array
     */
    public function createListing(array $listingData, $projectId = null)
    {
        return $this->request('post', '/v1/listings', $listingData, $projectId, 'createListing');
    }
    
    /**
     * Get listing details
     * 
     * @param string $listingId
     * @return array
     */
    public function getListing(string $listingId, $projectId = null)
    {
        return $this->request('get', "/v1/listings/{$listingId}",[], $projectId,'getListing');
    }
    
    /**
     * Update an existing listing
     * 
     * @param string $listingId
     * @param array $listingData
     * @return array
     */
    public function updateListing(string $listingId, array $listingData, $projectId = null)
    {
        return $this->request('put', "/v1/listings/{$listingId}", $listingData, $projectId,'updateListing');
    }
    
    /**
     * Publish a listing
     * 
     * @param string $listingId
     * @return array
     */
    public function publishListing(string $listingId, $projectId = null)
    {
        return $this->request('post', "/v1/listings/{$listingId}/publish",[],$projectId, 'publishListing');
    }
    
    /**
     * Unpublish a listing
     * 
     * @param string $listingId
     * @return array
     */
    public function unpublishListing(string $listingId, $projectId = null)
    {
        return $this->request('post', "/v1/listings/{$listingId}/unpublish",[],$projectId, 'unpublishListing');
    }
    
    /**
     * Get publish prices for a listing
     * 
     * @param string $listingId
     * @return array
     */
    public function getPublishPrices(string $listingId, $projectId = null)
    {
        return $this->request('get', "/v1/listings/{$listingId}/publish/prices",[],$projectId);
    }
    


    /* ====================================================================== */
    /*                          COMPLIANCE & VERIFICATION                     */
    /* ====================================================================== */
    
    /**
     * Retrieve permit details for DLD compliance
     * 
     * @param string $permitNumber
     * @param string $permitType
     * @param string $licenseNumber
     * @param string $language
     * @return array
     */
    public function getComplianceDetails(string $permitNumber, string $permitType, string $licenseNumber, string $language = 'en', $projectId = null)
    {
        $queryParams = http_build_query([
            'permitNumber' => $permitNumber,
            'permitType' => $permitType,
            'licenseNumber' => $licenseNumber,
            'Accept-Language' => $language
        ]);
        
        return $this->request('get', "/v1/compliances/?{$queryParams}",[],$projectId);
    }


     /**
     * Check if a listing is eligible for verification
     * 
     * @param string $listingId
     * @return array
     */
    public function checkListingEligibility(string $listingId, $projectId = null)
    {
        return $this->request('post', '/v1/listing-eligibility-check', [
            'listingId' => $listingId
        ],
        $projectId);
    }



     /**
     * Submit listing verification
     * 
     * @param string $listingId
     * @param int $publicProfileId
     * @param array $documents
     * @return array
     */
    public function submitListingVerification(string $listingId, int $publicProfileId, array $documents = [], $projectId = null)
    {
        $data = [
            'listingId' => $listingId,
            'publicProfileId' => $publicProfileId,
            'documents' => $documents
        ];
        
        return $this->request('post', '/v1/listing-verification-submissions', $data, $projectId);
    }



    /**
     * Resubmit a rejected listing verification
     * 
     * @param int $submissionId
     * @return array
     */
    public function resubmitListingVerification(int $submissionId, $projectId = null)
    {
        return $this->request('put', "/v1/listing-verification-submissions/{$submissionId}/resubmit",[],$projectId);
    }


    /**
     * Get listing verification submissions
     * 
     * @param array $filters
     * @param int $page
     * @param int $perPage
     * @param array $include
     * @return array
     */
    public function getVerificationSubmissions(array $filters = [], $page = 1, $perPage = 50, array $include = [], $projectId = null)
    {
        $queryParams = [
            'page' => $page,
            'perPage' => $perPage
        ];
        
        // Process filters
        foreach ($filters as $key => $value) {
            if (is_array($value)) {
                $queryParams["filter[{$key}]"] = implode(',', $value);
            } else {
                $queryParams["filter[{$key}]"] = $value;
            }
        }
        
        if (!empty($include)) {
            $queryParams['include'] = implode(',', $include);
        }
        
        return $this->request('get', '/v1/listing-verification-submissions?' . http_build_query($queryParams),[],$projectId);
    }


    public function getPublicProfile($projectId = null, $searchTerm = null)
    {
      
        if($searchTerm){
            $queryParams = [
                'search' => $searchTerm,
                // 'status' => 'active',
                // 'roleId' => 3
            ];
        }
        else{
            $queryParams = [
                'status' => 'active',
                'roleId' => 3
            ];
        }
      
     
        
        return $this->request('get', '/v1/users?' . http_build_query($queryParams),[],$projectId,'getPublicProfile');
    }



    /**
     * Search locations
     * 
     * @param string $searchTerm
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public function searchLocations(string $searchTerm, $page = 1, $perPage = 50, $projectId = null)
    {
        
    
        // return $this->request('get', "/v1/locations?search={$searchTerm}&page={$page}&perPage={$perPage}",[],$projectId);
        return $this->request('get', "/v1/locations?page={$page}&perPage={$perPage}&search={$searchTerm}",[],$projectId,'searchLocations');
    }


}