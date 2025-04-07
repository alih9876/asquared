<?php

namespace Botble\RealEstate\Imports;

// use Botble\RealEstate\Models\property;   
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
/*use Botble\RealEstate\Models\Category;

use Botble\RealEstate\Models\Feature;
use Illuminate\Http\Request;
use Botble\Base\Events\CreatedContentEvent;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;*/



use App\Offer;
use Assets;
use Botble\Dashboard\Http\Controllers\DashboardController;
use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;

use Botble\ACL\Repositories\Interfaces\UserInterface;
use Botble\Base\Http\Controllers\BaseController;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Botble\Base\Http\Responses\BaseHttpResponse;

use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetInterface;
use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetSettingInterface;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Intervention\Image\Facades\Image as Image;
use Illuminate\View\View;
use Auth;
use DB;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Models\PropertyTempImages;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Models\Category;
use Botble\RealEstate\Models\Agent;
use Botble\RealEstate\Models\Feature;
use Session;
use Illuminate\Contracts\Auth\Guard;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use File;

// use DB;

class PropertiesImport implements ToModel, SkipsEmptyRows, WithHeadingRow, SkipsOnFailure
{
    use Importable, SkipsFailures;

    function get_http_response_code($url) {
        if(empty($url) || $url == 'N/A')
            return "404";
        try{
            $headers = get_headers($url);
            $abc = substr($headers[0], 9, 3);
            // echo $url;
            // echo $abc;
            return $abc;
        }catch(Exception $e){
            //dd($e);
        }
        
    }

    function curl_get_contents($url)
    {
       $browser = $_SERVER['HTTP_USER_AGENT'];
       $ch = curl_init();

       $header[0] = "Accept: text/xml,application/xml,application/xhtml+xml,";
       $header[0] .= "text/html;q=0.9,text/plain;q=0.8,image/png,*/*;q=0.5";
       $header[] = "Cache-Control: max-age=0";
       $header[] = "Connection: keep-alive";
       $header[] = "Keep-Alive: 300";
       $header[] = "Accept-Charset: ISO-8859-1,utf-8;q=0.7,*;q=0.7";
       $header[] = "Accept-Language: en-us,en;q=0.5";
$header[] = "Pragma: "; // browsers keep this blank.

curl_setopt($ch, CURLOPT_REFERER, 'http://www.voirfilms.info');
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
curl_setopt($ch, CURLOPT_USERAGENT, $browser);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
// curl_setopt($ch, CURLOPT_REFERER, $ref);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_AUTOREFERER, false);
$html = curl_exec($ch);
curl_close ($ch);
return $html;
}

    /*public function onFailure(Failure ...$failures)
    {
        // Handle the failures how you'd like.
        echo 'hello';
    }*/
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // dd($row);exit;
        // echo PROPERTY_MODULE_SCREEN_NAME;exit;
        $property = array();

        $property = app(PropertyInterface::class)->getModel();


        $property->company = $row['developer_name'];
        $developer = trim($row['developer_name']);
        $sr_no = $row['srno']; 
        $property->agent_id = 3;
        
        $property->Community = $row['location']; // Community
        $property->location = $row['location']; // Community
        $property->currency_id = 1;
        $property->city_id = 1;
        
        $property->title = $row['property_title']; // Subcommunity
        $property->name = $row['property_title']; // Subcommunity
        $property->subcommunity = $row['property_title']; // Subcommunity
        $property->unit_number = '012';


        $category = $row['property_type']; // Category
        $cat = Category::where("name", $category)->first();

        if($cat){
            $property->category_id = $cat->id;
        }else{

            $cat = new Category();
            $cat->name = $category;
            $cat->status = 'published';
            $cat->p_type = json_encode(array("rent","buy","commercial-rent","commercial-buy"));
            $cat->save();
            DB::table('language_meta')->insert(
                array(
                    'reference_id'     =>   $cat->id,
                    'lang_meta_code'     =>   'en_US',
                    'reference_type'   =>   'Botble\RealEstate\Models\Category',
                    'lang_meta_origin' => 'df1db3ffb99b7de92e9aae1da37da0a4'
                )
            );
            $property->category_id = $cat->id;

        }


        $property->purpose = 'Sale';
        $property->status = 'selling';
        $property->completion_status = 'off_plan';//$row['property Status'];

        $context = stream_context_create(
            array(
                "http" => array(
                    "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 Safari/537.36"
                )
            )
        );
        
        $Banner_Image = $row['banner_image'];
        $default_image = '';
        $images_array = array();
        if(!empty($Banner_Image)){
            if($Banner_Image == 'N/A'){
            }else{
            // Default Image of the property. 
                $destinationpath = public_path()."/storage/properties/";
                $dp = public_path()."/storage/images/".$developer."/images/".$sr_no;
                $fe = false;
                if(file_exists($dp.".jpg")){
                    $dp = $dp.".jpg";
                    $fe = true;
                }
                elseif(file_exists($dp.".jpeg")){
                    $dp = $dp.".jpeg";
                    $fe = true;
                }
                elseif(file_exists($dp.".png")){
                    $dp = $dp.".png";
                    $fe = true;
                }
                if($fe){
                    $ext = explode(".", $dp);
                    $imageName = uniqid().'.'.$ext[count($ext)-1];
                    $picture = 'properties/'.$imageName;
                    array_push($images_array,$picture);
                    $property->default_image = $picture;
                    File::copy($dp, $destinationpath.$imageName);
                    $uploaded = 'storage/properties/'.$imageName;

                    $new_image_path = 'storage/properties/'.$imageName;

                    $wtrmk=public_path('/storage/').'color-logo-wm.png';
                    try{
                        DashboardController::add_watermark_to_image($uploaded, $wtrmk, $new_image_path);
                        //File::delete($destinationpath.$imageName);   
                    }catch(Exception $ex){
                     dd($ex);
                 }
             }
         }
     }
     try{
        $starting_price = $row['starting_price'];
    }catch(Exception $ex){
            //dd($row);
    }
    $starting_price = $row['starting_price'];
    $starting_price = str_replace(",", "", $starting_price);
    $starting_price = str_replace("AED", "", $starting_price);
    $starting_price = str_replace(" ", "", $starting_price);
    if(is_numeric($starting_price))
        $property->price = $starting_price;


    $property->per_sqft = $row['price_per_sqft'];

        $property->square = is_numeric($row['area_from']) ? $row['area_from'] : 0; //square
        
        $property->bedroom_option = $row['bedroom_option'];

        $property->dld_waiver = $row['dld_waiver'];
        $property->service_fee_waiver = $row['service_fee_waiver'];
        $property->completion_date = $row['completion_date'];
        
        $property->description = $row['description']; // Description
        $property->content = $row['description']; // Description

        $Amenities = $row['amenities']; // Features

        $am_list = explode("\n", $Amenities);
        if(!is_array($am_list) || count($am_list) == 1 ){
            $am_list = preg_split('/(?=[A-Z])/',$Amenities);
        }
        $amids = array();
        if(!empty($am_list)){
            foreach($am_list as $am){
                if(!empty($am)){
                    try{
                        $amen = Feature::where('name', $am)->first();
                        if(!$amen){
                          $feat = new Feature();
                          $feat->name = $am;
                          $feat->save();
                          $amids[] = $feat->id;
                      }else{
                        $amids[] = $amen->id;
                    }

                }catch(Exception $ex){
                    // dd($am_list);
                }

            }
        }
    }

    for ($i=1; $i <= 5; $i++) { 
        


        // property Images
    $pic = $row['pic_'.$i];
    if(!empty($pic) ){
            // Default Image of the property. 
        if($pic == 'N/A'){
        }else{
            // Default Image of the property. 
            $destinationpath = public_path()."/storage/properties/";
            echo $dp = public_path()."/storage/images/".$developer."/images/".$sr_no.'-'.$i;
                $fe = false;
                if(file_exists($dp.".jpg")){
                    $dp = $dp.".jpg";
                    $fe = true;
                }
                elseif(file_exists($dp.".jpeg")){
                    $dp = $dp.".jpeg";
                    $fe = true;
                }
                elseif(file_exists($dp.".png")){
                    $dp = $dp.".png";
                    $fe = true;
                }
                if($fe){
                    echo 'here inside';
                    $ext = explode(".", $dp);
                    $imageName = uniqid().'.'.$ext[count($ext)-1];
                    $picture = 'properties/'.$imageName;
                    array_push($images_array,$picture);
                    File::copy($dp, $destinationpath.$imageName);
                    $uploaded = 'storage/properties/'.$imageName;

                    $new_image_path = 'storage/properties/'.$imageName;

                    $wtrmk=public_path('/storage/').'color-logo-wm.png';
                    try{
                        DashboardController::add_watermark_to_image($uploaded, $wtrmk, $new_image_path);
                        //File::delete($destinationpath.$imageName);   
                    }catch(Exception $ex){
                     dd($ex);
                 }
             }
        }
    }
    }
    $all_images = json_encode($images_array);
    $property->images = $all_images;




    $property->installments = $row['total_installments'];
    $property->installment_details = $row['installment_details'];
    $property->milestones = $row['milestone'];
    $property->milestones_due = $row['milestone_due_on'];
    $property->milestone_payments = $row['milestone_payment'];
    $fp = $row['floor_plan'];
    $fps = array();
    if(!empty($fp) && $fp != 'N/A'){
        $dp = public_path()."/storage/images/".$developer."/fp/".$sr_no.'.pdf';
        if(file_exists($dp)){
            $fp_name = uniqid().'.pdf';
            File::copy($dp, public_path()."/storage/floorplans/".$fp_name);
            array_push($fps, 'floorplans/'.$fp_name);
        }
    }
    if(!empty($fp2) && $fp2 != 'N/A'){
        $dp = public_path()."/storage/images/".$developer."/fp2/".$sr_no.'.pdf';
        if(file_exists($dp)){
            $fp_name = uniqid().'.pdf';
            File::copy($dp, public_path()."/storage/floorplans/".$fp_name);
            array_push($fps, 'floorplans/'.$fp_name);
        }
    }
    // exit;
    if(!empty($fps))
        $property->floor_plans = json_encode($fps);
    // $property->floor_plans = json_encode([$row['floor_plan'],$row['floor_plan2']]);
        // $Floor_plan2 = ;
        // $prop = $row['payment plan'];
    $property->video = $row['video'];
        $property->long = $row['logitutde']; // long
        $property->lat = $row['letitude']; // lat
        $property->never_expired = 1;
        if(empty($images_array) || empty($property->price)){
            // dd($all_images);exit;
            $property->moderation_status = 'pending';
        }else{
            $property->moderation_status = 'approved';
            $pref = '';
            $pref = Property::WhereRaw("Property_Ref_No LIKE 'SP-S-%'")->max('Property_Ref_No');
            if(!empty($pref)){
                $pref = ++$pref;
            }
            else
                $pref = 'SP-S-0001';
            $property->Property_Ref_No = $pref;
        }
        $property->xml_feed = 0;
        $property->generic_feed = 0;
        $property->moderation_status = 'pending';
        $property->living_type = 'residential';
        $request = new PropertyRequest();
        app(PropertyInterface::class)->createOrUpdate($property);
        // $property->save();
        // $property = Property::create($property);
        event(new CreatedContentEvent(PROPERTY_MODULE_SCREEN_NAME, $request, $property));

        DB::table('language_meta')->insert(
            array(
                'reference_id'     =>   $property->id,
                'lang_meta_code'     =>   'en_US',
                'reference_type'   =>   'Botble\RealEstate\Models\Property',
                'lang_meta_origin' => 'df1db3ffb99b7de92e9aae1da37da0a4'
            )
        );


        // echo $property->id;
        // dd($property);
        // exit;
        if(!empty($amids)){
            foreach($amids as $am){
                DB::table('re_property_features')->insert(
                    array(
                        'property_id'     =>   $property->id,
                        'feature_id'   =>   $am
                    )
                );
            }
        }
        return $property;
    }
}