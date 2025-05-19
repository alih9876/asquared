<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\Investor;
use Botble\RealEstate\Imports\InvestorImport;
use Botble\RealEstate\Imports\ProjectImport;
use Botble\RealEstate\Models\DubaiLocations;
use Google_Client;
use Google_Service_Docs;
use Botble\RealEstate\Models\Categories;
use Botble\RealEstate\Models\PropertyCategories;
use Botble\RealEstate\Models\ProjectCategories;
use Botble\RealEstate\Models\Feature;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Botble\Dashboard\Http\Controllers\DashboardController;
use Botble\Base\Events\CreatedContentEvent;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Botble\RealEstate\Http\Requests\ProjectRequest;
use Illuminate\Support\Facades\Log;
use File;

class ProcessProjectImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $row;
    protected $importId;
    protected $isEdit = 0;
    protected $projectRepository;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $row, string $importId)
    {
        $this->row = $row;
        $this->importId = $importId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */


   



    public function handle()
    {
       
        try {
            // Skip if developer_name is not set
            if (!isset($this->row['developer_name'])) {
                ProjectImport::incrementCounter($this->importId, 'rejected');
                return;
            }

            if (!isset($this->row['property_title'])) {
                ProjectImport::incrementCounter($this->importId, 'rejected');
                return;
            }
            $this->projectRepository = app(ProjectInterface::class);
            $project = Project::where('name',$this->row['property_title'])->first();
            if($project == null){
                $project = app(ProjectInterface::class)->getModel();
                $this->isEdit = 0;
            }
            else{
                $this->isEdit = 1;
            }    

            $dubaiLocationId = null;
            $categoryIds = [];

            $imageFolderName = $this->row['images'];
            $projectFolderName = $this->row['folder'];

            $developer = $this->row['developer_name'];
            $checkInvestor = Investor::where('name',  $developer)->first();
            if ($checkInvestor == null) {
                $addInvestor = new Investor;
                $addInvestor->name =  $developer;
                $addInvestor->status = 'published';
                $addInvestor->created_at = Carbon::now();
                $addInvestor->save();
                $investorID = $addInvestor->id;
            }
            else{
                $investorID = $checkInvestor->id;
            }
            $sr_no = $this->row['srno'];
            // $project->agent_id = 3;
            $project->agent_id = 390;
            $project->investor_id = $investorID;

            $project->location = $this->row['location'];
            $checkLocation = DubaiLocations::where('city', $this->row['location'])->first();

            if ($checkLocation == null) {
                $addLocation = new DubaiLocations;
                $addLocation->city = $this->row['location'];
                $addLocation->community = $this->row['location'];
                $addLocation->save();
                $dubaiLocationId = $addLocation->id;
            } else {
                $dubaiLocationId = $checkLocation->id;
            }
            $project->dubai_location_id = $dubaiLocationId;

            $project->currency_id = 1;
            $project->city_id = 1;

            $project->name = $this->row['property_title'];
            // $project->unit_number = '012';

            // Handle categories
            $category = $this->row['property_type'];
            if ($category) {
                $categories = explode(',', $category);
                foreach ($categories as $keyCat => $cat) {
                    $cat = trim($cat);
                    $checkCat = Categories::where("name", $cat)->first();

                    if ($checkCat) {
                        if ($keyCat == 0) {
                            $project->category_id = $checkCat->id;
                        }
                        $categoryIds[] = $checkCat->id;
                    } else {
                        DB::beginTransaction();
                        $addCat = new Categories;
                        $addCat->name = $cat;
                        $addCat->status = 'published';
                        $addCat->p_type = json_encode(["rent", "buy", "commercial-rent", "commercial-buy"]);
                        $addCat->save();
                        DB::commit();

                        DB::table('language_meta')->insert([
                            'reference_id' => $addCat->id,
                            'lang_meta_code' => 'en_US',
                            'reference_type' => 'Botble\RealEstate\Models\Category',
                            'lang_meta_origin' => 'df1db3ffb99b7de92e9aae1da37da0a4',
                        ]);

                        if ($keyCat == 0) {
                            $project->category_id = $addCat->id;
                        }
                        $categoryIds[] = $addCat->id;
                    }
                }
            }

            $project->status = 'selling';
            $project->completion_status = 'off_plan';

            // Handle banner image
            $images_array = [];
            $Banner_Image = $this->row['banner_image'];
            if ($Banner_Image && $Banner_Image != 'N/A') {
                $destinationpath = public_path() . "/storage/projects/";
                $dp = public_path() . "/storage/projects/" . $projectFolderName . "/$imageFolderName/image";
                $fe = false;
                if (file_exists($dp . ".jpg")) {
                    $dp = $dp . ".jpg";
                    $outputPath = "projects/" . $projectFolderName . "/" . $imageFolderName . "/image.jpg";
                    $uploadedPath = "storage/projects/" . $projectFolderName . "/" . $imageFolderName . "/image.jpg";
                    $fe = true;
                } elseif (file_exists($dp . ".jpeg")) {
                    $dp = $dp . ".jpeg";
                    $outputPath = "projects/" . $projectFolderName . "/" . $imageFolderName . "/image.jpeg";
                    $uploadedPath = "storage/projects/" . $projectFolderName . "/" . $imageFolderName . "/image.jpeg";
                    $fe = true;
                } elseif (file_exists($dp . ".png")) {
                    $dp = $dp . ".png";
                    $outputPath = "projects/" . $projectFolderName . "/" . $imageFolderName . "/image.png";
                    $uploadedPath = "storage/projects/" . $projectFolderName . "/" . $imageFolderName . "/image.png";
                    $fe = true;
                }
                if ($fe) {
                    $picture = $outputPath;
                    $images_array[] = $picture;
                    $project->main_image = $picture;
                    $project->banner_image = $picture;
                    $uploaded = $uploadedPath;
                    $new_image_path = $uploadedPath;
                    $wtrmk = public_path('storage/') . 'color-logo-wm.png';

                    try {
                        DashboardController::add_watermark_to_image($uploaded, $wtrmk, $new_image_path);
                    } catch (\Exception $ex) {
                        Log::error('Failed to add watermark: ' . $ex->getMessage());
                    }
                }
            }

            // Handle price
            $starting_price = str_replace([",", "AED", " "], "", $this->row['starting_price']);
            if (is_numeric($starting_price)) {
                $project->price_from = $starting_price;
                // $project->starting_price = $starting_price;
            }

            // $project->per_sqft = $this->row['price_per_sqft'];
            // $project->square = is_numeric($this->row['area_from']) ? $this->row['area_from'] : 0;
            $project->area_from = $this->row['area_from'];

            $project->bedroom_option = $this->row['bedroom_option'];
            // $project->dld_waiver = $this->row['dld_waiver'] ?? null;
            // $project->service_fee_waiver = $this->row['service_fee_waiver'] ?? null;

            $project->date_finish = $this->row['completion_date'];
            // $project->description = $this->row['description'];
            $project->content = $this->row['description'];

            // Handle amenities
            $Amenities = $this->row['amenities'];
            $am_list = explode(",", $Amenities);
            if (!is_array($am_list) || count($am_list) == 1) {
                $am_list = preg_split('/(?=[A-Z])/', $Amenities);
            }

            $amids = [];
            foreach ($am_list as $am) {
                $am = trim($am);
                if (!empty($am)) {
                    $amen = Feature::where('name', $am)->first();
                    if (!$amen) {
                        $feat = new Feature();
                        $feat->name = $am;
                        $feat->save();
                        $amids[] = $feat->id;
                    } else {
                        $amids[] = $amen->id;
                    }
                }
            }

            // Handle multiple images
            $multiImagesFolder = "projects/{$projectFolderName}/images";
            $combinedImages = $images_array;

            if (Storage::disk('public')->exists($multiImagesFolder)) {
                $multiImageFiles = Storage::disk('public')->files($multiImagesFolder);
                $multiImagePaths = array_filter($multiImageFiles, function ($file) {
                    $filename = basename($file);
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                    // $excludedFiles = ['image.jpg', 'image.png', 'image.jpeg'];
                    $excludedFiles = ['image.jpg', 'image.png', 'image.jpeg', 'image-150x150.jpg', 'image-180x180.jpg', 'image-225.jpg', 'image-250.jpg', 'image-261.jpg'];
                    return in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), $allowedExtensions)
                        && !in_array($filename, $excludedFiles);
                });
                $combinedImages = array_unique(array_merge($images_array, $multiImagePaths));
            } else {
                Log::warning("Image folder does not exist for project {$projectFolderName}: {$multiImagesFolder}");
            }

            $project->images = empty($combinedImages) ? json_encode([]) : json_encode(array_values($combinedImages));

            $project->installments = $this->row['total_installments'];
            $project->installment_details = $this->row['installment_details'];
            // $project->milestones = $this->row['milestone'];
            // $project->milestones_due = $this->row['milestone_due_on'];
            // $project->milestone_payments = $this->row['milestone_payment'];

            //Handle floor plans
            $fps = [];
            $fp = $this->row['floor_plans'];
            if ($fp && $fp != 'N/A') {
                $fp1 = explode(',', $fp);
                foreach ($fp1 as $fp1Value) {
                    $fp1Value = trim($fp1Value);
                    $dp = public_path() . "/storage/projects/" . $projectFolderName . "/$fp1Value";
                    if (file_exists($dp)) {
                        $fps[] = "projects/" . $projectFolderName . "/" . $fp1Value;
                    }
                }
            }
            if (!empty($fps)) {
                $project->floor_plan = json_encode($fps);
            }

            // Handle brochures
            $brs = [];
            $br = $this->row['brochures'];
            if ($br && $br != 'N/A') {
                $br1 = explode(',', $br);
                foreach ($br1 as $br1Value) {
                    $br1Value = trim($br1Value);
                    $dp = public_path() . "/storage/projects/" . $projectFolderName . "/$br1Value";
                    if (file_exists($dp)) {
                        $brs[] = "projects/" . $projectFolderName . "/" . $br1Value;
                    }
                }
            }
            if (!empty($brs)) {
                $project->brochure = json_encode($brs);
            }

            $project->payment_plans = $this->row['payment_plans'];
            $project->video = $this->row['video'];

            //Handle latitude and longitude
            $latLong = $this->row['longitude'];
            if ($latLong) {
                $latLongArray = explode(',', $latLong);
                if (!empty($latLongArray)) {
                    $project->lat = trim($latLongArray[0]);
                    $project->long = trim($latLongArray[1]);
                }
            }

            // $project->never_expired = 1;
            // if (empty($images_array) || empty($project->price)) {
            //     $project->moderation_status = 'pending';
            // } else {
            //     $project->moderation_status = 'approved';
            //     $pref = Property::whereRaw("Property_Ref_No LIKE 'AS-S-%'")->max('Property_Ref_No');
            //     $project->Property_Ref_No = $pref ? ++$pref : 'AS-S-0001';
            // }

            $pref = Project::whereRaw("project_ref_number LIKE 'AS-S-%'")->max('project_ref_number');
            $project->project_ref_number = $pref ? ++$pref : 'AS-S-0001';

            $project->xml_feed = 0;
            $project->generic_feed = 0;
            // $project->living_type = 'residential';

            // Save property
            $request = new ProjectRequest();
            app(ProjectInterface::class)->createOrUpdate($project);

            if($this->isEdit == 1){
                ProjectImport::incrementCounter($this->importId, 'updated');
                event(new UpdatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
            }
            else{
                ProjectImport::incrementCounter($this->importId, 'inserted');
                event(new CreatedContentEvent(PROJECT_MODULE_SCREEN_NAME, $request, $project));
            }
    

            // Insert language meta
            DB::table('language_meta')->insert([
                'reference_id' => $project->id,
                'lang_meta_code' => 'en_US',
                'reference_type' => 'Botble\RealEstate\Models\Property',
                'lang_meta_origin' => 'df1db3ffb99b7de92e9aae1da37da0a4',
            ]);

            // Handle property categories
            if (!empty($categoryIds)) {
                ProjectCategories::where('project_id', $project->id)->delete();
                foreach ($categoryIds as $categoryId) {
                    DB::table('re_project_categories')->insert([
                        'project_id' => $project->id,
                        'category_id' => $categoryId,
                        'created_at' => Carbon::now(),
                    ]);
                }
            }

            // Handle property features
            if (!empty($amids)) {
                foreach ($amids as $am) {
                    DB::table('re_project_features')->insert([
                        'project_id' => $project->id,
                        'feature_id' => $am,
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to process project import: ' . $e->getMessage());
            ProjectImport::incrementCounter($this->importId, 'rejected');
            throw $e;
        }


    }
}
