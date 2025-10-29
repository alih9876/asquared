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
        // $project = Project::where('id',268)->first();
        $post_to_pf = $request->post_to_property_finder;
        if($post_to_pf){
              // Inject project_id context into PropertyFinderService
            $propertyFinder = app(PropertyFinderService::class);
            $publicProfile = $propertyFinder->getPublicProfile($project->id);
            $publicProfileId = $publicProfile['data'][0]['publicProfile']['id'] ?? null;
            if($publicProfileId){
                 
                // Get location ID for Dubai Marina
                // $locations = $this->propertyFinder->searchLocations('Dubai Marina');
                // $locationId = $locations['data'][0]['id'] ?? null;
                // Map your project data to Property Finder listing format
                     
                $listingData = [
                    'publicProfileId' => $publicProfileId,
                    'type' => $project->property_type ?? 'Villa', // e.g., Apartment, Villa, Compound
                    // 'category' => lcfirst($project->living_type) ?? 'residential',
                    'category' => 'residential',
                    'price' => [
                        'type' => $project->purpose === 'Sale' ? 'sale' : 'yearly',
                        'amounts' => [
                            'sale' => $project->price ?? 0,
                        ],
                    ],
                    'size' => (float)$project->area_size,
                    'rooms' => (int)($project->bedrooms ?? 0),
                    'bathrooms' => (int)($project->bathrooms ?? 1),
                    'title' => [
                        'en' => $project->name_en ?? $project->name,
                        'ar' => $project->name_ar ?? ''
                    ],
                    'description' => [
                        'en' => clean($project->description_en ?? $project->description),
                        'ar' => clean($project->description_ar ?? '')
                    ],
                    'developer' => $project->developer_name ?? 'Unknown Developer',
                    'locationId' => $this->getLocationId($propertyFinder, $project), // Implement below
                    'compliance' => [
                        'type' => 'rera',
                        'issuingClientLicenseNumber' => env('RERA_LICENSE_NUMBER'), // From .env
                        'userConfirmedDataIsCorrect' => true
                    ],
                    'amenities' => $this->formatAmenities($project->amenities ?? []),
                    'media' => [
                        'images' => $this->formatImages($project->images) // Parse and format
                    ],
                    'reference' => $project->reference_no ?? 'REF-' . $project->id,
                    'uaeEmirate' => strtolower($project->emirate ?? 'dubai'),
                    'project' => [
                        'id' => $project->id,
                        'name' => $project->name_en,
                        'developerName' => $project->developer_name
                    ]
                ];
              
                  
                // Create listing on Property Finder
                $createdListing = $propertyFinder->createListing($listingData);
              
            

                if(!empty($createdListing) && $createdListing != null){
                      // Optional: Publish immediately
                    $published = $propertyFinder->publishListing($createdListing['id']);
                    DB::commit();
                }
                else{
                    DB::rollBack();
                    return $response
                        ->setPreviousUrl(route('project.index'))
                        ->setNextUrl(route('project.edit', $project->id))
                        ->setMessage(trans('Listing Not Created in PF Check Logs'));
                }
            
               
                // return response()->json([
                //     'message' => 'Project successfully synced with Property Finder',
                //     'project_id' => $project->id,
                //     'pf_listing_id' => $createdListing['id'],
                //     'listing' => $createdListing
                // ], 201);

            }
            // if (!$publicProfileId) {
            //     return response()->json(['error' => 'No public profile found'], 400);
            // }
             
        }
     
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

            DB::commit();
        }

        event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
        // UsersActivityLog::create([
        //     'action'         => 'create_project',
        //     'reference_name' => $project->name,
        //     'reference_url'  => route('project.create'),
        // ]);

        return $response
            ->setPreviousUrl(route('project.index'))
            ->setNextUrl(route('project.edit', $project->id))
            ->setMessage(trans('core/base::notices.create_success_message'));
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
        $locationName = $project->location ?? 'Dubai';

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
    public function update(ProjectRequest $request, $id, BaseHttpResponse $response)
    {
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


       ;
        $this->projectRepository->createOrUpdate($project);

        $project->features()->sync($request->input('features', []));

        event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));

      
        //  UsersActivityLog::create([
        //     'action'         => 'update_project',
        //     'reference_name' => $project->name,
        //     'reference_url'  => route('project.edit', $project->id),
        // ]);
      
        return $response
            ->setPreviousUrl(route('project.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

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
