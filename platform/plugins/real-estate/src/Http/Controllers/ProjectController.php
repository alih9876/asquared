<?php

namespace Botble\RealEstate\Http\Controllers;

use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Illuminate\Support\Facades\DB;
use Botble\Base\Forms\FormBuilder;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;
use App\Services\PropertyFinderService;
use Botble\RealEstate\Forms\ProjectForm;
use Botble\RealEstate\Models\PFListing;
use Botble\RealEstate\Http\Requests\ProjectRequest;
use Botble\RealEstate\Repositories\Interfaces\FeatureInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Tables\ProjectTable;
use Exception;

use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\PFApiLog;
use Illuminate\Http\JsonResponse;
use Botble\RealEstate\Models\UsersActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ProjectController extends BaseController
{
    /**
     * @var ProjectInterface
     */
    protected $projectRepository;
    protected $propertyFinder;

    /**
     * @var FeatureInterface
     */
    protected $featureRepository;

    /**
     * ProjectController constructor.
     * @param ProjectInterface $projectRepository
     * @param FeatureInterface $featureRepository
     */
    public function __construct(ProjectInterface $projectRepository, FeatureInterface $featureRepository, PropertyFinderService $propertyFinder)
    {
        $this->projectRepository = $projectRepository;
        $this->featureRepository = $featureRepository;
        $this->propertyFinder = $propertyFinder;
    }

    /**
     * @param ProjectTable $dataTable
     * @return JsonResponse|View
     * @throws Throwable
     */
    public function index(ProjectTable $dataTable)
    {
        page_title()->setTitle(trans('plugins/real-estate::project.name'));

        return $dataTable->renderTable();
    }

    /**
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function create(FormBuilder $formBuilder)
    {
        page_title()->setTitle(trans('plugins/real-estate::project.create'));

        return $formBuilder->create(ProjectForm::class)->renderForm();
    }

    /**
     * @param ProjectRequest $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
    public function store(ProjectRequest $request, BaseHttpResponse $response)
    {
        DB::beginTransaction();
        $request->merge(['images' => json_encode($request->input('images', []))]);
        // $amenities = $request->input('amenities');
        // $request->merge(['amenities' => json_encode($amenities)]);
        $request->merge(['brochure' => json_encode($request->input('brochure', []))]);
        $request->merge(['floor_plan' => json_encode($request->input('floor_plan', []))]);
        $request->merge(['payment_plan' => json_encode($request->input('payment_plan', []))]);
        $request->merge(['payment_plans' => json_encode($request->input('payment_plans', []))]);
        // $request->merge(['banner_image' => json_encode($request->input('banner_image', []))]);
        $request->merge(['banner_image' => json_encode($request->input('banner_image', null))]);
        $request->merge(['main_image' => json_encode($request->input('banner_image', null))]);

        $project = $this->projectRepository->create($request->input());
      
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
            $project->features()->sync($request->input('features', []));
            // DB::commit();
        }

        $post_to_pf = $request->post_to_property_finder;
        if($post_to_pf && $post_to_pf == 1){
              // Inject project_id context into PropertyFinderService
            $propertyFinder = app(PropertyFinderService::class);
            if($project->agent){
                $agentName = $project->agent->name;
                $reraPermit = $project->agent->rera_permit;
            }
            else{
                $agentName = null;
                $reraPermit = null;
            }
            
            if($reraPermit == null){
                DB::commit();
                 event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                 ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created And Published on PF due to empty Agent Rera License Number'));
            }
          
            if(empty($project->images) || $project->images == null){
                DB::commit();
                 event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                 return $response
                  ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created And Published on PF due to empty Project Images'));
            }
           
            if(empty($project->price_from) || $project->price_from == null){
                DB::commit();
                 event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                 return $response
                  ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created And Published on PF due to empty Project Price'));
            }
             
            $LOCATIONID=$this->getLocationId($propertyFinder, $project);
           
            if($LOCATIONID == null || empty($LOCATIONID)){
                DB::commit();
                 event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                 ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created And Published on PF due to Invalid Location ID Fetched From PF API'));
            }
          
            if(empty($project->number_bathroom) || $project->number_bathroom == null){
                DB::commit();
                 event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                 ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created And Published on PF due to empty Project Bathrooms'));
            }
               
            if(empty($project->name) || $project->name == null){
                DB::commit();
                 event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                 ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created And Published on PF due to empty Project Title/Name'));
            }
            if(empty($project->content) || $project->content == null){
                DB::commit();
                 event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                 ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created And Published on PF due to empty Project Content'));
            }
            if(empty($project->area_from) || $project->area_from == null){
                DB::commit();
                 event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                 ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created And Published on PF due to empty Project Area/Size'));
            }
            if($project->investor){
                $investorName = $project->investor->name;
            }
            else{
                $investorName = null;
            }
            $publicProfile = $propertyFinder->getPublicProfile($project->id,$agentName);
            $publicProfileId = $publicProfile['data'][0]['publicProfile']['id'] ?? null;
            if($publicProfileId == null){
                $publicProfileId = 310507;
            }
            if($publicProfileId){
               
                $listingData = [
                    // 'publicProfileId' => $publicProfileId,
                    'assignedTo' => [
                        'id' => $publicProfileId,
                    ],
                    'createdBy' => [
                        'id' => $publicProfileId,
                    ],
                    'compliance' => [
                        'type' => 'rera',
                        'listingAdvertisementNumber' => $reraPermit,  //RERA Permit Number
                        'issuingClientLicenseNumber' => 'string', // Real Estate Company License Number	
                        'userConfirmedDataIsCorrect' => true
                    ],
                  
                    'type' => 'villa', // Enum: "compound" "whole-building" "factory" "land" "rest-house" "apartment" "shop" "warehouse" "chalet" "office-space" "full-floor" "villa" "farm" "show-room" "bulk-sale-unit" "restaurant" "roof" "half-floor" "twin-house" "cabin" "bulk-rent-unit" "ivilla" "co-working-space" "hotel-apartment" "retail" "duplex" "townhouse" "staff-accommodation" "medical-facility" "palace" "penthouse" "clinic" "cafeteria" "bungalow" "labor-camp" "business-center"
                   
                    'category' => 'residential',            //Enum: "residential" "commercial"
                    'furnishingType' => 'unfurnished',      //Enum: "unfurnished" "semi-furnished" "furnished"
                    "media" => [
                        "images"=> [
                          [
                            "original" => [
                                "url"=> "https://example.com/uploads/villa1.jpg"
                            ],
                            "thumbnail" => [
                                "url"=> "https://example.com/uploads/villa1.jpg"
                            ],
                          ],
                          [
                            "original" => [
                                "url"=> "https://example.com/uploads/villa2.jpg"
                            ],
                            "thumbnail" => [
                                "url"=> "https://example.com/uploads/villa2.jpg"
                            ],
                          ]
                        ]
                    ],
                    'price' => [
                        // 'type' => $project->purpose === 'Sale' ? 'sale' : 'yearly',
                        'type' => 'sale',
                        'amounts' => [
                            'sale' => (int)$project->price_from ?? 0,
                        ],
                    ],
                    'downPayment' => 0,  //When price.type = sale
                    'location' =>[
                        'id' => $LOCATIONID,
                    ],
                    'uaeEmirate' => strtolower($project->emirate ?? 'dubai'),
                    'reference' => $project->project_ref_number.time() ?? 'REF-' . $project->id . time(),
                    'bathrooms' => (string)($project->number_bathroom ?? "1"), //Required if type is not land or farm
                    'title' => [
                        'en' => $project->name ?? $project->name,
                        'ar' => ''
                    ],
                    'description' => [
                        'en' => clean($project->content ?? $project->content),
                        'ar' => ''
                    ],
                    'size' => (float)$project->area_from,
                    // 'hasParkingSpace' => true,  //When type = co-working-space

                    // 'rooms' => (int)($project->bedrooms ?? 0),
                    // 'developer' => $investorName ?? 'Unknown Developer',
                    // 'amenities' => $this->formatAmenities($project->amenities ?? []),
                    // 'project' => [
                    //     'id' => $project->id,
                    //     'name' => $project->name,
                    //     'developerName' => $investorName,
                    // ]
                ];
              
                //    dd($listingData);
                // Create listing on Property Finder
                $createdListing = $propertyFinder->createListing($listingData,$project->id);
                    //  dd($createdListing);
            

                if(!empty($createdListing) && $createdListing != null){
               
                      // Optional: Publish immediately
                    if($createdListing['title'] == 'Bad Request' && $createdListing['type'] == 'SCHEMA_VALIDATION'){
                        PFListing::create([
                              'project_id' => $project->id,
                              'status' => 0,
                              'request' => json_encode($listingData),
                              'response' => json_encode($createdListing),
                              'created_on_pf' => 0,
                              'published_on_pf' => 0,
                              'created_at' => now(),
                        ]);
                        DB::commit();
                        event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                        return $response
                         ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created in Draft Mode in PF due to SCHEMA_VALIDATION. Check Logs'));
                        // DB::commit();
                    }
                    else if($createdListing['title'] == 'Unprocessable Entity' && $createdListing['type'] == 'BUSINESS_VALIDATION'){
                        PFListing::create([
                              'project_id' => $project->id,
                              'status' => 0,
                              'request' => json_encode($listingData),
                              'response' => json_encode($createdListing),
                              'created_on_pf' => 0,
                              'published_on_pf' => 0,
                              'created_at' => now(),
                        ]);
                        DB::commit();
                         event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                        return $response
                         ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created in Draft Mode in PF due to BUSINESS_VALIDATION. Check Logs'));
                        // DB::commit();
                    }
                    else{
                    
                        if ($project) {
                            $project->listing_id = $createdListing['id'];
                            $project->listing_state = $createdListing['state']['stage'];
                            $project->listing_state_type = $createdListing['state']['type'];
                            if(isset($createdListing['state']['reasons']['en'])){
                                 $project->listing_state_reasons = $createdListing['state']['reasons']['en'];
                            }
                            $project->save();
                        }
                         
                        $published = $propertyFinder->publishListing($createdListing['id'],$project->id);
                        if(isset($published['title']) == 'Bad Request' && isset($published['type']) == 'SCHEMA_VALIDATION'){
                            PFListing::create([
                                  'project_id' => $project->id,
                                  'status' => 0,
                                  'request' => json_encode($listingData),
                                  'response' => json_encode($published),
                                  'created_on_pf' => 1,
                                  'published_on_pf' => 0,
                                  'created_at' => now(),
                            ]);

                            DB::commit();
                             event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                            return $response
                             ->setError()
                            ->setPreviousUrl(route('project.index'))
                            ->setNextUrl(route('project.edit', $project->id))
                            ->setMessage(trans('Project Created Successfully + Listing Also Created in Draft Mode in PF But Not Published in PF due to SCHEMA_VALIDATION. Check Logs'));
                         
                        }
                        else if(isset($published['title']) == 'Unprocessable Entity' && isset($published['type']) == 'BUSINESS_VALIDATION'){
                            
                            DB::commit();
                             event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                            PFListing::create([
                                  'project_id' => $project->id,
                                  'status' => 0,
                                  'request' => json_encode($listingData),
                                  'response' => json_encode($published),
                                  'created_on_pf' => 1,
                                  'published_on_pf' => 0,
                                  'created_at' => now(),
                            ]);
                            return $response
                             ->setError()
                            ->setPreviousUrl(route('project.index'))
                            ->setNextUrl(route('project.edit', $project->id))
                            ->setMessage(trans('Project Created Successfully + Listing Also Created in Draft Mode in PF But Not Published in PF due to BUSINESS_VALIDATION. Check Logs'));
                            
                        }
                        else if(isset($published['title']) == 'Conflict' && isset($published['type']) == 'CONFLICT'){
                            $checkData = [
                                'ids' => $createdListing['id'],
                            ];
                            $checkListing = $propertyFinder->searchListings($checkData,1,1,$project->id);
                            if(isset($checkListing['pagination'])){
                                if(!empty($checkListing['results'])){
                                    if ($project) {
                                        $project->listing_id = $checkListing['results'][0]['id'];
                                        $project->listing_state =  $checkListing['results'][0]['state']['stage'];
                                        $project->listing_state_type =  $checkListing['results'][0]['state']['type'];
                                        if(isset($checkListing['results'][0]['state']['reasons']['en'])){
                                             $project->listing_state_reasons =  $checkListing['results'][0]['state']['reasons']['en'];
                                        }
                                        $project->save();
                                    }
                                }    
                            }
                            DB::commit();
                             event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                            PFListing::create([
                                  'project_id' => $project->id,
                                  'status' => 0,
                                  'request' => json_encode($listingData),
                                  'response' => json_encode($published),
                                  'created_on_pf' => 1,
                                  'published_on_pf' => 0,
                                  'created_at' => now(),
                            ]);
                            return $response
                             ->setError()
                            ->setPreviousUrl(route('project.index'))
                            ->setNextUrl(route('project.edit', $project->id))
                            ->setMessage(trans('Project Created Successfully + Listing Also Created in Draft Mode in PF But Not Published in PF due to CONFLICT. '.$published['detail']));
                          
                        }
                        else{
                            if ($project) {
                                $project->listing_id = $published['id'];
                                $project->listing_state = $published['state']['stage'];
                                $project->listing_state_type = $published['state']['type'];
                                if(isset($published['state']['reasons']['en'])){
                                     $project->listing_state_reasons = $published['state']['reasons']['en'];
                                }
                                $project->save();
                            }
                            DB::commit();
                            event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                            PFListing::create([
                                  'project_id' => $project->id,
                                  'status' => 1,
                                  'request' => json_encode($listingData),
                                  'response' => json_encode($published),
                                  'created_on_pf' => 1,
                                  'published_on_pf' => 1,
                                  'created_at' => now(),
                            ]);
                            return $response
                            ->setPreviousUrl(route('project.index'))
                            ->setNextUrl(route('project.edit', $project->id))
                            ->setMessage(trans('Project Created Successfully + Listing Also Created in Draft Mode in PF + Published in PF Successfully.'));
                           
                        }

                     
                        DB::commit();
                    }
                    
                }
                else{
                    DB::commit();
                    return $response
                     ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created in Draft Mode in PF. Check Logs'));
                }
            
               
             
            }
          
             
        }
        
        DB::commit();
         event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
       

       
   
        return $response
            ->setPreviousUrl(route('project.index'))
            ->setNextUrl(route('project.edit', $project->id))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }



     public function update(ProjectRequest $request, $id, BaseHttpResponse $response)
    {
        DB::beginTransaction();
        $project = $this->projectRepository->findOrFail($id);

        $request->merge(['images' => json_encode($request->input('images', []))]);

        $project->fill($request->input());


      
        if($request->input('banner_image')){
            // $bannerImage = json_encode($request->input('banner_image', null));
            $bannerImage = json_encode($request->input('banner_image', null));
        }
        else{
            $bannerImage = $project->banner_image;
        }
    

        $request->merge(['brochure' => json_encode($request->input('brochure', []))]);
        $request->merge(['floor_plan' => json_encode($request->input('floor_plan', []))]);
        $request->merge(['payment_plan' => json_encode($request->input('payment_plan', []))]);
        $request->merge(['payment_plans' => json_encode($request->input('payment_plans', []))]);
        // $request->merge(['banner_image' => json_encode($request->input('banner_image', []))]);
        $request->merge(['banner_image' => $bannerImage]);
        $request->merge(['main_image' => $bannerImage]);


       
        $this->projectRepository->createOrUpdate($project);

        $project->features()->sync($request->input('features', []));

        event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));


        $post_to_pf = $request->post_to_property_finder;
     


        
        if($post_to_pf && $post_to_pf == 1){
              // Inject project_id context into PropertyFinderService
            $propertyFinder = app(PropertyFinderService::class);
            if($project->agent){
                $agentName = $project->agent->name;
                $reraPermit = $project->agent->rera_permit;
            }
            else{
                $agentName = null;
                $reraPermit = null;
            }
            
         
            if($reraPermit == null){
                DB::commit();
                 event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                 ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Updated Successfully But Listing Not Created And Published on PF due to empty Agent Rera License Number'));
            }
          
            if(empty($project->images) || $project->images == null){
                DB::commit();
                 event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                 return $response
                  ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Updated Successfully But Listing Not Created And Published on PF due to empty Project Images'));
            }
           
            if(empty($project->price_from) || $project->price_from == null){
                DB::commit();
                event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                 return $response
                  ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Updated Successfully But Listing Not Created And Published on PF due to empty Project Price'));
            }
             
            $LOCATIONID=$this->getLocationId($propertyFinder, $project);
           
            if($LOCATIONID == null || empty($LOCATIONID)){
                DB::commit();
                 event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                 ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Updated Successfully But Listing Not Created And Published on PF due to Invalid Location ID Fetched From PF API'));
            }
          
            if(empty($project->number_bathroom) || $project->number_bathroom == null){
                DB::commit();
                event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                 ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Updated Successfully But Listing Not Created And Published on PF due to empty Project Bathrooms'));
            }
               
            if(empty($project->name) || $project->name == null){
                DB::commit();
                 event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                 ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Updated Successfully But Listing Not Created And Published on PF due to empty Project Title/Name'));
            }
            if(empty($project->content) || $project->content == null){
                DB::commit();
                 event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                 ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Updated Successfully But Listing Not Created And Published on PF due to empty Project Content'));
            }
            if(empty($project->area_from) || $project->area_from == null){
                DB::commit();
                 event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                return $response
                         ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Updated Successfully But Listing Not Created And Published on PF due to empty Project Area/Size'));
            }
            
            if($project->investor){
                $investorName = $project->investor->name;
            }
            else{
                $investorName = null;
            }
            if($project->listing_id == null){          // NO LISTING ID CREATE CASE
                $publicProfile = $propertyFinder->getPublicProfile($project->id,$agentName);
                $publicProfileId = $publicProfile['data'][0]['publicProfile']['id'] ?? null;
                if($publicProfileId == null){
                    $publicProfileId = 310507;
                }
                if($publicProfileId){
                    $listingData = [
                        // 'publicProfileId' => $publicProfileId,
                        'assignedTo' => [
                            'id' => $publicProfileId,
                        ],
                        'createdBy' => [
                            'id' => $publicProfileId,
                        ],
                        'compliance' => [
                            'type' => 'rera',
                            'listingAdvertisementNumber' => $reraPermit,  //RERA Permit Number
                            'issuingClientLicenseNumber' => 'string', // Real Estate Company License Number	
                            'userConfirmedDataIsCorrect' => true
                        ],
                    
                        'type' => 'villa', // Enum: "compound" "whole-building" "factory" "land" "rest-house" "apartment" "shop" "warehouse" "chalet" "office-space" "full-floor" "villa" "farm" "show-room" "bulk-sale-unit" "restaurant" "roof" "half-floor" "twin-house" "cabin" "bulk-rent-unit" "ivilla" "co-working-space" "hotel-apartment" "retail" "duplex" "townhouse" "staff-accommodation" "medical-facility" "palace" "penthouse" "clinic" "cafeteria" "bungalow" "labor-camp" "business-center"
                    
                        'category' => 'residential',            //Enum: "residential" "commercial"
                        'furnishingType' => 'unfurnished',      //Enum: "unfurnished" "semi-furnished" "furnished"
                        "media" => [
                            "images"=> [
                              [
                                "original" => [
                                    "url"=> "https://example.com/uploads/villa1.jpg"
                                ],
                                "thumbnail" => [
                                    "url"=> "https://example.com/uploads/villa1.jpg"
                                ],
                              ],
                              [
                                "original" => [
                                    "url"=> "https://example.com/uploads/villa2.jpg"
                                ],
                                "thumbnail" => [
                                    "url"=> "https://example.com/uploads/villa2.jpg"
                                ],
                              ]
                            ]
                        ],
                        'price' => [
                            // 'type' => $project->purpose === 'Sale' ? 'sale' : 'yearly',
                            'type' => 'sale',
                            'amounts' => [
                                'sale' => (int)$project->price_from ?? 0,
                            ],
                        ],
                        'downPayment' => 0,  //When price.type = sale
                        'location' =>[
                            'id' => $LOCATIONID,
                        ],
                        'uaeEmirate' => strtolower($project->emirate ?? 'dubai'),
                        'reference' => $project->project_ref_number.time() ?? 'REF-' . $project->id . time(),
                        'bathrooms' => (string)($project->number_bathroom ?? "1"), //Required if type is not land or farm
                        'title' => [
                            'en' => $project->name ?? $project->name,
                            'ar' => ''
                        ],
                        'description' => [
                            'en' => clean($project->content ?? $project->content),
                            'ar' => ''
                        ],
                        'size' => (float)$project->area_from,
                    
                    ];
                    // Create listing on Property Finder
                    $createdListing = $propertyFinder->createListing($listingData,$project->id);
                }

                if(!empty($createdListing) && $createdListing != null){
                      // Optional: Publish immediately
                    if($createdListing['title'] == 'Bad Request' && $createdListing['type'] == 'SCHEMA_VALIDATION'){
                        DB::commit();
                        event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                        PFListing::create([
                            'project_id' => $project->id,
                            'status' => 0,
                            'request' => json_encode($listingData),
                            'response' => json_encode($createdListing),
                            'created_on_pf' => 0,
                            'published_on_pf' => 0,
                            'created_at' => now(),
                        ]);
                        return $response
                         ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Updated Successfully But Listing Not Created in Draft Mode in PF due to SCHEMA_VALIDATION. Check Logs'));
                        // DB::commit();
                    }
                    else if($createdListing['title'] == 'Unprocessable Entity' && $createdListing['type'] == 'BUSINESS_VALIDATION'){
                        DB::commit();
                         event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                        PFListing::create([
                            'project_id' => $project->id,
                            'status' => 0,
                            'request' => json_encode($listingData),
                            'response' => json_encode($createdListing),
                            'created_on_pf' => 0,
                            'published_on_pf' => 0,
                            'created_at' => now(),
                        ]);
                        return $response
                         ->setError()
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Updated Successfully But Listing Not Created in Draft Mode in PF due to BUSINESS_VALIDATION. Check Logs'));
                        // DB::commit();
                    }
                    else{
                    
                        if ($project) {
                            $project->listing_id = $createdListing['id'];
                            $project->listing_state = $createdListing['state']['stage'];
                            $project->listing_state_type = $createdListing['state']['type'];
                            if(isset($createdListing['state']['reasons']['en'])){
                                 $project->listing_state_reasons = $createdListing['state']['reasons']['en'];
                            }
                            $project->save();
                        }
                         
                        $published = $propertyFinder->publishListing($createdListing['id'],$project->id);
                      
                        if(isset($published['title']) == 'Bad Request' && isset($published['type']) == 'SCHEMA_VALIDATION'){
                         
                            DB::commit();
                            event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                            PFListing::create([
                                'project_id' => $project->id,
                                'status' => 0,
                                'request' => json_encode($listingData),
                                'response' => json_encode($published),
                                'created_on_pf' => 1,
                                'published_on_pf' => 0,
                                'created_at' => now(),
                            ]);
                            return $response
                             ->setError()
                            ->setPreviousUrl(route('project.index'))
                            ->setNextUrl(route('project.edit', $project->id))
                            ->setMessage(trans('Project Updated Successfully + Listing Also Created in Draft Mode in PF But Not Published in PF due to SCHEMA_VALIDATION. Check Logs'));
                         
                        }
                        else if(isset($published['title']) == 'Unprocessable Entity' && isset($published['type']) == 'BUSINESS_VALIDATION'){
                      
                            DB::commit();
                            event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                            PFListing::create([
                                'project_id' => $project->id,
                                'status' => 0,
                                'request' => json_encode($listingData),
                                'response' => json_encode($published),
                                'created_on_pf' => 1,
                                'published_on_pf' => 0,
                                'created_at' => now(),
                            ]);
                            return $response
                             ->setError()
                            ->setPreviousUrl(route('project.index'))
                            ->setNextUrl(route('project.edit', $project->id))
                            ->setMessage(trans('Project Updated Successfully + Listing Also Created in Draft Mode in PF But Not Published in PF due to BUSINESS_VALIDATION. Check Logs'));
                            
                        }
                        else if(isset($published['title']) == 'Conflict' && isset($published['type']) == 'CONFLICT'){
                            $checkData = [
                                'ids' => $createdListing['id'],
                            ];
                            $checkListing = $propertyFinder->searchListings($checkData,1,1,$project->id);
                            if(isset($checkListing['pagination'])){
                                if(!empty($checkListing['results'])){
                                    if ($project) {
                                        $project->listing_id = $checkListing['results'][0]['id'];
                                        $project->listing_state =  $checkListing['results'][0]['state']['stage'];
                                        $project->listing_state_type =  $checkListing['results'][0]['state']['type'];
                                        if(isset($checkListing['results'][0]['state']['reasons']['en'])){
                                             $project->listing_state_reasons =  $checkListing['results'][0]['state']['reasons']['en'];
                                        }
                                        $project->save();
                                    }
                                }    
                            }
                            DB::commit();
                             event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                             PFListing::create([
                                'project_id' => $project->id,
                                'status' => 0,
                                'request' => json_encode($listingData),
                                'response' => json_encode($published),
                                'created_on_pf' => 1,
                                'published_on_pf' => 0,
                                'created_at' => now(),
                            ]);
                            return $response
                             ->setError()
                            ->setPreviousUrl(route('project.index'))
                            ->setNextUrl(route('project.edit', $project->id))
                            ->setMessage(trans('Project Updated Successfully + Listing Also Created in Draft Mode in PF But Not Published in PF due to CONFLICT. '.$published['detail']));
                          
                        }
                        else{
                            if ($project) {
                                $project->listing_id = $published['id'];
                                $project->listing_state = $published['state']['stage'];
                                $project->listing_state_type = $published['state']['type'];
                                if(isset($published['state']['reasons']['en'])){
                                     $project->listing_state_reasons = $published['state']['reasons']['en'];
                                }
                                $project->save();
                            }
                            DB::commit();
                            event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                            PFListing::create([
                                'project_id' => $project->id,
                                'status' => 1,
                                'request' => json_encode($listingData),
                                'response' => json_encode($published),
                                'created_on_pf' => 1,
                                'published_on_pf' => 1,
                                'created_at' => now(),
                            ]);
                            return $response
                            ->setPreviousUrl(route('project.index'))
                            ->setNextUrl(route('project.edit', $project->id))
                            ->setMessage(trans('Project Updated Successfully + Listing Also Created in Draft Mode in PF + Published in PF Successfully.'));
                           
                        }
                        DB::commit();
                    }
                    
                }
                else{
                    DB::commit();
                    event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                    PFListing::create([
                        'project_id' => $project->id,
                        'status' => 0,
                        'request' => json_encode($listingData),
                        'response' => null,
                        'created_on_pf' => 0,
                        'published_on_pf' => 0,
                        'created_at' => now(),
                    ]);
                    return $response
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Project Created Successfully But Listing Not Created in Draft Mode in PF. Check Logs'));
                }

            }
            else if($project->listing_id != null && $project->listing_state == 'draft' && $project->listing_state_type == 'draft'){ // EDIT CASE
                
                $published = $propertyFinder->publishListing($project->listing_id,$project->id);
                if(isset($published['title']) == 'Bad Request' && isset($published['type']) == 'SCHEMA_VALIDATION'){
                    DB::commit();
                    event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                    PFListing::create([
                        'project_id' => $project->id,
                        'status' => 0,
                        'request' => null,
                        'response' => json_encode($published),
                        'created_on_pf' => 1,
                        'published_on_pf' => 0,
                        'created_at' => now(),
                    ]);
                    return $response
                    ->setError()
                    ->setPreviousUrl(route('project.index'))
                    ->setNextUrl(route('project.edit', $project->id))
                    ->setMessage(trans('Project Updated Successfully + Listing Also Created in Draft Mode in PF But Not Published in PF due to SCHEMA_VALIDATION. Check Logs'));
                 
                }
                else if(isset($published['title']) == 'Unprocessable Entity' && isset($published['type']) == 'BUSINESS_VALIDATION'){
                    DB::commit();
                    event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                    PFListing::create([
                        'project_id' => $project->id,
                        'status' => 0,
                        'request' => null,
                        'response' => json_encode($published),
                        'created_on_pf' => 1,
                        'published_on_pf' => 0,
                        'created_at' => now(),
                    ]);
                    return $response
                    ->setError()
                    ->setPreviousUrl(route('project.index'))
                    ->setNextUrl(route('project.edit', $project->id))
                    ->setMessage(trans('Project Updated Successfully + Listing Also Created in Draft Mode in PF But Not Published in PF due to BUSINESS_VALIDATION. Check Logs'));
                    
                }
                else if(isset($published['title']) == 'Conflict' && isset($published['type']) == 'CONFLICT'){
                    $checkData = [
                        'ids' => $project->listing_id,
                    ];
                    $checkListing = $propertyFinder->searchListings($checkData,1,1,$project->id);
                    if(isset($checkListing['pagination'])){
                        if(!empty($checkListing['results'])){
                            if ($project) {
                                $project->listing_id = $checkListing['results'][0]['id'];
                                $project->listing_state =  $checkListing['results'][0]['state']['stage'];
                                $project->listing_state_type =  $checkListing['results'][0]['state']['type'];
                                if(isset($checkListing['results'][0]['state']['reasons']['en'])){
                                     $project->listing_state_reasons =  $checkListing['results'][0]['state']['reasons']['en'];
                                }
                                $project->save();
                            }
                        }    
                    }
                    DB::commit();
                    event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                    PFListing::create([
                        'project_id' => $project->id,
                        'status' => 0,
                        'request' => null,
                        'response' => json_encode($published),
                        'created_on_pf' => 1,
                        'published_on_pf' => 0,
                        'created_at' => now(),
                    ]);
                    return $response
                    ->setError()
                    ->setPreviousUrl(route('project.index'))
                    ->setNextUrl(route('project.edit', $project->id))
                    ->setMessage(trans('Project Updated Successfully + Listing Also Created in Draft Mode in PF But Not Published in PF due to CONFLICT. '.$published['detail']));
                  
                }
                else{
                    if ($project) {
                        $project->listing_id = $published['id'];
                        $project->listing_state = $published['state']['stage'];
                        $project->listing_state_type = $published['state']['type'];
                        if(isset($published['state']['reasons']['en'])){
                             $project->listing_state_reasons = $published['state']['reasons']['en'];
                        }
                        $project->save();
                    }
                    DB::commit();
                    event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
                    PFListing::create([
                        'project_id' => $project->id,
                        'status' => 1,
                        'request' => null,
                        'response' => json_encode($published),
                        'created_on_pf' => 1,
                        'published_on_pf' => 1,
                        'created_at' => now(),
                    ]);
                    return $response
                    ->setPreviousUrl(route('project.index'))
                    ->setNextUrl(route('project.edit', $project->id))
                    ->setMessage(trans('Project Updated Successfully + Listing Also Created in Draft Mode in PF + Published in PF Successfully.'));
                }
                DB::commit();
            }
             
        }
        else{
           
            //  UsersActivityLog::create([
            //     'action'         => 'update_project',
            //     'reference_name' => $project->name,
            //     'reference_url'  => route('project.edit', $project->id),
            // ]);
                DB::commit();
               event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
            return $response
                ->setPreviousUrl(route('project.index'))
                ->setMessage(trans('core/base::notices.update_success_message'));
        }
        
      
      
    }





    protected function formatAmenities($amenities): array
    {
       $mapped = [];
       $amenityMap = [
           'swimming_pool' => 'pool',
           'gym' => 'gym',
           'parking' => 'parking',
           'security' => 'security',
           // Add more mappings based on PF allowed values
       ];

       foreach ((array)$amenities as $amenity) {
           $key = is_string($amenity) ? $amenity : ($amenity['name'] ?? null);
           if ($key && isset($amenityMap[$key])) {
               $mapped[] = $amenityMap[$key];
           }
       }
     
       return array_unique($mapped);
    }


    protected function formatImages($imagesJson): array
    {
        if(is_string($imagesJson)){
            $images = json_decode($imagesJson, true);
        }
        else{
            $images = $imagesJson;
        }

        if (!is_array($images)) return [];

        $formatted = [];
        foreach ($images as $img) {
          
            $url = $img['url'] ?? $img;
            if ($url) {
                $url = get_image_url($url);
                $formatted[] = [
                    'original' => ['url' => $url],
                    'thumbnail' => ['url' => $url]
                ];
            }
        }

      
        return $formatted;
    }

    protected function getLocationId($propertyFinder, $project): ?int
    {
        if($project->dubaiLocation){
              $locationName = $project->dubaiLocation->community ?? 'Dubai';
        }
        else{
             $locationName = $project->location ?? 'Dubai';
        }   
      
     
        try {
         
            $locations = $propertyFinder->searchLocations($locationName);
           
            // Try to match exact or fallback
            foreach ($locations['data'] ?? [] as $loc) {
                if (stripos($loc['name'], $locationName) !== false) {
                    return $loc['id'];
                }
            }

           
            return $locations['data'][0]['id'] ?? null;
        } catch (\Exception $e) {
            \Log::warning("Location not found on PF: {$locationName}");
            return null;
        }
    }


    /**
     * @param $id
     * @param Request $request
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function edit($id, Request $request, FormBuilder $formBuilder)
    {
        $getProject = Project::where('id',$id)->first();
        // dd($getProject->new_content);
        $project = $this->projectRepository->findOrFail($id);
      
        page_title()->setTitle(trans('plugins/real-estate::project.edit') . ' "' . $project->name . '"');

        event(new BeforeEditContentEvent($request, $project));

     
        return $formBuilder->create(ProjectForm::class, ['model' => $project])->renderForm();
    }

    /**
     * @param ProjectRequest $request
     * @param int $id
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
   

    /**
     * @param Request $request
     * @param int $id
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
    public function destroy($id, Request $request, BaseHttpResponse $response)
    {
        try {
            $project = $this->projectRepository->findOrFail($id);
            $this->projectRepository->delete($project);

            event(new DeletedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));

            return $response->setMessage(trans('core/base::notices.delete_success_message'));
        } catch (Exception $exception) {
            return $response
                ->setError()
                ->setMessage(trans('core/base::notices.cannot_delete'));
        }
    }

    /**
     * @param Request $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     * @throws Exception
     */
    public function deletes(Request $request, BaseHttpResponse $response)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return $response
                ->setError()
                ->setMessage(trans('core/base::notices.no_select'));
        }

        foreach ($ids as $id) {
            $project = $this->projectRepository->findOrFail($id);
            $this->projectRepository->delete($project);

            event(new DeletedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
        }

        return $response->setMessage(trans('core/base::notices.delete_success_message'));
    }
}
