<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Illuminate\Queue\SerializesModels;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Models\Categories;
use Botble\RealEstate\Models\PropertyCategories;
use Botble\RealEstate\Models\Feature;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Botble\RealEstate\Models\Investor;
use Botble\Dashboard\Http\Controllers\DashboardController;
use Botble\Base\Events\CreatedContentEvent;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Illuminate\Support\Facades\Log;
use File;

class ProcessPropertyImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $row;
    protected $isEdit = 0;
    protected $propertyRepository;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $row)
    {
        $this->row = $row;
    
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
                return;
            }

            if (!isset($this->row['property_title'])) {
                return;
            }
            $this->propertyRepository = app(PropertyInterface::class);
            // $property = $this->propertyRepository->findOrFail($id, ['features', 'author']);
            $property = Property::where('name',$this->row['property_title'])->first();
            if($property == null){
                $property = app(PropertyInterface::class)->getModel();
                $this->isEdit = 0;
            }
            else{
                $this->isEdit = 1;
            }    
            $dubaiLocationId = null;
            $categoryIds = [];

            $imageFolderName = $this->row['images'];
            $propertyFolderName = $this->row['folder'];

            $property->company = $this->row['developer_name'];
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
            // $property->agent_id = 3;
            $property->agent_id = 390;
            $property->investor_id = $investorID;

            $property->Community = $this->row['location'];
            $property->location = $this->row['location'];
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
            $property->dubai_location_id = $dubaiLocationId;

            $property->currency_id = 1;
            $property->city_id = 1;

            $property->title = $this->row['property_title'];
            $property->name = $this->row['property_title'];
            $property->subcommunity = $this->row['property_title'];
            $property->unit_number = '012';

            // Handle categories
            $category = $this->row['property_type'];
            if ($category) {
                $categories = explode(',', $category);
                foreach ($categories as $keyCat => $cat) {
                    $cat = trim($cat);
                    $checkCat = Categories::where("name", $cat)->first();

                    if ($checkCat) {
                        if ($keyCat == 0) {
                            $property->category_id = $checkCat->id;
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
                            $property->category_id = $addCat->id;
                        }
                        $categoryIds[] = $addCat->id;
                    }
                }
            }

            $property->purpose = 'Sale';
            $property->status = 'selling';
            $property->completion_status = 'off_plan';

            // Handle banner image
            $images_array = [];
            $Banner_Image = $this->row['banner_image'];
            if ($Banner_Image && $Banner_Image != 'N/A') {
                $destinationpath = public_path() . "/storage/properties/";
                $dp = public_path() . "/storage/properties/" . $propertyFolderName . "/$imageFolderName/image";
                $fe = false;
                if (file_exists($dp . ".jpg")) {
                    $dp = $dp . ".jpg";
                    $outputPath = "properties/" . $propertyFolderName . "/" . $imageFolderName . "/image.jpg";
                    $uploadedPath = "storage/properties/" . $propertyFolderName . "/" . $imageFolderName . "/image.jpg";
                    $fe = true;
                } elseif (file_exists($dp . ".jpeg")) {
                    $dp = $dp . ".jpeg";
                    $outputPath = "properties/" . $propertyFolderName . "/" . $imageFolderName . "/image.jpeg";
                    $uploadedPath = "storage/properties/" . $propertyFolderName . "/" . $imageFolderName . "/image.jpeg";
                    $fe = true;
                } elseif (file_exists($dp . ".png")) {
                    $dp = $dp . ".png";
                    $outputPath = "properties/" . $propertyFolderName . "/" . $imageFolderName . "/image.png";
                    $uploadedPath = "storage/properties/" . $propertyFolderName . "/" . $imageFolderName . "/image.png";
                    $fe = true;
                }
                if ($fe) {
                    $picture = $outputPath;
                    $images_array[] = $picture;
                    $property->default_image = $picture;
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
                $property->price = $starting_price;
                $property->starting_price = $starting_price;
            }

            $property->per_sqft = $this->row['price_per_sqft'];
            $property->square = is_numeric($this->row['area_from']) ? $this->row['area_from'] : 0;
            $property->area_from = $this->row['area_from'];

            $property->bedroom_option = $this->row['bedroom_option'];
            $property->dld_waiver = $this->row['dld_waiver'] ?? null;
            $property->service_fee_waiver = $this->row['service_fee_waiver'] ?? null;

            $property->completion_date = $this->row['completion_date'];
            $property->description = $this->row['description'];
            $property->content = $this->row['description'];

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
            $multiImagesFolder = "properties/{$propertyFolderName}/images";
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
                Log::warning("Image folder does not exist for property {$propertyFolderName}: {$multiImagesFolder}");
            }

            $property->images = empty($combinedImages) ? json_encode([]) : json_encode(array_values($combinedImages));

            $property->installments = $this->row['total_installments'];
            $property->installment_details = $this->row['installment_details'];
            $property->milestones = $this->row['milestone'];
            $property->milestones_due = $this->row['milestone_due_on'];
            $property->milestone_payments = $this->row['milestone_payment'];

            // Handle floor plans
            $fps = [];
            $fp = $this->row['floor_plans'];
            if ($fp && $fp != 'N/A') {
                $fp1 = explode(',', $fp);
                foreach ($fp1 as $fp1Value) {
                    $fp1Value = trim($fp1Value);
                    $dp = public_path() . "/storage/properties/" . $propertyFolderName . "/$fp1Value";
                    if (file_exists($dp)) {
                        $fps[] = "properties/" . $propertyFolderName . "/" . $fp1Value;
                    }
                }
            }
            if (!empty($fps)) {
                $property->floor_plans = json_encode($fps);
            }

            // Handle brochures
            $brs = [];
            $br = $this->row['brochures'];
            if ($br && $br != 'N/A') {
                $br1 = explode(',', $br);
                foreach ($br1 as $br1Value) {
                    $br1Value = trim($br1Value);
                    $dp = public_path() . "/storage/properties/" . $propertyFolderName . "/$br1Value";
                    if (file_exists($dp)) {
                        $brs[] = "properties/" . $propertyFolderName . "/" . $br1Value;
                    }
                }
            }
            if (!empty($brs)) {
                $property->brochures = json_encode($brs);
            }

            $property->payment_plans = $this->row['payment_plans'];
            $property->video = $this->row['video'];

            // Handle latitude and longitude
            $latLong = $this->row['longitude'];
            if ($latLong) {
                $latLongArray = explode(',', $latLong);
                if (!empty($latLongArray)) {
                    $property->lat = trim($latLongArray[0]);
                    $property->long = trim($latLongArray[1]);
                }
            }

            $property->never_expired = 1;
            if (empty($images_array) || empty($property->price)) {
                $property->moderation_status = 'pending';
            } else {
                $property->moderation_status = 'approved';
                $pref = Property::whereRaw("Property_Ref_No LIKE 'AS-S-%'")->max('Property_Ref_No');
                $property->Property_Ref_No = $pref ? ++$pref : 'AS-S-0001';
            }

            $property->xml_feed = 0;
            $property->generic_feed = 0;
            $property->living_type = 'residential';

            // Save property
            $request = new PropertyRequest();
            app(PropertyInterface::class)->createOrUpdate($property);
        
            if($this->isEdit == 1){
                event(new UpdatedContentEvent(PROPERTY_MODULE_SCREEN_NAME, $request, $property));
            }
            else{
                event(new CreatedContentEvent(PROPERTY_MODULE_SCREEN_NAME, $request, $property));
            }
          

            // Insert language meta
            DB::table('language_meta')->insert([
                'reference_id' => $property->id,
                'lang_meta_code' => 'en_US',
                'reference_type' => 'Botble\RealEstate\Models\Property',
                'lang_meta_origin' => 'df1db3ffb99b7de92e9aae1da37da0a4',
            ]);

            // Handle property categories
            if (!empty($categoryIds)) {
                PropertyCategories::where('property_id', $property->id)->delete();
                foreach ($categoryIds as $categoryId) {
                    DB::table('re_property_categories')->insert([
                        'property_id' => $property->id,
                        'category_id' => $categoryId,
                        'created_at' => Carbon::now(),
                    ]);
                }
            }

            // Handle property features
            if (!empty($amids)) {
                foreach ($amids as $am) {
                    DB::table('re_property_features')->insert([
                        'property_id' => $property->id,
                        'feature_id' => $am,
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to process property import: ' . $e->getMessage());
            // Optionally, rethrow to mark job as failed
            throw $e;
        }
    }
}
