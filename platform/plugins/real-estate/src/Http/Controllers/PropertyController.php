<?php

namespace Botble\RealEstate\Http\Controllers;

use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Forms\FormBuilder;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\RealEstate\Models\UsersActivityLog;
use Botble\RealEstate\Forms\PropertyForm;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Botble\RealEstate\Http\Requests\FeatureRequest;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Repositories\Interfaces\FeatureInterface;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Botble\RealEstate\Tables\PropertyTable;
use Botble\Vendor\Models\Vendor;
use Exception;
use Response;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\JsonResponse;
use Botble\RealEstate\Models\Agent;
use Botble\RealEstate\Models\Category;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Models\Feature;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image as Image;
use Illuminate\View\View;
use Botble\Media\Services\ThumbnailService;
use Botble\Media\Repositories\Interfaces\MediaFileInterface;
use RvMedia;
use Throwable;
use Storage;

class PropertyController extends BaseController
{
    /**
     * @var PropertyInterface $propertyRepository
     */
    protected $propertyRepository;

    /**
     * @var ProjectInterface
     */
    protected $projectRepository;

    /**
     * @var FeatureInterface
     */
    protected $featureRepository;

    /**
     * PropertyController constructor.
     * @param PropertyInterface $propertyRepository
     * @param ProjectInterface $projectRepository
     * @param FeatureInterface $featureRepository
     */
    public function __construct(
        PropertyInterface $propertyRepository,
        ProjectInterface $projectRepository,
        FeatureInterface $featureRepository,
        MediaFileInterface $fileRepository
    ) {
        $this->propertyRepository = $propertyRepository;
        $this->projectRepository = $projectRepository;
        $this->featureRepository = $featureRepository;
        $this->fileRepository = $fileRepository;
    }

    /**
     * @param PropertyTable $dataTable
     * @return JsonResponse|View
     * @throws Throwable
     */
    public function index(PropertyTable $dataTable)
    {
        page_title()->setTitle(trans('plugins/real-estate::property.name'));

        return $dataTable->renderTable();
    }

    public function import_xml(){
             // Store Data from Feed
        $request = new PropertyRequest();
        $property = $this->propertyRepository->getModel();
        $pc =0;
        $response = new BaseHttpResponse();

        $uri = 'https://sfre.codiro.co/xml.xml';
        $feed = file_get_contents($uri);
        $xml = simplexml_load_string($feed);
        ini_set('max_execution_time', 500000);
            // exit;
            // $pcecho 'Asdasd';exit; = 0;
        foreach ($xml as $listing) {
            $property = $this->propertyRepository->getModel();

            $images = $listing->Images;
            $Property_Name = $listing->Property_Name;
            $pcheck = Property::where(['name' => $Property_Name, 'Property_Ref_No' => $listing->Property_Ref_No])->count();
            if($pcheck > 0)
                continue;
            $prop_images = array();
            if(!empty($images))
                foreach ($images as $image) {
                    $i = 0;
                    foreach ($image as $img) {
                        $file = $this->fileRepository->getModel();
                        $contents = file_get_contents($img);
                        $ftype = substr($img, strrpos($img, '.') + 1);
                        $file->name = $listing->Property_Title.$i;
                        $name = $listing->Property_Title.$i++.'.'.$ftype;
                        $name = str_replace(" ", "-", $name);
                        $name = str_replace("|", "_", $name);

                        $prop_images[] = 'properties/'.$name;
                        Storage::put('properties/'.$name, $contents);

                        $file->url = 'properties/'.$name;
                        $file->size = 230000;
                        $file->mime_type = $ftype;
                        $file->folder_id = 3;
                        $file->user_id = 1;
                        $file->options = '[]';
                        $file = $this->fileRepository->createOrUpdate($file);

                        $this->generateThumbnails($file);
                        exit;

                    }
                }
                $Ad_Type = $listing->Ad_Type;
                $Unit_Type = $listing->Unit_Type;
                $Unit_Model = $listing->Unit_Model;
                $Primary_View = $listing->Primary_View;
                $Unit_Builtup_Area = $listing->Unit_Builtup_Area;
                $No_of_Bathroom = $listing->No_of_Bathroom;
                $Property_Title = $listing->Property_Title;
                $Web_Remarks = $listing->Web_Remarks;
                $Emirate = $listing->Emirate;
                $Community = $listing->Community;
                $Exclusive = $listing->Exclusive;
                $Cheques = $listing->Cheques;
                $Plot_Area = $listing->Plot_Area;

                $Property_Ref_No = $listing->Property_Ref_No;
                $Listing_Agent = $listing->Listing_Agent;
                $Listing_Agent_Phone = $listing->Listing_Agent_Phone;
                $Listing_Date = $listing->Listing_Date;
                $Last_Updated = $listing->Last_Updated;
                $Bedrooms = $listing->Bedrooms;
                $Listing_Agent_Email = $listing->Listing_Agent_Email;
                $agent = Agent::where('email', $Listing_Agent_Email);
                    // print_r($agent);
                if($agent->count() < 1){
                        /*$agent =  Agent::create([
                            'name' => $Listing_Agent,
                            'email' => $Listing_Agent_Email,
                            'phone' => $Listing_Agent_Phone
                        ]);
                        event(new CreatedContentEvent(AGENT_MODULE_SCREEN_NAME, $request, $agent));*/
                    }else{
                        $agent = $agent->first();
                        // print_r($agent);
                    }
                    // exit;
                    $Price = $listing->Price;
                    $Unit_Reference_No = $listing->Unit_Reference_No;
                    $No_of_Rooms = $listing->No_of_Rooms;
                    $Latitude = $listing->Latitude;
                    $Longitude = $listing->Longitude;
                    $unit_measure = $listing->unit_measure;
                    $Featured = $listing->Featured;
                    $Fitted = $listing->Fitted;
                    $Images = $listing->Images;


                    /*$Facilities = $listing->Facilities;
                    foreach ($Facilities as $fc) {
                        foreach ($fc as $facility) {
                            $fac = Feature::where('name', $facility);
                            if($fac->count() > 0){
                                $fac = $fac->first();
                            }else{
                                $fac =  Feature::create([
                                    'name' => $facility,
                                    'status' => 'published'
                                ]);
                                event(new CreatedContentEvent(FEATURE_MODULE_SCREEN_NAME, $request, $fac));
                            }
                            $features[] = $fac->id;
                        }
                    }*/
                    // print_r($features);exit;
                    $company_name = $listing->company_name;
                    $Web_Tour = $listing->Web_Tour;
                    $Threesixty_Tour = $listing->Threesixty_Tour;
                    $Audio_Tour = $listing->Audio_Tour;
                    $Virtual_Tour = $listing->Virtual_Tour;
                    $Virtual_Tour = $listing->Virtual_Tour;
                    $QR_Code = $listing->QR_Code;
                    $company_logo = $listing->company_logo;
                    $Parking = $listing->Parking;
                    $Strno = $listing->Strno;
                    $PreviewLink = $listing->PreviewLink;
                    $price_on_application = $listing->price_on_application;
                    $off_plan = $listing->off_plan;
                    $permit_number = $listing->permit_number;
                    $completion_status = $listing->completion_status;


                    $property = $this->propertyRepository->getModel();
                    $property->name = $Property_Name;


                    $property->type = strtolower($Ad_Type);
                    if($Ad_Type == 'Rent')
                        $property->status = strtolower($Ad_Type).'ing';
                    if($Ad_Type == 'Sale')
                        $property->status = 'selling';
                    $property->title = $Property_Title;
                    $property->content = $Web_Remarks;
                    $property->location = $Community.', '.$Emirate;
                    $property->number_bedroom = $Bedrooms;
                    $property->number_bathroom = $No_of_Bathroom;
                    $property->square = $Unit_Builtup_Area;
                    $property->Unit_Builtup_Area = $Unit_Builtup_Area;
                    $property->price = $Price;
                    $property->is_featured = $Featured;
                    $property->purpose = $Ad_Type;
                    $property->currency_id = 1;
                    $property->city_id = 1; 
                    $property->completion_status = $completion_status; 

                    //Category
                    /*$cat = Category::where('name', $Unit_Type);
                            if($cat->count() > 0){
                                $cat = $cat->first();
                            }else{
                                $cat =  Feature::create([
                                    'name' => $Unit_Type,
                                ]);
                                event(new CreatedContentEvent(CATEGORY_MODULE_SCREEN_NAME, $request, $cat));
                            }*/

                    // $property->category_id  = $cat->id;
                            $property->moderation_status = 'approved';
                            $property->ad_type = $Ad_Type;
                            $property->Unit_Model = $Unit_Model;
                            $property->Primary_View = $Primary_View;
                            $property->Unit_Builtup_Area = $Unit_Builtup_Area;
                            $property->Community = $Community;
                            $property->Exclusive = $Exclusive;
                            $property->Cheques = $Cheques;
                            $property->Property_Ref_No = $Property_Ref_No;
                            $property->Unit_Reference_No = $Unit_Reference_No;
                            $property->No_of_Rooms = $No_of_Rooms;
                            $property->lat = $Latitude;
                            $property->long = $Longitude;
                            $property->company = $company_name;
                            $property->developer_logo = $company_logo;
                            $property->Parking = $Parking;
                    // $property->agent_id = $agent->id;
                    // $property->expire_date = now()->addDays(config('plugins.real-estate.real-estate.property_expired_after_x_days'));
                            $property->never_expired = 1;
                    // $property->images = json_encode($prop_images);



                    // $property
                            $this->propertyRepository->createOrUpdate($property);
                            $pc++;

                            event(new CreatedContentEvent(PROPERTY_MODULE_SCREEN_NAME, $request, $property));
                        }

                        echo $pc.' Properties Added';
                        exit;
                    }

    /**
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function create(FormBuilder $formBuilder)
    {
        page_title()->setTitle(trans('plugins/real-estate::property.create'));

        return $formBuilder->create(PropertyForm::class)->renderForm();
    }

    /**
     * @param PropertyRequest $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     * @throws FileNotFoundException
     */
    public function store(PropertyRequest $request, BaseHttpResponse $response)
    {
        if (is_plugin_active('vendor')) {
            $request->merge(['author_type' => Vendor::class]);
        }


        $request->merge([
            'expire_date' => now()->addDays(config('plugins.real-estate.real-estate.property_expired_after_x_days')),
            'images'      => json_encode($request->input('images', [])),
        ]);

        $property = $this->propertyRepository->getModel();
        $property = $property->fill($request->input());

        $property->moderation_status = $request->input('moderation_status');
        $property->never_expired = $request->input('never_expired');
        $property->save();

        event(new CreatedContentEvent(PROPERTY_MODULE_SCREEN_NAME, $request, $property));

        // UsersActivityLog::create([
        //     'action'         => 'create_property',
        //     'reference_name' => $property->name,
        //     'reference_url'  => route('property.create', $property->id),
        // ]);

        if ($property) {
            $property->features()->sync($request->input('features', []));
        }

        return $response
        ->setPreviousUrl(route('property.index'))
        ->setNextUrl(route('property.edit', $property->id))
        ->setMessage(trans('core/base::notices.create_success_message'));
    }

    /**
     * @param int $id
     * @param Request $request
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function edit($id, Request $request, FormBuilder $formBuilder)
    {
        $property = $this->propertyRepository->findOrFail($id, ['features', 'author']);
        page_title()->setTitle(trans('plugins/real-estate::property.edit') . ' "' . $property->name . '"');

        event(new BeforeEditContentEvent($request, $property));

        return $formBuilder->create(PropertyForm::class, ['model' => $property])->renderForm();
    }

    /**
     * @param int $id
     * @param PropertyRequest $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     * @throws FileNotFoundException
     */
    public function update($id, PropertyRequest $request, BaseHttpResponse $response)
    {
        $property = $this->propertyRepository->findOrFail($id);
        $property->fill($request->except(['expire_date']));

        if (is_plugin_active('vendor')) {
            $property->author_type = Vendor::class;
        }

        $property->images = json_encode($request->input('images', []));
        $property->developer_logo = $request->input('developer_logo');
        $property->moderation_status = $request->input('moderation_status');
        $property->never_expired = $request->input('never_expired');
        $property->viewings = implode(",", $request->input('viewings', []));
        $image = '';
        if($property->Exclusive == '1'){
            // dd("yes");
            $image = $property->default_image;
            // dd($image);
            if(empty($image)){
                if(is_array($property->images) && !empty($property->images)){
                    $image = $property->images[0];
                }
            }
            if(!empty($image)){
                // dd($image);
             $uploaded = 'storage/'.$image;
             $path_info = pathinfo($uploaded);
             if(file_exists(public_path($path_info['dirname'].'/'.$path_info['filename']).'-440'.'.jpg')){
                unlink(public_path($path_info['dirname'].'/'.$path_info['filename']).'-440'.'.jpg');
            }if(file_exists(public_path($path_info['dirname'].'/'.$path_info['filename']).'-437'.'.jpg')){
                unlink(public_path($path_info['dirname'].'/'.$path_info['filename']).'-437'.'.jpg');
            }
            $img = Image::make(public_path($uploaded))->encode('jpg', 75);
            $img->resize(440, 570);
            $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-440'.'.jpg', 80, 'jpg');
            $img->resize(437, 238);
            $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-437'.'.jpg', 80, 'jpg');

        }


    }

    $this->propertyRepository->createOrUpdate($property);

    event(new UpdatedContentEvent(PROPERTY_MODULE_SCREEN_NAME, $request, $property));

    //   UsersActivityLog::create([
    //         'action'         => 'update_property',
    //         'reference_name' => $property->name,
    //         'reference_url'  => route('property.edit', $property->id),
    // ]);

    $property->features()->sync($request->input('features', []));

    return $response
    ->setPreviousUrl(route('property.index'))
    ->setNextUrl(route('property.edit', $property->id))
    ->setMessage(trans('core/base::notices.create_success_message'));
}

    /**
     * @param int $id
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
    public function destroy($id, BaseHttpResponse $response)
    {
        try {
            $property = $this->propertyRepository->findOrFail($id);
            $property->features()->detach();
            $this->propertyRepository->delete($property);

            event(new DeletedContentEvent(PROPERTY_MODULE_SCREEN_NAME, request(), $property));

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
            $property = $this->propertyRepository->findOrFail($id);
            $property->features()->detach();
            $this->propertyRepository->delete($property);

            event(new DeletedContentEvent(PROPERTY_MODULE_SCREEN_NAME, $request, $property));
        }

        return $response->setMessage(trans('core/base::notices.delete_success_message'));
    }
    public function view_pdf(){
        $filename = $_GET['dfps'];
        $path = public_path('storage/'.$filename);
        // $path = storage_path($filename);

        return Response::make(file_get_contents($path), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"'
        ]);
    }
}
