<?php

namespace App\Jobs;

use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Dashboard\Http\Controllers\DashboardController;
use Botble\RealEstate\Http\Requests\ProjectRequest;
use Botble\RealEstate\Models\Categories;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\Language\Models\LanguageMeta;
use Botble\RealEstate\Models\Feature;
use Botble\RealEstate\Models\Investor;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\ProjectFloorPlan;
use Botble\RealEstate\Models\ProjectCategories;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Carbon\Carbon;
use Botble\Base\Events\UpdatedContentEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

// use Google\Client;
use Google\Service\Drive;
use Illuminate\Support\Str;
use Google_Client;
use Google_Service_Drive;

class ProcessProjectImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $row;
    protected $googleDriveCredentialsPath;
    protected $tokenPath;
    protected $driveService;
    protected $subFolderId;
    protected $subFolderName;
    protected $projectData;

    

    public function __construct(array $row, string $subFolderName, string $subFolderId)
    {
        $this->subFolderName = $subFolderName;
        $this->subFolderId = $subFolderId;
        // $this->row = $row;
        $this->googleDriveCredentialsPath =  public_path('storage/ccd.json');
        $this->tokenPath = Storage::path('token.json');
        $this->projectData = $row;
    }

    /**
     * Downloads a file from Google Drive if it doesn't already exist locally.
     *
     * @param Drive $driveService
     * @param string $fileId
     * @param string $subDirectory The subdirectory within storage/app/public to save the file (e.g., 'images', 'brochures').
     * @return string|null The relative path to the downloaded file (relative to public/storage), or null on failure or if the file already exists.
     */
    protected function downloadFileFromDrive(Drive $driveService, string $fileId, string $subDirectory): ?string
    {
        try {
            $mimeType = $driveService->files->get($fileId, ['fields' => 'mimeType'])->mimeType;
            $extension = $this->getExtensionFromMimeType($mimeType);
            // $fileName = Str::slug($this->projectData['project_title'] ?? 'property') . '_' . $fileId . '.' . $extension;
               $fileName = Str::slug($this->projectData['project_title'] ?? 'project') . '_' . $fileId . '.' . $extension;
            $relativePath = 'projects/' . $this->subFolderName . '/' . $subDirectory . '/' . $fileName;
            $localPath = Storage::disk('public')->path($relativePath);

            // Check if the file already exists
            if (Storage::disk('public')->exists($relativePath)) {
                Log::info('File already exists locally: ' . $localPath);
                return $relativePath;
            }

            $response = $driveService->files->get($fileId, ['alt' => 'media']);

            // Ensure the directory exists
            Storage::disk('public')->makeDirectory('projects/' .$this->subFolderName . '/' . $subDirectory, 0755, true);

            Storage::disk('public')->put($relativePath, $response->getBody()->getContents());

            Log::info('Downloaded file from Drive: ' . $fileName . ' to ' . $localPath);
            return $relativePath; // Return path relative to public/storage

        } catch (\Exception $e) {
            Log::error('Error downloading file ' . $fileId . ' from Drive: ' . $e->getMessage());
            return null;
        }
    }

   /**
     * Gets the file extension from the mime type (using switch for PHP < 8.0).
     *
     * @param string $mimeType
     * @return string
     */
    protected function getExtensionFromMimeType(string $mimeType): string
    {
        switch ($mimeType) {
            case 'image/jpeg':
                return 'jpg';
            case 'image/png':
                return 'png';
            case 'application/pdf':
                return 'pdf';
            case 'image/gif':
                return 'gif';
            case 'application/msword':
                return 'doc';
            case 'application/vnd.openxmlformats-officedocument.wordprocessingml.document':
                return 'docx';
            case 'application/vnd.ms-excel':
                return 'xls';
            case 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet':
                return 'xlsx';
            default:
                return ''; // Add more mime type mappings as needed
        }
    }

    private function getGoogleApiClient(string $credentialsPath, string $tokenPath): ?Google_Client
    {
        $client = new Google_Client();
        $client->setApplicationName('Asquared');
        $client->setAuthConfig($credentialsPath);
        $client->setAccessType('offline');
        $client->addScope(Google_Service_Drive::DRIVE_READONLY);

        if (file_exists($tokenPath)) {
            $accessToken = json_decode(file_get_contents($tokenPath), true);
            $client->setAccessToken($accessToken);
        }

        if ($client->isAccessTokenExpired()) {
            if ($client->getRefreshToken()) {
                $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
            } else {
                $authUrl = $client->createAuthUrl();
                $this->info('Open the following URL in your browser and authorize the application:');
                $this->line($authUrl);
                $this->output->newLine();
                $authCode = $this->ask('Enter the authorization code:');
                $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
                $client->setAccessToken($accessToken);

                if (isset($accessToken['error'])) {
                    $this->error('Error fetching access token: ' . $accessToken['error']);
                    return null;
                }

                if (!file_exists(dirname($tokenPath))) {
                    mkdir(dirname($tokenPath), 0700, true);
                }
                file_put_contents($tokenPath, json_encode($client->getAccessToken()));
                $this->info('Token stored successfully in ' . $tokenPath);
            }
        }

        return $client;
    }

    public function handle()
{
        
  
        try {


            $input = array();
            // Handle Rest of the Imoport
             $this->projectRepository = app(ProjectInterface::class);

            $request = new ProjectRequest();
            $projectData = Project::where('name', $this->projectData['project_title'])->first();
            if($projectData){
                $project = $this->projectRepository->findOrFail($projectData->id);
                if($project){
                    $this->isEdit = 1;
                }
                else{
                    $this->isEdit = 0;
                    $project = null;
                }
            }
            else{
                $this->isEdit = 0;
                $project = null;
            }
           
        
            if (!$project) {
                // // $project = app(ProjectInterface::class)->getModel();
                //  $project = new Project;
                
            }else{
                event(new BeforeEditContentEvent($request, $project));
                // return;
            }

         

               
            
            $credentialsPath = public_path('storage/ccd.json');
        $tokenPath = Storage::path('token.json');
         
            $client = $this->getGoogleApiClient($credentialsPath, $tokenPath);
          
        if (!$client) {
            Log::info('Project already exists' . $this->projectData['project_title']);
            return;
        }

             

        $this->driveService = new Google_Service_Drive($client);

        try {
            $downloadedImagePaths = [];
            // $bannerImagePath = null;
            $bannerImagePath = [];
            $imagePathsFromDrive = json_decode($this->projectData['images'] ?? '[]', true);
            

            if (!empty($imagePathsFromDrive)) {
                $isFirstImage = true; 
                foreach ($imagePathsFromDrive as $imageId) {
                    Log::info('From Drive: ' . $imageId['name']);
                    // $imgs = json_decode($imageId);
                    $downloadedPath = $this->downloadFileFromDrive($this->driveService, $imageId['id'], 'images');
                    if ($downloadedPath) {
                        $downloadedImagePaths[] = $downloadedPath;
                        if ($isFirstImage) {
                            $bannerImagePath[] = $downloadedPath;
                            $isFirstImage = false;
                        }
                        // Apply watermark
                        $watermarkPath = public_path('storage/color-logo-wm.png');
                        try {
                            // DashboardController::add_watermark_to_image(public_path('storage/' . str_replace('properties/', '', $downloadedPath)), $watermarkPath, public_path('storage/' . str_replace('properties/', '', $downloadedPath)));
                              DashboardController::add_watermark_to_image(public_path('storage/' . str_replace('projects/', '', $downloadedPath)), $watermarkPath, public_path('storage/' . str_replace('projects/', '', $downloadedPath)));
                            Log::info('Watermark added to: ' . $downloadedPath);
                        } catch (\Exception $ex) {
                            Log::error('Failed to add watermark to ' . $downloadedPath . ': ' . $ex->getMessage());
                        }
                    }
                }
            }
            $this->projectData['images'] = json_encode(array_values($downloadedImagePaths));
            $this->projectData['main_image'] = json_encode($bannerImagePath);
            $this->projectData['banner_image'] = json_encode($bannerImagePath);
            // $this->projectData['main_image'] = $bannerImagePath;
            // $this->projectData['banner_image'] = $bannerImagePath;

            // Log::info('Project and associated Google Drive images processed: ' . ($project->project_title ?? 'No Title') . ' (ID: ' . $project->id . ')');

        } catch (\Exception $e) {
            Log::error('Error processing project with Google Drive images: ' . ($this->projectData['project_title'] ?? 'No Title') . ' - ' . $e->getMessage());
            // Log::error('Project Data: ', $this->row);
        }


        try {

            $downloadedFloorPlanPaths = [];
            $floorPlansFromDrive = json_decode($this->projectData['floor_plan'] ?? '[]', true);

            if (!empty($floorPlansFromDrive)) {
                foreach ($floorPlansFromDrive as $floorPlan) {
                    if (isset($floorPlan['id']) && isset($floorPlan['name'])) {
                        $downloadedPath = $this->downloadFileFromDrive($this->driveService, $floorPlan['id'], 'floor_plans');
                        if ($downloadedPath) {
                            $downloadedFloorPlanPaths[] = $downloadedPath;
                        }
                    }
                }
            }
            $this->projectData['downloaded_floor_plans'] = json_encode($downloadedFloorPlanPaths);

            $downloadedBrochures = [];
            $brochuresFromDrive = json_decode($this->projectData['brochure'] ?? '[]', true);

            if (!empty($brochuresFromDrive)) {
                foreach ($brochuresFromDrive as $brochure) {
                    if (isset($brochure['id']) && isset($brochure['name'])) {
                        $downloadedPath = $this->downloadFileFromDrive($this->driveService, $brochure['id'], 'brochures');
                        if ($downloadedPath) {
                            $downloadedBrochurePaths[] = $downloadedPath;
                        }
                    }
                }
            }
            $this->projectData['downloaded_brochures'] = json_encode($downloadedBrochurePaths);
            Log::info('brochures done');

        } catch (\Exception $e) {
            Log::error('Error processing brochure files: ' . $e->getMessage());
            // Log::error('Project Data: ', $this->projectData);
        }
        // return;

          
            // Try to find an existing project by name
            
            $developer = $this->projectData['developer_name'];
            $investorID = $this->findOrCreateInvestor($developer);

      
        

            $location = $this->projectData['location'];
            $dubaiLocationId = $this->findOrCreateLocation($location);

            // $project->agent_id = 390; // Assuming this is a fixed agent ID
            // $project->title = $this->projectData['project_title'];
            // $project->unit_number = $this->projectData['unit_number'] ?? '012'; // Default if not provided
            // $project->purpose = $this->projectData['purpose'] ?? 'Sale';
            // $project->completion_status = $this->projectData['completion_status'] ?? 'off_plan';
              // $project->square = is_numeric($this->projectData['area_from'] ?? 0) ? $this->projectData['area_from'] : 0;
            // $project->content = $this->projectData['all_basic']['Description'] ?? null;   // Assuming content is in all_basic
                // $project->milestones = $this->projectData['milestone'];
            // $project->milestones_due = $this->projectData['milestone_due_on'];
            // $project->milestone_payments = $this->projectData['milestone_payment'];
              // $project->never_expired = 1;


            // Handle categories
        
          
            // Handle banner image from URL
            $bannerImageUrl = $this->projectData['banner_image'];
        
            if ($bannerImageUrl && $bannerImageUrl != 'N/A') {
                $mainImage = $this->downloadAndStoreRemoteImage($bannerImageUrl, $this->projectData['folder'], 'banner');
                $bannerImage = json_encode($mainImage);
            }
            
            // Handle price
            $priceFrom = str_replace([",", "AED", " "], "", $this->projectData['price_from'] ?? '');
            if (!is_numeric($priceFrom)) {
                $priceFrom = '';
            }
          


            // Handle latitude and longitude
            $latLong = $this->projectData['longitude'];
            if ($latLong) {
                $latLongArray = explode(',', $latLong);
                if (count($latLongArray) == 2) {
                    $projectLat = trim($latLongArray[1]); // Correct order: Latitude first
                    $projectLong = trim($latLongArray[0]); // Correct order: Longitude second
                }
                else{
                    $projectLat = null; // Correct order: Latitude first
                    $projectLong = null; // Correct order: Longitude second
                }
            }
            else{
                 $projectLat = null; // Correct order: Latitude first
                $projectLong = null; // Correct order: Longitude second
            }

            if (empty($this->projectData['images']) || empty($priceFrom)) {
                // $project->moderation_status = 'pending';
                 $projectStatus = 'not_available';
            } 
            else {
                // $project->moderation_status = 'approved';
                $projectStatus = $this->projectData['status'] ?? 'selling';
            }

       
        try {
            $allPaymentPlans = $this->projectData['all_payment_plans'] ?? null;
            if ($allPaymentPlans) {
                $paymentsAndDescriptions = explode('$', $allPaymentPlans);
                $milestonePayments = [];
                $milestones = [];

                foreach ($paymentsAndDescriptions as $plan) {
                    $parts = explode(':', $plan);
                    if (count($parts) === 2) {
                        $milestonePayments[] = trim($parts[0]);
                        $milestones[] = trim($parts[1]); // Extract description
                    }
                }

                // $project->milestone_payments = json_encode($milestonePayments);
                // $project->milestones = json_encode($milestones);
            }

            // ... (rest of your handle() method) ...
        } catch (\Exception $e) {
            Log::error('Failed to process project import payment plans: ' . $e->getMessage());
            throw $e;
        }

           $category = $this->projectData['project_type'];
           $categoryIds = $this->handleCategories($category);
            if(!empty($categoryIds)){
                $categoryID = $categoryIds[0];
            }
            else{
                $categoryID = 0;
            }
            $input = [
                'investor_id' => $investorID,
                'dubai_location_id'=> $dubaiLocationId,
                'curreny_id' => 1,
                'category_id' => $categoryID,
                'city_id' => 1,
                'name' => $this->projectData['project_title'],
                'Community' => $this->projectData['Community'] ?? $this->projectData['project_title'],
                'subcommunity' => $this->projectData['subcommunity'] ?? $this->projectData['project_title'],
                'status' => $this->projectData['status'] ?? 'selling',
                'completion_status' => $this->projectData['completion_status'] ?? 'Offplan',
                'price_from' => $priceFrom,
                'area_from' => $this->projectData['area_from'],
                'bedroom_option' => $this->projectData['bedroom_option'],
                'dld_waiver' => $this->projectData['dld_waiver'] ?? null,
                'date_finish' => $this->projectData['date_finish'],
                'description' => $this->projectData['description'] ?? null,
                'content' => $this->projectData['description'] ?? null,
                 'images' => $this->projectData['images'],
                 'banner_image' => $this->projectData['banner_image'],
                 'main_image' => $this->projectData['main_image'],
                 'installments' => $this->projectData['total_installments'],
                 'installment_details' => $this->projectData['installment_details'],
                 'floor_plan' => $this->projectData['downloaded_floor_plans'] ?? json_encode([]),
                 'brochure' => $this->projectData['downloaded_brochures'] ?? json_encode([]),
                 'payment_plan' => $this->projectData['payment_plan'],
                 'video' => $this->projectData['video'],
                 'lat' => $projectLat,
                 'long' => $projectLong,
                 'status' => $projectStatus,
                 'xml_feed' => $this->projectData['xml_feed'] ?? 0,
                 'generic_feed' => $this->projectData['generic_feed'] ?? 0,
                 'living_type' => $this->projectData['living_type'] ?? 'residential',
                 'faqs' => isset($this->projectData['faq']) ? $this->projectData['faq'] : NULL,
                 'floor_plan_details' => isset($this->projectData['floor_plan_details']) ? $this->projectData['floor_plan_details'] : NULL       
            ];

             
        
     

         if($this->isEdit == 1){
            //   $this->projectRepository->createOrUpdate($project);
            if (!$project->project_ref_number) {
                $pref = Project::whereRaw("project_ref_number LIKE 'AS-S-%'")->max('project_ref_number');
                $input['project_ref_number'] = $pref ? ++$pref : 'AS-S-0001';
            }
         
          
            $project->fill($input);
            $this->projectRepository->createOrUpdate($project,['id',$project->id]);
            event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
            
         }
         else{
            $project = $this->projectRepository->create($input);
            event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                if ($project) {
                    $pref = Project::WhereRaw("project_ref_number LIKE 'AS-S-%'")->max('project_ref_number');
                if(!empty($pref)){
                    $pref = ++$pref;
                }
                else
                    $pref = 'AS-S-0001';
                    if($project->status == 'selling' || $project->status == 'Selling'){
                    $project->project_ref_number = $pref;
                    $project->save();
                }
        
                }
          
        }



    
            // Handle amenities
            $amenities = $this->projectData['amenities'];
            $this->handleAmenities($amenities, $project);

            
          
            ProjectFloorPlan::where('project_id',$project->id)->delete();
            $floorPlanDetails =  json_decode($this->projectData['floor_plan_unit_details'] ?? '[]', true);
              foreach ($floorPlanDetails as $floorPlanDetail) {
                    $newFloorPlan = new ProjectFloorPlan;
                    $newFloorPlan->type = $floorPlanDetail['type'];
                    $newFloorPlan->area = $floorPlanDetail['area'];
               
                    $newFloorPlan->floor_plan_url = $floorPlanDetail['floor_plan_url'];

                    if(isset($floorPlanDetail['no_of_beds'])){
                           $newFloorPlan->no_of_bedrooms = $floorPlanDetail['no_of_beds'];
                    }
                 
                    if(isset($floorPlanDetail['price'])){
                           $newFloorPlan->price = $floorPlanDetail['price'];
                    }
                 
                    $newFloorPlan->project_id = $project->id;
                    $newFloorPlan->save();
              }  


            $checkMeta=LanguageMeta::where('reference_id',$project->id)->where('reference_type','Botble\RealEstate\Models\Project')->first();
            if($checkMeta == null){
                $languageMeta = new LanguageMeta;
                $languageMeta->reference_id = $project->id;
                $languageMeta->lang_meta_code = 'en_US';
                $languageMeta->reference_type = 'Botble\RealEstate\Models\Project';
                $languageMeta->lang_meta_origin = 'df1db3ffb99b7de92e9aae1da37da0a4';
                $languageMeta->save();
            }
             
            $this->syncProjectCategories($project, $categoryIds);

    
            $this->syncProjectFeatures($project, $this->amenityIds);
        // End Handle Rest of the Import
    
      } catch (\Exception $e) {
            Log::error('Failed to process Project import: ' . $e->getMessage());
            throw $e;
        }
       
}

    protected function findOrCreateInvestor(string $name): int
    {
        $investor = Investor::where('name', $name)->first();
        if (!$investor) {
            $investor = Investor::create(['name' => $name, 'status' => 'published']);
        }
        return $investor->id;
    }

    protected function findOrCreateLocation(string $locationName): ?int
    {
        $location = DubaiLocations::where('city', $locationName)->first();
        if (!$location) {
            $location = DubaiLocations::create(['city' => $locationName, 'community' => $locationName]);
        }
        return $location->id;
    }


      protected function handleCategories(?string $categoryString): array
    {
        $categoryIds = [];
        if ($categoryString) {
            $categories = explode(',', $categoryString);
            foreach ($categories as $keyCat => $cat) {
                $cat = trim($cat);
                $checkCat = Categories::where("name", $cat)->first();

                if ($checkCat) {
                    if ($keyCat == 0) {
                      
                    }
                    $categoryIds[] = $checkCat->id;
                } else {
                    DB::beginTransaction();
                    $addCat = Categories::create(['name' => $cat, 'status' => 'published', 'p_type' => json_encode(["rent", "buy", "commercial-rent", "commercial-buy"])]);

                    DB::table('language_meta')->insertOrIgnore([
                        'reference_id' => $addCat->id,
                        'lang_meta_code' => 'en_US',
                        'reference_type' => 'Botble\RealEstate\Models\Category',
                        'lang_meta_origin' => 'df1db3ffb99b7de92e9aae1da37da0a4',
                    ]);
                    DB::commit();

                    if ($keyCat == 0) {
                     
                    }
                    $categoryIds[] = $addCat->id;
                }
            }
        }
        return array_unique($categoryIds);
    }


    // protected function handleCategories(?string $categoryString, Project $project): array
    // {
    //     $categoryIds = [];
    //     if ($categoryString) {
    //         $categories = explode(',', $categoryString);
    //         foreach ($categories as $keyCat => $cat) {
    //             $cat = trim($cat);
    //             $checkCat = Categories::where("name", $cat)->first();

    //             if ($checkCat) {
    //                 if ($keyCat == 0) {
    //                     $project->category_id = $checkCat->id;
    //                     $project->save();
    //                 }
    //                 $categoryIds[] = $checkCat->id;
    //             } else {
    //                 DB::beginTransaction();
    //                 $addCat = Categories::create(['name' => $cat, 'status' => 'published', 'p_type' => json_encode(["rent", "buy", "commercial-rent", "commercial-buy"])]);

    //                 DB::table('language_meta')->insertOrIgnore([
    //                     'reference_id' => $addCat->id,
    //                     'lang_meta_code' => 'en_US',
    //                     'reference_type' => 'Botble\RealEstate\Models\Category',
    //                     'lang_meta_origin' => 'df1db3ffb99b7de92e9aae1da37da0a4',
    //                 ]);
    //                 DB::commit();

    //                 if ($keyCat == 0) {
    //                     $project->category_id = $addCat->id;
    //                      $project->save();
    //                 }
    //                 $categoryIds[] = $addCat->id;
    //             }
    //         }
    //     }
    //     return array_unique($categoryIds);
    // }

    protected function handleAmenities(?string $amenitiesString, Project $project): void
    {
       $this->amenityIds = [];
        if ($amenitiesString) {
            $amList = explode('$', $amenitiesString); // Split by $
            foreach ($amList as $am) {
                $am = trim($am);
                if (!empty($am)) {
                    $amenity = Feature::where('name', $am)->first();
                    if (!$amenity) {
                        $feat = Feature::create(['name' => $am]);
                        $this->amenityIds[] = $feat->id;
                    } else {
                        $this->amenityIds[] = $amenity->id;
                    }
                }
            }
        }
    }

    protected function syncProjectCategories(Project $project, array $categoryIds): void
    {
        ProjectCategories::where('project_id', $project->id)->delete();
        foreach ($categoryIds as $categoryId) {
            ProjectCategories::insertOrIgnore(['project_id' => $project->id, 'category_id' => $categoryId]);
        }
    }

    protected function syncProjectFeatures(Project $project, array $featureIds): void
    {
        
        DB::table('re_project_features')->where('project_id', $project->id)->delete();
        foreach ($featureIds as $featureId) {
            DB::table('re_project_features')->insertOrIgnore(['project_id' => $project->id, 'feature_id' => $featureId]);
        }
    }

    protected function downloadAndStoreRemoteImage(string $url, string $folderName, string $prefix = 'banner'): ?string
    {
        try {
            $imageContents = file_get_contents($url);
            if ($imageContents === false) {
                Log::error("Failed to download remote image: {$url}");
                return null;
            }

            $mimeType = finfo_buffer(finfo_open(FILEINFO_MIME_TYPE), $imageContents);
            $extension = $this->getExtensionFromMimeType($mimeType);
            $fileName = Str::slug($this->projectData['project_title'] ?? 'project') . '_' . $prefix . '.' . $extension;
            // $relativePath = 'properties/' . $folderName . '/images/' . $fileName;
            $relativePath = 'projects/' . $folderName . '/images/' . $fileName;
            Storage::disk('public')->put($relativePath, $imageContents);
            return $relativePath;
        } catch (\Exception $e) {
            Log::error("Error downloading and storing remote image {$url}: " . $e->getMessage());
            return null;
        }
    }
}