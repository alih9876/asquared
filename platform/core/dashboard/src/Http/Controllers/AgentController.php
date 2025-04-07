<?php

namespace Botble\Dashboard\Http\Controllers;

use Assets;
use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;

use Botble\ACL\Repositories\Interfaces\UserInterface;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetInterface;
use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetSettingInterface;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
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
class AgentController extends BaseController
{

    /**
     * @var DashboardWidgetSettingInterface
     */
    protected $widgetSettingRepository;

    /**
     * @var DashboardWidgetInterface
     */
    protected $widgetRepository;

    /**
     * @var UserInterface
     */
    protected $userRepository;

    /**
     * DashboardController constructor.
     * @param DashboardWidgetSettingInterface $widgetSettingRepository
     * @param DashboardWidgetInterface $widgetRepository
     * @param UserInterface $userRepository
     */
    public function __construct(
        DashboardWidgetSettingInterface $widgetSettingRepository,
        DashboardWidgetInterface $widgetRepository,
        UserInterface $userRepository
    ) {
        $this->widgetSettingRepository = $widgetSettingRepository;
        $this->widgetRepository = $widgetRepository;
        $this->userRepository = $userRepository;
    }

    public function agent_property_create(){
        $categories = Category::all();

        $agents = Agent::where('id',Auth::user()->id)->get();

        $communities = DubaiLocations::select('community','id')->orderBy('community')->get()->unique('community');
        $subcommunities = DubaiLocations::select('community', 'subcommunity','id')->orderBy('community')->orderBy('subcommunity')->get()->unique('subcommunity');
        $property_locations = DubaiLocations::select('community', 'subcommunity', 'property','id')->where('property', '!=', '')->orderBy('community')->orderBy('subcommunity')->orderBy('property')->get();
        $features = Feature::get()->unique('name');

        return view('core/dashboard::agent_add_properties',compact('categories','features', 'agents', 'communities', 'subcommunities', 'property_locations'));
    }


    public function agent_save_property(Request $request){


        $files = $request->images;
        
        $images_array = [];
        if(isset($request->images)){
            if (sizeof($files) > 0) 
            {

                foreach($files as $f){    
                    $destinationPath = public_path()."/storage/properties/";
                    $extension =  $f->getClientOriginalExtension();
                    $name = $f->getClientOriginalName();
                    $fileName = time();
                            $fileName .= rand(11111,99999).'.'.$extension; // renaming image
                            if(!$f->move($destinationPath,$name))
                            {
                                throw new \Exception("Failed Upload");                    
                            }

                            $picture = 'properties/'.$name;
                            array_push($images_array,$picture);
                        }
                    }
                }
                $arranged = PropertyTempImages::where('key_s',1)->get();
                $images_array = [];
                foreach($arranged as $a){
                    $picture = 'properties/'.$a->file;
                    array_push($images_array,$picture);
                }            
                $all_images = json_encode($images_array);                    

                $new = new Property();
                if(isset($request->property_name) && !empty($request->property_name)){
                    $comm = DubaiLocations::where('id', $request->property_name)->first();
                    $new->name = $comm->property;
                }
                else if(isset($request->subcommunity) && !empty($request->subcommunity)){
                    $comm = DubaiLocations::where('id', $request->subcommunity)->first();
                    $new->name = $comm->subcommunity;
                }
                else 
                    $new->name = $request->title;

                $new->content = $request->description;  
                

                $new->images = $all_images; 
                $new->project_id = 0;
                $new->number_bedroom = $request->no_of_bedrooms;
                $new->number_bathroom = $request->no_of_bathrooms;
                $new->number_floor = NULL;
                $new->square = $request->total_plot_size;       
                
                if($request->property_type == 'sale')
                    $new->price = $request->price; 
                else if($request->property_type =='rent'){
                    $ptype = $request->price_type;

                    if($ptype == 'year'){
                        $new->rent_cycle = 'year';
                        $new->price = $request->yearly_price;
                    }else if($ptype == 'month'){
                        $new->rent_cycle = 'month';
                        $new->price = $request->monthly_price;
                    }else if($ptype == 'week'){
                        $new->rent_cycle = 'week';
                        $new->price = $request->weekly_price;
                    }else if($ptype == 'day'){
                        $new->rent_cycle = 'day';
                        $new->price = $request->daily_price;
                    }
                }
                $new->price_unit = NULL;
                if($request->property_type == 'sale')
                    $new->status = 'sale';
                
                if($request->property_type == 'rent')
                    $new->status = 'renting';

                $new->description = $request->description; 
                $new->currency_id = 1;
                $new->city_id = 1;
                $new->period = isset($request->price_type)?$request->price_type:'month';
                $new->author_id = NULL;
                $new->author_type = 'Botble\ACL\Models\User';
                $new->category_id = $request->type;
                $new->type = $request->property_type;
                $new->moderation_status = $request->status_type;

                $new->expire_date = NULL;
                $new->auto_renew = 0;
                $new->never_expired = 1;
                $new->agent_id = $request->agent_id;
                $new->ad_type = ucfirst($request->property_type);
                $new->Unit_Type = NULL;
                $new->Unit_Model = 0;
                $new->Primary_View = "";
                $new->Unit_Builtup_Area = 0;

                if(isset($request->community) && !empty($request->community)){
                    $comm = DubaiLocations::where('id', $request->community)->first();
                    $new->Community = $comm->community;
                    $new->location = $new->Community. ', Dubai';
                }
                if(isset($request->subcommunity) && !empty($request->subcommunity)){
                    $comm = DubaiLocations::where('id', $request->subcommunity)->first();
                    $new->subcommunity = $comm->subcommunity;    
                }
                
                
                $new->Exclusive = NULL;
                if($request->property_type=='rent')
                    $new->Cheques = $request->cheques;
                // $new->title = $request->property_name;


                $new->Property_Ref_No = $request->reference;
                $new->Unit_Reference_No = 3;
                $new->No_of_Rooms = $request->no_of_bedrooms;
                $new->long = $request->longitude;
                $new->lat = $request->latitude;
                $new->title = $request->title;
                $new->purpose = $request->property_type;
                if($request->status == 'renting')
                    $new->completion_status = 'completed_property';
                else
                    $new->completion_status = $request->completion_status;


                $new->viewings = $request->view;
                // $new->rent_cycle = NULL;
                $new->developer_logo = NULL;
                $new->company = 'Springfield Real Estate';
                $new->Parking = $request->no_of_parking_space;
                $new->price_on_application = $request->price_on_application;
                $new->permit_number = $request->permit_number;
                $new->dewa_number = $request->dewa_number;                
                $new->living_type = $request->living_type;
                $new->service_charges = isset($request->service_charges)?$request->service_charges:0; 
                if($request->furnish_type == 'Yes')
                    $new->furnish_type = 1;
                if($request->furnish_type == 'No')
                    $new->furnish_type = 0;
                if($request->furnish_type == 'Partly')
                    $new->furnish_type = 2;

                if(isset($request->xml_feed))
                    $new->xml_feed = $request->xml_feed;
                else
                    $new->xml_feed = 0;
                $new->save();

                $amenties = $request->amenities;

                if(isset($request->new_amenities)){

                    foreach($request->new_amenities as $nre){

                        $newf = new Feature();
                        $newf->name = $nre;
                        $newf->status = 'published';
                        $newf->save();
                        DB::table('re_project_features')->insert(
                         array(
                            'project_id'     =>   $new->id, 
                            'feature_id'   =>   $newf->id
                        )
                     );

                    }

                }

                if(isset($request->amenities)){

                    if(sizeof($request->amenities) > 0){
                        foreach($request->amenities as $re){

                            DB::table('re_property_features')->insert(
                             array(
                                'property_id'     =>   $new->id, 
                                'feature_id'   =>   $re
                            )
                         );

                        }
                    }

                }
                event(new CreatedContentEvent(PROPERTY_MODULE_SCREEN_NAME, $request, $new));

                PropertyTempImages::where('key_s',1)->delete();
                Session::flash('success','Saved');
                return redirect()->route('admin/properties');

            }

            public function upload_temp_image(Request $request){

                $files = $request->files;   
                /* $session_id = Session::getId();*/
                foreach($files as $value) {
                    foreach($value as $val){

                        $name = $val->getClientOriginalName();
                        $new = new PropertyTempImages();
                        $new->key_s = 1;
                        $new->file = $name;
                        $new->save();

                    }

                }

            }

            public function swap_images_property(Request $request){


                dd($request);
                $data = explode(',',$request->data[0]);

                $f1 = $data[0];
                $f2 = $data[1];

                $swap1 = explode('image', $f1);
                $swap2 = explode('image', $f2);

                $s1 = $swap1[1];
                $s2 = $swap2[1];

                $arranged = PropertyTempImages::where('key_s',1)->get();
        // dd($arranged);
                $first_swap = PropertyTempImages::where('key_s',1)->where('id',$arranged[$s1]->id)->first();
                $sec_swap = PropertyTempImages::where('key_s',1)->where('id',$arranged[$s2]->id)->first();        

                $f_s = $first_swap->file;
                $s_s = $sec_swap->file;        
                $temp = $f_s;

                $first_swap->file = $s_s;
                $first_swap->save();

                $sec_swap->file = $f_s;
                $sec_swap->save();

            }

            public function ajaxLocations(BaseHttpResponse $response)
            {

                if(isset($_GET['query']) && !empty($_GET['query'])){
            // echo $_GET['query'];exit;
                 $locs = DubaiLocations::
         // $query = $_GET['query'];
                 WhereRaw("LOWER(community) LIKE '%".strtolower($_GET['query'])."%'")
                 ->orWhereRaw("LOWER(subcommunity) LIKE '%".strtolower($_GET['query'])."%'")
                 ->orWhereRaw("LOWER(property) LIKE '%".strtolower($_GET['query'])."%'")
                 ->get();
                 $matched_array = array();
                 $all_vals = array();
                 if(!empty($locs)){
                    foreach ($locs as $location) {
                        if( strpos($location->community, $_GET['query']) !== false ){
                            if(!in_array($location->community, $all_vals)){
                                $matched_array[] = array($location->community, 'community', $location->id);
                                $all_vals[] = $location->community;
                            }
                        }
                        if( strpos($location->subcommunity, $_GET['query']) !== false ){
                            if(!in_array($location->subcommunity, $all_vals)){
                                $matched_array[] = array($location->subcommunity, 'subcommunity', $location->id);
                                $all_vals[] = $location->subcommunity;
                            }
                        }
                        if( strpos($location->property, $_GET['query']) !== false ){
                            if(!in_array($location->property, $all_vals)){
                                $matched_array[] = array($location->property, 'property', $location->id);
                                $all_vals[] = $location->property;
                            }
                        }
                    }
                }
                echo json_encode($matched_array);
                exit();
            }
        }


 public function agent_property_edit($id){

        $property = Property::where('id',$id)->first();
        $agents = Agent::where('id',Auth::user()->id)->get();
        $property_features = DB::table('re_property_features')->where('property_id',$id)->join('re_features', 're_features.id', '=', 're_property_features.feature_id')->get();
        $categories = Category::all();  
        $features = Feature::get()->unique('name');        


        $communities = DubaiLocations::select('community','id')->orderBy('community')->get()->unique('community');
        $subcommunities = DubaiLocations::select('community', 'subcommunity','id')->orderBy('community')->orderBy('subcommunity')->get()->unique('subcommunity');
        $property_locations = DubaiLocations::select('community', 'subcommunity', 'property','id')->where('property', '!=', '')->orderBy('community')->orderBy('subcommunity')->orderBy('property')->get();

        return view('core/dashboard::agent_edit_properties',compact('categories','features','property','property_features','agents','communities','subcommunities','property_locations'));        

    }


    public function admin_property_update(Request $request){

        $files = $request->images;
        $new = Property::where('id',$request->form_key)->first();
        $images_array = [];
        if(isset($request->images)){
            if (sizeof($files) > 0) 
            {

                foreach($files as $f){    
                    $destinationPath = public_path()."/storage/properties/";
                    $extension =  $f->getClientOriginalExtension();
                    $name = $f->getClientOriginalName();
                    $fileName = time();
                            $fileName .= rand(11111,99999).'.'.$extension; // renaming image
                            if(!$f->move($destinationPath,$name))
                            {
                                throw new \Exception("Failed Upload");                    
                            }

                            $picture = 'properties/'.$name;
                            array_push($images_array,$picture);
                        }
                    }
                }
                $arranged = PropertyTempImages::where('key_s',1)->get();
                $images_array = [];

                foreach($new->images as $img){
                    array_push($images_array,$img);                    
                }
                foreach($arranged as $a){
                    $picture = 'properties/'.$a->file;
                    array_push($images_array,$picture);
                }            
                $all_images = json_encode($images_array);                    

                
                if(isset($request->property_name) && !empty($request->property_name)){
                    $comm = DubaiLocations::where('id', $request->property_name)->first();
                    $new->name = $comm->property;
                }
                else if(isset($request->subcommunity) && !empty($request->subcommunity)){
                    $comm = DubaiLocations::where('id', $request->subcommunity)->first();
                    $new->name = $comm->subcommunity;
                }
                else 
                    $new->name = $request->title;

                $new->content = $request->description;  
                

                $new->images = $all_images; 
                $new->project_id = 0;
                $new->number_bedroom = $request->no_of_bedrooms;
                $new->number_bathroom = $request->no_of_bathrooms;
                $new->number_floor = NULL;
                $new->square = $request->total_plot_size;    
                $new->service_charges = isset($request->service_charges)?$request->service_charges:0; 
                
                if($request->property_type == 'sale')
                    $new->price = $request->price; 
                else if($request->property_type =='rent'){
                    $ptype = $request->price_type;

                    if($ptype == 'year'){
                        $new->rent_cycle = 'year';
                        $new->price = $request->yearly_price;
                    }else if($ptype == 'month'){
                        $new->rent_cycle = 'month';
                        $new->price = $request->monthly_price;
                    }else if($ptype == 'week'){
                        $new->rent_cycle = 'week';
                        $new->price = $request->weekly_price;
                    }else if($ptype == 'day'){
                        $new->rent_cycle = 'day';
                        $new->price = $request->daily_price;
                    }
                }
                $new->price_unit = NULL;
                if($request->property_type == 'sale')
                    $new->status = 'selling';
                
                if($request->property_type == 'rent')
                    $new->status = 'renting';

                $new->description = $request->description; 
                $new->currency_id = 1;
                $new->city_id = 1;
                $new->period = isset($request->price_type)?$request->price_type:'month';
                $new->author_id = NULL;
                $new->author_type = 'Botble\ACL\Models\User';
                $new->category_id = $request->type;
                $new->type = $request->property_type;
                $new->moderation_status = $request->status_type;
                $new->expire_date = NULL;
                $new->auto_renew = 0;
                
                $new->never_expired = 1;
                $new->agent_id = $request->agent_id;
                $new->ad_type = ucfirst($request->property_type);
                $new->Unit_Type = NULL;
                $new->Unit_Model = 0;
                $new->Primary_View = "";
                $new->Unit_Builtup_Area = 0;

                if(isset($request->community) && !empty($request->community)){
                    $comm = DubaiLocations::where('id', $request->community)->first();
                    $new->Community = $comm->community;
                    $new->location = $new->Community. ', Dubai';
                }

                if(isset($request->subcommunity) && !empty($request->subcommunity)){
                    $comm = DubaiLocations::where('id', $request->subcommunity)->first();
                    $new->subcommunity = $comm->subcommunity;    
                }
                
                $new->Exclusive = NULL;
                if($request->property_type=='rent')
                    $new->Cheques = $request->cheques;
                // $new->title = $request->property_name;


                $new->Property_Ref_No = $request->reference;
                $new->Unit_Reference_No = 3;
                $new->No_of_Rooms = $request->no_of_bedrooms;
                $new->long = $request->longitude;
                $new->lat = $request->latitude;
                $new->title = $request->title;
                $new->purpose = $request->property_type;
                if($request->status == 'renting')
                    $new->completion_status = 'completed_property';
                else
                    $new->completion_status = $request->completion_status;


                $new->viewings = $request->view;
                // $new->rent_cycle = NULL;
                $new->developer_logo = NULL;
                $new->company = 'Springfield Real Estate';
                $new->Parking = $request->no_of_parking_space;
                $new->price_on_application = $request->price_on_application;
                $new->permit_number = $request->permit_number;
                $new->dewa_number = $request->dewa_number;                                
                $new->living_type = $request->living_type;
                if($request->furnish_type == 'Yes')
                    $new->furnish_type = 1;
                if($request->furnish_type == 'No')
                    $new->furnish_type = 0;
                if($request->furnish_type == 'Partly')
                    $new->furnish_type = 2;

                if(isset($request->xml_feed))
                    $new->xml_feed = $request->xml_feed;
                else
                    $new->xml_feed = 0;
                $new->save();

                $amenties = $request->amenities;

                if(isset($request->new_amenities)){

                    foreach($request->new_amenities as $nre){

                        $newf = new Feature();
                        $newf->name = $nre;
                        $newf->status = 'published';
                        $newf->save();
                        DB::table('re_property_features')->insert(
                         array(
                            'property_id'     =>   $new->id, 
                            'feature_id'   =>   $newf->id
                        )
                     );

                    }

                }

                if(isset($request->amenities)){

                    if(sizeof($request->amenities) > 0){
                        foreach($request->amenities as $re){

                            DB::table('re_property_features')->insert(
                             array(
                                'property_id'     =>   $new->id, 
                                'feature_id'   =>   $re
                            )
                         );

                        }
                    }

                }
                event(new CreatedContentEvent(PROPERTY_MODULE_SCREEN_NAME, $request, $new));

                PropertyTempImages::where('key_s',1)->delete();
                Session::flash('success','Saved');
                return redirect()->route('admin/properties');

            


    }


    public function agent_remove_image($slug,$id){

        $property = Property::where('id',$id)->first();
        $images = $property->images;

        unset($images[$slug]);
        $images = array_values($images);
        $all_images = json_encode($images);
        $property->images = $all_images;
        $property->save();

        return redirect()->back();        

    }

    public function agent_property_delete($id)
    {
        $property = Property::where('id',$id)->delete();
        Session::flash('success','Deleted');
        return redirect()->back(); 
    }

    public function agent_dashboard(){
        return view('core/dashboard::agent_dashboard');          
    }

    public function agent_kpi(){
        return view('core/dashboard::agent_kpi');          
    }    

    

    public function agent_property_list(){

        $properties = Property::orderBy('id','desc')->where('agent_id',Auth::user()->id)->paginate(10);
        //dd($properties);
        return view('core/dashboard::list_agent',compact('properties'));  

    }


}
