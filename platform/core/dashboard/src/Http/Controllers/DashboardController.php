<?php

namespace Botble\Dashboard\Http\Controllers;

use App\Offer;
use Assets;
use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Carbon\Carbon;
use Botble\ACL\Repositories\Interfaces\UserInterface;
use Illuminate\Support\Str;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;

use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetInterface;
use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetSettingInterface;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Intervention\Image\Facades\Image as Image;
use Illuminate\View\View;
use Auth;
use Illuminate\Support\Facades\Log;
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
use Botble\RealEstate\Imports\PropertiesImport;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends BaseController
{

    /**
     * @var DashboardWidgetSettingInterface
     */
    protected $widgetSettingRepository;
    /**
     * @var BaseHttpResponse
     */
    protected $response;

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
        UserInterface $userRepository,
        PropertyInterface $propertyRepository
    ) {
        $this->widgetSettingRepository = $widgetSettingRepository;
        $this->widgetRepository = $widgetRepository;
        $this->userRepository = $userRepository;
        $this->propertyRepository = $propertyRepository;
    }

    /**
     * @param Request $request
     * @return Factory|View
     */
    public function getDashboard(Request $request)
    {


        if(Auth::user()->roles[0]->slug=='crm-manager'){

            //   return redirect()->route('admin/dashboard');

        }
        elseif(Auth::user()->roles[0]->slug=='admin'){

            return redirect()->route('admin/dashboard');

        }elseif(Auth::user()->roles[0]->slug=='agent' || Auth::user()->roles[0]->slug=='sub-admin'){

            return redirect()->route('admin/dashboard');

        }
   
        page_title()->setTitle(trans('core/dashboard::dashboard.title'));

        Assets::addScripts(['blockui', 'sortable', 'equal-height', 'counterup'])
        ->addScriptsDirectly('vendor/core/js/dashboard.js')
        ->addStylesDirectly('vendor/core/css/dashboard.css');

        do_action(DASHBOARD_ACTION_REGISTER_SCRIPTS);

        /**
         * @var Collection $widgets
         */
        $widgets = $this->widgetRepository->getModel()
        ->with([
            'settings' => function (HasMany $query) use ($request) {
                $query->where('user_id', '=', $request->user()->getKey())
                ->select(['status', 'order', 'settings', 'widget_id'])
                ->orderBy('order', 'asc');
            },
        ])
        ->select(['id', 'name'])
        ->get();

        $widgetData = apply_filters(DASHBOARD_FILTER_ADMIN_LIST, [], $widgets);
        ksort($widgetData);
            // dd($widgetData);
        $widgetData = array();

           // Fetch data for new cards
        $userCount = \App\User::count();
         // Fetch role-wise user counts
        $roleUserCounts = \App\User::join('role_users', 'users.id', '=', 'role_users.user_id')
            ->join('roles', 'role_users.role_id', '=', 'roles.id')
            ->select('roles.name as role_name', \DB::raw('COUNT(users.id) as user_count'))
            ->groupBy('roles.id', 'roles.name')
            ->get();

   
        // $recentAuditLogs = \Botble\AuditLog\Models\AuditHistory::orderBy('created_at', 'desc')->take(50)->get();
        $recentAuditLogs = \Botble\AuditLog\Models\AuditHistory::with('user')
        ->orderBy('created_at', 'desc')
        ->take(50) // Restrict to top 50 records
        ->get(); // Paginate with 10 records per page

        $totalProjects = \Botble\RealEstate\Models\Project::count();
        $activeProjects = \Botble\RealEstate\Models\Project::where('status', 'selling')->orWhere('status','Selling')->count();
        $inactiveProjects = \Botble\RealEstate\Models\Project::where('status', 'not_available')->orWhere('status','Not_Available')->count();
        $totalProperties = \Botble\RealEstate\Models\Property::count();
        $activeProperties = \Botble\RealEstate\Models\Property::where('moderation_status', 'approved')->orWhere('moderation_status','Approved')->count();
        $inactiveProperties = \Botble\RealEstate\Models\Property::where('moderation_status', 'pending')->orWhere('moderation_status','rejected')->count();
        $totalLeads = \Botble\RealEstate\Models\Consult::count();
        $todayDateLeads = \Botble\RealEstate\Models\Consult::whereDate('created_at', Carbon::today())->count();

         $thisMonthLeads = \Botble\RealEstate\Models\Consult::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)->count();

     
        $propertiesOnBayut = \Botble\RealEstate\Models\Property::where('status', 'selling')
            ->where('bayut_feed', 1)->count();
        $propertiesOnDubizzle = \Botble\RealEstate\Models\Property::where('status', 'selling')
           ->where('dubizzle_feed', 1)->count();
        $propertiesOnPropertyfinder = \Botble\RealEstate\Models\Property::where('status', 'selling')
           ->where('xml_feed', 1)->count();



        $projectsOnBayut = \Botble\RealEstate\Models\Project::where('status', 'selling')
            ->where('bayut_feed', 1)->count();
        $projectsOnDubizzle = \Botble\RealEstate\Models\Project::where('status', 'selling')
           ->where('dubizzle_feed', 1)->count();
        $projectsOnPropertyfinder = \Botble\RealEstate\Models\Project::where('status', 'selling')
           ->where('xml_feed', 1)->count();
        // $projectsOnBayut = 0;
        // $projectsOnDubizzle = 0;

    


         $popularProjects = \DB::table('re_projects')
            ->select('re_projects.id', 're_projects.name', 're_projects.created_at', 're_projects.updated_at', \DB::raw('COUNT(consults.project_id) as consult_count'))
            ->leftJoin('consults', 're_projects.id', '=', 'consults.project_id')
            ->groupBy('re_projects.id', 're_projects.name', 're_projects.created_at', 're_projects.updated_at')
            ->having('consult_count', '>', 0)
            ->orderByDesc('consult_count')
            ->orderByDesc('re_projects.created_at')
            ->limit(10)
            ->get();


        $popularProperties = \DB::table('re_properties')
            ->select('re_properties.id', 're_properties.name', 're_properties.created_at', 're_properties.updated_at', \DB::raw('COUNT(consults.property_id) as consult_count'))
            ->leftJoin('consults', 're_properties.id', '=', 'consults.property_id')
            ->groupBy('re_properties.id', 're_properties.name', 're_properties.created_at', 're_properties.updated_at')
            ->having('consult_count', '>', 0)
            ->orderByDesc('consult_count')
            ->orderByDesc('re_properties.created_at')
            ->limit(10)
            ->get();

        // dd($popularProperties);

                 // Share data with views
        view()->share([
            'userCount' => $userCount,
            'roleUserCounts' => $roleUserCounts,
            'totalProjects' => $totalProjects,
            'activeProjects' => $activeProjects,
            'inactiveProjects' => $inactiveProjects,
            'totalProperties' => $totalProperties,
            'activeProperties' => $activeProperties,
            'inactiveProperties' => $inactiveProperties,
            'totalLeads' => $totalLeads,
            'popularProjects' => $popularProjects,
            'popularProperties' => $popularProperties,
            'todayDateLeads' => $todayDateLeads,
            'thisMonthLeads' => $thisMonthLeads,
            'propertiesOnBayut' => $propertiesOnBayut,
            'propertiesOnDubizzle' => $propertiesOnDubizzle,
            'propertiesOnPropertyfinder' => $propertiesOnPropertyfinder,
            'projectsOnBayut' => $projectsOnBayut,
            'projectsOnDubizzle' => $projectsOnDubizzle,
            'projectsOnPropertyfinder' => $projectsOnPropertyfinder,
            'recentLogs' => $recentAuditLogs,
            // 'popularProjects' => $popularProjects,
            // 'popularProperties' => $popularProperties,
         
       
        ]);

        // Append new card views to $widgetData
     

        $widgetData[] = [
            'id' => 'projects_card',
            'view' => view('core/dashboard::cards.total_projects')->render(),
        ];


         $widgetData[] = [
            'id' => 'properties_card',
            'view' => view('core/dashboard::cards.total_properties')->render(),
        ];



        $widgetData[] = [
            'id' => 'leads_card',
            'view' => view('core/dashboard::cards.leads')->render(),
        ];



        $widgetData[] = [
            'id' => 'property_finder',
            'view' => view('core/dashboard::cards.prop_finder')->render(),
        ];



        $widgetData[] = [
            'id' => 'bayut',
            'view' => view('core/dashboard::cards.bayut')->render(),
        ];



        $widgetData[] = [
            'id' => 'dubizzle',
            'view' => view('core/dashboard::cards.dubizzle')->render(),
        ];

        $widgetData[] = [
            'id' => 'popular_projects_card',
            'view' => view('core/dashboard::cards.popular_projects')->render(),
        ];



        $widgetData[] = [
            'id' => 'popular_properties_card',
            'view' => view('core/dashboard::cards.popular_properties')->render(),
        ];


        $widgetData[] = [
            'id' => 'user_count_card',
            'view' => view('core/dashboard::cards.user_count')->render(),
        ];

       
    
        $widgetData[] = [
            'id' => 'logs_table_card',
            'view' => view('core/dashboard::cards.logs_table')->render(),
        ];

        $availableWidgetIds = collect($widgetData)->pluck('id')->all();

      
        $widgets = $widgets->reject(function ($item) use ($availableWidgetIds) {
            return !in_array($item->id, $availableWidgetIds);
        });


        $userWidgets = collect($widgetData)->pluck('view')->all();
       

        return view('core/dashboard::list', compact('widgets', 'userWidgets'));
         
    
    }


public function admin_dashboard(){
    $auser  =Auth::user();
    $role = $auser->roles[0]->slug;
    if($role =='agent' || $role == 'sub-admin'){
        $total_listing = Property::where('agent_id',  $auser->agent_id)->count();
        $published = Property::where('moderation_status','approved')->where('agent_id',  $auser->agent_id)->count();
        $agents_count = 1;
        $date = new \DateTime();
        $formatted_date = $date->format('Y-m-d H:i:s');
        $new_props = Property::where('created_at', $formatted_date)->where('agent_id',  $auser->agent_id)->count();
        $pending = Property::where('moderation_status','pending')->where('agent_id',  $auser->agent_id)->count();
        $rejected = Property::where('moderation_status','rejected')->where('agent_id',  $auser->agent_id)->count();
        $residential = Property::where('living_type','residential')->where('agent_id',  $auser->agent_id)->count();
        $featured = Property::where('is_featured',1)->where('agent_id',  $auser->agent_id)->count();


        $pf_feed = Property::where('moderation_status','approved')->where('agent_id',  $auser->agent_id)->where('xml_feed',1)->count();
        $bayut_feed = Property::where('moderation_status','approved')->where('agent_id',  $auser->agent_id)->where('bayut_feed',1)->count();
        $generic_feed = Property::where('moderation_status','approved')->where('agent_id',  $auser->agent_id)->where('generic_feed',1)->count();
        $dubizzle_feed = Property::where('moderation_status','approved')->where('agent_id',  $auser->agent_id)->where('dubizzle_feed',1)->count();

        $agents=Agent::withCount('properties')
        ->orderBy('properties_count', 'desc')
        ->get();
        $properties = Property::where('agent_id',  $auser->agent_id)->orderBy('id','desc')->limit(30)->get();
    }else{
        $total_listing = Property::count();
        $agents_count = Agent::count();
        $published = Property::where('moderation_status','approved')->count();
        $pending = Property::where('moderation_status','pending')->count();
        $residential = Property::where('living_type','residential')->count();
        $featured = Property::where('is_featured',1)->count();
        $date = new \DateTime();
        $formatted_date = $date->format('Y-m-d H:i:s');
        $new_props = Property::where('created_at', $formatted_date)->count();
        $rejected = Property::where('moderation_status','rejected')->count();

            // XML Feed Summary
        $pf_feed = Property::where('moderation_status','approved')->where('xml_feed',1)->count();
        $bayut_feed = Property::where('moderation_status','approved')->where('bayut_feed',1)->count();
        $generic_feed = Property::where('moderation_status','approved')->where('generic_feed',1)->count();
        $dubizzle_feed = Property::where('moderation_status','approved')->where('dubizzle_feed',1)->count();

        $agents=Agent::withCount('properties')
        ->orderBy('properties_count', 'desc')
        ->get();



            //     Agent::with('properties')
            // ->join('properties', 'properties.agent_id', '=', 'agent.id')
            // ->select('p.*') // Avoid selecting everything from the stocks table
            // ->orderBy('properties.agent_id', 'DESC');



        $properties = Property::orderBy('id','desc')->limit(30)->get();

    }


    return view('core/dashboard::admin_dashboard',compact('properties','agents','published','residential','featured','total_listing','pending', 'auser','pf_feed','bayut_feed','generic_feed','dubizzle_feed', 'new_props', 'rejected', 'agents_count'));

}


public function client_dashboard(){
    $auser  =Auth::user();
        // dd($auser);
    $role = $auser->role_id;
    if($role =='5'){
        $offers = DB::table('offers')->where('user_id',  $auser->id)->count();
        $viewings = DB::table('bookings')->where('user_id',  $auser->id)->count();
        return view('core/dashboard::client_dashboard',compact('offers','viewings'));

    }else{

    }

}

public function custom_logout(Request $request,Guard $guard){


    do_action(AUTH_ACTION_AFTER_LOGOUT_SYSTEM, $request, $request->user());

    $guard->logout();

    $request->session()->invalidate();

    return redirect()->route('access.login');
}

    /**
     * @param Request $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
    public function postEditWidgetSettingItem(Request $request, BaseHttpResponse $response)
    {
        try {
            $widget = $this->widgetRepository->getFirstBy([
                'name' => $request->input('name'),
            ]);

            if (!$widget) {
                return $response
                ->setError()
                ->setMessage(trans('core/dashboard::dashboard.widget_not_exists'));
            }
            $widgetSetting = $this->widgetSettingRepository->firstOrCreate([
                'widget_id' => $widget->id,
                'user_id'   => $request->user()->getKey(),
            ]);
            $widgetSetting->settings = array_merge((array)$widgetSetting->settings, [
                $request->input('setting_name') => $request->input('setting_value'),
            ]);
            $this->widgetSettingRepository->createOrUpdate($widgetSetting);
        } catch (Exception $ex) {
            return $response
            ->setError()
            ->setMessage($ex->getMessage());
        }

        return $response;
    }

    /**
     * @param Request $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
    public function postUpdateWidgetOrder(Request $request, BaseHttpResponse $response)
    {
        foreach ($request->input('items', []) as $key => $item) {
            $widget = $this->widgetRepository->firstOrCreate([
                'name' => $item,
            ]);
            $widgetSetting = $this->widgetSettingRepository->firstOrCreate([
                'widget_id' => $widget->id,
                'user_id'   => $request->user()->getKey(),
            ]);
            $widgetSetting->order = $key;
            $this->widgetSettingRepository->createOrUpdate($widgetSetting);
        }

        return $response->setMessage(trans('core/dashboard::dashboard.update_position_success'));
    }

    /**
     * @param Request $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
    public function getHideWidget(Request $request, BaseHttpResponse $response)
    {
        $widget = $this->widgetRepository->getFirstBy([
            'name' => $request->input('name'),
        ], ['id']);
        if (!empty($widget)) {
            $widgetSetting = $this->widgetSettingRepository->firstOrCreate([
                'widget_id' => $widget->id,
                'user_id'   => $request->user()->getKey(),
            ]);
            $widgetSetting->status = 0;
            $widgetSetting->order = 99 + $widgetSetting->id;
            $this->widgetRepository->createOrUpdate($widgetSetting);
        }

        return $response->setMessage(trans('core/dashboard::dashboard.hide_success'));
    }

    /**
     * @param Request $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
    public function postHideWidgets(Request $request, BaseHttpResponse $response)
    {
        $widgets = $this->widgetRepository->all();
        foreach ($widgets as $widget) {
            $widgetSetting = $this->widgetSettingRepository->firstOrCreate([
                'widget_id' => $widget->id,
                'user_id'   => $request->user()->getKey(),
            ]);
            if (array_key_exists($widget->name,
                $request->input('widgets', [])) && $request->input('widgets.' . $widget->name) == 1) {
                $widgetSetting->status = 1;
                $this->widgetRepository->createOrUpdate($widgetSetting);
            } else {
                $widgetSetting->status = 0;
                $widgetSetting->order = 99 + $widgetSetting->id;
                $this->widgetRepository->createOrUpdate($widgetSetting);
            }
        }

        return $response
        ->setNextUrl(route('dashboard.index'))
        ->setMessage(trans('core/dashboard::dashboard.hide_success'));
    }

    public  function  get_properties_child(Request $request)
    {
        $rules=[

            'id'  =>'required'
        ];

        $this->validate($request,$rules);

        //dd($request->all());
        //dd("here");
        $data=  DB::table('re_dubai_locations')->where('id',$request->id)->first();


        // $sub_community=$data->subcommunity==$request->title?$data->subcommunity:null;

        // $community=$data->community==$request->title?$data->community:null;


        // $property=$data->property==$request->title?$data->property:null;

        $type=$request->type;

        if($type == 'community')
        {
            $community = $request->title;
            $sub_communites = DB::table('re_dubai_locations')->select('id', 'subcommunity')->where('community',$community)->orderBy('subcommunity')->get()->unique('subcommunity');

            $properties = DB::table('re_dubai_locations')->select('id', 'property')->where('community',$community)->orderBy('property')->get()->unique('property');
            $response['type']=$type;
            $response['sub_communites']=$sub_communites;
            $response['properties']=$properties;

            $lat='';
            $longitude='';

            if($sub_communites->count() ==0 &&  $properties->count()==0   )
            {
                $lat=$data->lat;
                $longitude=$data->long;

            }

            $response['lat']=$lat;

            $response['longitude']=$longitude;




        }

        if($type == 'subcommunity')
        {
            $sub_community = $request->title;
            $communites = DB::table('re_dubai_locations')->select('community')->where('subcommunity',$sub_community)->first();
            $comm_name = $communites->community;


            $sub_communites = DB::table('re_dubai_locations')->select('id', 'subcommunity')->where('community',$comm_name)->get()->unique('subcommunity');

            $properties = DB::table('re_dubai_locations')->select('id', 'property')->where('subcommunity',$sub_community)->where('property', '!=', '')->get();

            $lat="";
            $longitude="";


            if($properties->count()==0)
            {
                //subcommunity-lat-long
                $lat=$data->lat;
                $longitude=$data->long;



            }

            $response['type']=$type;
            $response['communites']=$communites;
            $response['comm_name']=$comm_name;
            $response['sub_communites']=$sub_communites;
            $response['properties']=$properties;
            $response['lat']=$lat;
            $response['longitude']=$longitude;
        }

        if($type == 'property')
        {
            $property = $request->title;

            $communites = DB::table('re_dubai_locations')->select('community')->where('property',$property)->first();

            $comm_name = $communites->community;

            $sub_communites = DB::table('re_dubai_locations')->select('id', 'subcommunity')->where('community',$comm_name)->get()->unique('subcommunity');

            $sub_community_name = DB::table('re_dubai_locations')->select('id', 'subcommunity')->where('property',$property)->first();
            $sub_community_name = $sub_community_name->subcommunity;

            $properties = DB::table('re_dubai_locations')->select('id', 'property')->where('subcommunity',$sub_community_name)->get()->unique('property');
            // exit;

            //subcommunity-lat-long
            //dd($request->all());
            $lat=$data->lat;
            $longitude=$data->long;
            $response['type']=$type;
            $response['communites']=$communites;
            $response['comm_name']=$comm_name;
            $response['sub_communites']=$sub_communites;
            $response['sub_community_name']=$sub_community_name;
            $response['properties']=$properties;

            $response['lat']=$lat;
            $response['longitude']=$longitude;
        }



        return  response()->json($response);


    }


    public function admin_property_list(Request $request, BaseHttpResponse $response){


        $agents = Agent::orderBy('name','asc')->limit(250)->get();
        $subcomms = DubaiLocations::select('subcommunity')->orderBy('subcommunity','asc')->groupBy('subcommunity')->get();
        // var_dump($subcomms);exit;

        $role = Auth::user()->roles[0]->slug;
        if($role =='agent' || $role == 'sub-admin'){
            $agents = Agent::where('id', Auth::user()->agent_id )->orderBy('name','asc')->limit(250)->get();
            $properties = Property::where('agent_id', Auth::user()->agent_id)->orderBy('id','desc')->with('agent','category')->paginate(20);
        }
        else
            $properties = Property::orderBy('id','desc')->with('agent','category')->paginate(20);

        $ppts = Property::All();

        /*foreach ($ppts as $property) {
            $images = array();
            foreach ($property->images as $image) {
                $uploaded = $image;
                $jpg_file = $this->convert_to_jpg($image);
                if(!empty($jpg_file)){
                    $pathinfo = pathinfo($jpg_file);
                // print_r($pathinfo);
                    $images[] = 'properties/'.$pathinfo['basename'];
                }
            }
            $property->images =  json_encode($images);
            $property->save();
            // exit;
        }*/
        // exit;

        $categories = Category::all();

        return view('core/dashboard::list_admin',compact('properties','agents','categories', 'subcomms'));  

    }
    public function import_properties(){
        return view('core/dashboard::admin_import_properties');
    }
    public function import_properties_excel(Request $request, BaseHttpResponse $response){
        
        try {
           // Initiate the import process
           Excel::import(new PropertiesImport(), $request->file('ex_file'));
           // Return success message
           return $response
           ->setMessage('Import process started successfully. Properties are being processed in the background.')
           ->setPreviousUrl(url()->previous());

        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Property import failed: ' . $e->getMessage());

            // Return error message
            return $response
                ->setError()
                ->setMessage('Failed to start import: ' . $e->getMessage())
                ->setPreviousUrl(url()->previous());
        }

        // Excel::import(new PropertiesImport,request()->file('ex_file'));
        // return back();
    }

    public function admin_property_create(){

        $categories = Category::all();
        $role = Auth::user()->roles[0]->slug;
        $agents = Agent::orderBy('name')->get();
        // dd(Auth::user()->id);
        if($role == 'agent' || $role == 'sub-admin'){
            // dd(Auth::user());
            $agents = Agent::where('id', Auth::user()->agent_id)->get();
            // dd($agents);
        }

        $communities = DubaiLocations::select('community','id')->orderBy('community')->get()->unique('community');
        $subcommunities = DubaiLocations::select('community', 'subcommunity','id')->orderBy('community')->orderBy('subcommunity')->get()->unique('subcommunity');
        $property_locations = DubaiLocations::select('community', 'subcommunity', 'property','id')->where('property', '!=', '')->orderBy('community')->orderBy('subcommunity')->orderBy('property')->get();
        $features = Feature::orderBy('name')->get()->unique('name');

        return view('core/dashboard::admin_add_properties',compact('categories','features', 'agents', 'communities', 'subcommunities', 'property_locations','role'));
    }

    /**
     * @return PropertyInterface
     */
    public function bookings()
    {
        $role = Auth::user()->role_id;
        if($role == 5){
            $user = Auth::user()->id;
            $properties = DB::table('bookings')
            ->join('re_properties', 'bookings.property_id', '=', 're_properties.id')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->where('bookings.user_id', '=', $user)
            ->select('bookings.*', 're_properties.name','re_properties.Property_Ref_No','users.username')
            ->get();
            return view('core/dashboard::client_bookings',compact('properties'));
        }else {
            $users = Auth::user()->agent_id;
            $properties = DB::table('bookings')
            ->join('re_properties', 'bookings.property_id', '=', 're_properties.id')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->where('re_properties.agent_id', '=', $users)
            ->select('bookings.*', 're_properties.name', 're_properties.Property_Ref_No', 'users.username')
            ->get();
            return view('core/dashboard::agents',compact('properties'));
        }
//        dd($properties);
        

    }
    public function offers()
    {
        $role = Auth::user()->role_id;
        // exit;

        if($role == 5){
            $user = Auth::user()->id;
            $properties = DB::table('offers')
            ->join('re_properties', 'offers.property', '=', 're_properties.id')
            ->join('users', 'offers.user_id', '=', 'users.id')
            ->where('offers.user_id', '=', $user)
            ->select('offers.*', 're_properties.name','re_properties.Property_Ref_No','users.username')
            ->get();
            return view('core/dashboard::client_offers',compact('properties'));
        }else{
            $user = Auth::user()->agent_id;
            $properties = DB::table('offers')
            ->join('re_properties', 'offers.property', '=', 're_properties.id')
            ->join('users', 'offers.user_id', '=', 'users.id')
            ->where('re_properties.agent_id', '=', $user)
            ->select('offers.*', 're_properties.name','re_properties.Property_Ref_No','users.username')
            ->get();
            return view('core/dashboard::agent_offer',compact('properties'));
        }
        

    }


    public function favorites()
    {
        $role = Auth::user()->role_id;
        // exit;

        if($role == 5){
            $user = Auth::user()->id;
            // $properties = DB::table('favourite_properties')
            $properties = Property::join('favourite_properties', 'favourite_properties.property_id', '=', 're_properties.id')
            ->where("favourite_properties.user_id", Auth::user()->id)
            ->select('re_properties.*')
            ->get();
            return view('core/dashboard::client_favorites',compact('properties'));
        }else{
        }
        

    }



    /**
     * @return PropertyInterface
     */
    public function agentoffers(Request $request)
    {

        $offers = Offer::find($request->prop_id_modal);
        $offers->update(['agent_offer' => $request->agent_offer]);
    }
    public function rejectOffer(Request $request)
    {
        $offers = Offer::find($request->pro);
        $offers->update(['agent_status' => 2]);
        return redirect()->back();
    }

    public function acceptOffer(Request $request)
    {
        $offers = Offer::find($request->pro);
        $offers->update(['agent_status' => 1]);
        return redirect()->back();

    }

    public function admin_save_property(PropertyRequest $request){
        $default_image = '';
        if($request->has('default_image')){
            $imgd = explode('image',$request->has('default_image'));
            $dm = $imgd[0]-1;
        }else{
            $dm = NULL;
        }

        $new = $this->propertyRepository->getModel();
        $new = $new->fill($request->input());


        if($request->completion_status == 'off_plan'){
            
            //Floor Plans Upload
            if(isset($request->fp_url)){
                $new->floor_plans = json_encode([$request->floor_plans]);
            }else{
                $plan_array = array();
                // Upload FP Files if any
                if(isset($request->fp_files)){
                    $files = $request->fp_files;
                    if (sizeof($files) > 0){
                        $destinationPath = public_path()."/storage/floorplans/";
                        foreach($files as $index=>$f){
                            $planname = uniqid().'.pdf';
                            if($f->move(public_path('/storage/floorplans'), $planname)){
                                $plan = 'floorplans/'.$planname;
                                array_push($plan_array,$plan);
                            }
                        }
                    }

                }
                // dd($plan_array);
                if(!empty($plan_array)){
                    $new->floor_plans = json_encode($plan_array);
                }
            }


            //Payment Plan Upload
            if(isset($request->pp_url)){
                $new->payment_plans = json_encode([$request->payment_plans]);
            }else{
                $plan_array = array();
                // Upload FP Files if any
                if(isset($request->fp_files)){
                    $files = $request->pp_files;
                    if (sizeof($files) > 0){
                        $destinationPath = public_path()."/storage/paymentplans/";
                        foreach($files as $index=>$f){
                            $planname = uniqid().'.pdf';
                            if($f->move(public_path('/storage/paymentplans'), $planname)){
                                $plan = 'paymentplans/'.$planname;
                                array_push($plan_array,$plan);
                            }
                        }
                    }

                }
                if(!empty($plan_array)){
                    $new->payment_plans = json_encode($plan_array);
                }
            }


            //Brochures Upload
            if(isset($request->b_url)){
                $new->brochures = json_encode([$request->brochures]);
            }else{
                $plan_array = array();
                // Upload FP Files if any
                if(isset($request->b_files)){
                    $files = $request->b_files;
                    if(is_array(!$files))
                        $files[] = $files;
                    // dd($files);
                    if (count($files) > 0){
                        $destinationPath = public_path()."/storage/brochures/";
                        foreach($files as $index=>$f){
                            $planname = uniqid().'.pdf';
                            if($f->move(public_path('/storage/brochures'), $planname)){
                                $plan = 'brochures/'.$planname;
                                array_push($plan_array,$plan);
                            }
                        }
                    }

                }
                if(!empty($plan_array)){
                    $new->brochures = json_encode($plan_array);
                }
            }

            $new->starting_price = $request->starting_price;
            $new->area_from = $request->area_from;
        }



        //dd($request->all());




        //dd($request->all());
        $files = $request->images;


        $images_array = [];
        if(isset($request->images)){


            if (sizeof($files) > 0)
            {

                //dd(sizeof($files));
                $destinationPath = public_path()."/storage/properties/";
                $alength = 0; // This is to check default image
                $default_image = '';
                // echo $request->default;
                // exit;
                foreach($files as $index=>$f){



                    $imageName = uniqid().'.jpg';//.$f->extension();


                    if($f->move(public_path('/storage/properties'), $imageName)){
                        $picture = 'properties/'.$imageName;
                        if($request->default == $alength)
                            $default_image=$picture;
                        array_push($images_array,$picture);

                        $uploaded = 'storage/properties/'.$imageName;
                        //return $uploaded;

                        $new_image_path = 'storage/properties/'.$imageName;

                        $wtrmk=public_path('/storage/').'color-logo-wm.png';
                        // latest carrurnt try

                        self::add_watermark_to_image($uploaded, $wtrmk, $new_image_path);




                    }
                    $alength++;
                }
            }
        }

        $all_images = json_encode($images_array);
        //dd($all_images);
        if(empty($dm)){
            $dfimg = NULL;
        }else{
            $dfimg = $images_array[$dm];
        }
        // echo $default_image;exit;



        if(isset($request->property) && !empty($request->property)){
            $comm = DubaiLocations::where('id', $request->property)->first();
            $new->name = $comm->property;
            $new->Property_Name = $comm->property;
        }
        else if(isset($request->subcommunity) && !empty($request->subcommunity)){

            //["properties\/5fa6518b56b5b.png","properties\/5fa6518b59c2a.jpeg","properties\/5fa6518b5b45f.jpeg"]


            $comm = DubaiLocations::where('subcommunity', $request->subcommunity)->first();

            $new->name = $comm->subcommunity;
        }
        else
            $new->name = $request->title;

        $new->content = $request->description_name;
        $new->description = $request->description_name;
        //dd($all_images);






        $new->images = $all_images;
        $new->default_image = $default_image;
        //dd($default_image);
        $new->project_id = 0;
        $is_featured=($request->is_featured==1)?1:0;
        $new->is_featured=$is_featured;

        $show_home=($request->show_home==1)?1:0;
        $new->show_home=$show_home;

        $generic_feed=($request->generic_feed==1)?1:0;
        $new->generic_feed=$generic_feed;

        $bayut_feed=($request->bayut_feed==1)?1:0;
        $new->bayut_feed=$bayut_feed;

        $dubizzle_feed=($request->dubizzle_feed==1)?1:0;
        $new->dubizzle_feed=$dubizzle_feed;

        // $new->furnish_type=$request->furnishing_type;
        $new->number_bedroom = $request->no_of_bedrooms;
        $new->number_bathroom = $request->no_of_bathrooms;
        $new->number_floor = NULL;
        $new->square = $request->total_plot_size;

        $new->permit_number=$request->permit_number;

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
        $new->rent_cycle=$request->price_type;
        $new->price_unit = NULL;
        if($request->property_type == 'sale')
            $new->status = 'sale';

        if($request->property_type == 'rent')
            $new->status = 'renting';

        if(isset($request->afp))
            $new->price = -3250;

        $new->description = $request->description_name;
        $new->currency_id = 1;
        $new->city_id = 1;
        $new->period = isset($request->price_type)?$request->price_type:'month';
        $new->author_id = NULL;
        $new->author_type = 'Botble\ACL\Models\User';
        $new->category_id = $request->type;
        $new->type = $request->property_type;
        $new->purpose = ucfirst($request->property_type);

        if($request->has('status_type')){
            if((Auth::user()->roles[0]->slug=='admin'))
            {
                // echo 'yes admin';
                // echo $request->status_type;
                // exit;
                if($request->status_type==1){
                    $new->moderation_status = 'approved';
                    if(empty($new->Property_Ref_No)){
                        // Generate reference number.
                        $pref = '';
                        // echo $new->purpose;

                        if($new->purpose == 'Rent') {
                            $pref = Property::WhereRaw("Property_Ref_No LIKE 'AS-R-%'")->max('Property_Ref_No');
                            if(!empty($pref)){
                                $pref = ++$pref;
                            }
                            else
                                $pref = 'AS-R-0001';

                        }
                        else if($new->purpose == 'Sale') {
                            $pref = Property::WhereRaw("Property_Ref_No LIKE 'AS-S-%'")->max('Property_Ref_No');
                            if(!empty($pref)){
                                $pref = ++$pref;
                            }
                            else
                                $pref = 'AS-S-0001';
                        }

                        $new->Property_Ref_No = $pref;
                        // exit;
                    }
                }else{
                    $new->moderation_status = 'pending';
                }


            }else{
                $new->moderation_status = 'pending';


            }

        } else{
            $new->moderation_status = 'pending';
        }

        $new->expire_date = NULL;
        $new->unit_number=$request->unit_number;
        $new->auto_renew = 0;
        $new->never_expired = 1;
        $new->agent_id = $request->agent_id;
        $new->ad_type = ucfirst($request->property_type);
        $new->Unit_Type = NULL;
        $new->Unit_Model = 0;
        $new->Primary_View = "";
        $new->notes = $request->notes;
        $new->Unit_Builtup_Area = 0;

        if(isset($request->community) && !empty($request->community)){
            $comm = DubaiLocations::where('community', $request->community)->first();
            $new->Community = $comm->community;
            $new->location = $new->Community. ', Dubai';
        }
        if(isset($request->subcommunity) && !empty($request->subcommunity)){
            $comm = DubaiLocations::where('subcommunity', $request->subcommunity)->first();
            $new->subcommunity = $comm->subcommunity;
        }


        $new->Exclusive = NULL;


        // $new->Property_Ref_No = $request->reference;
        $new->Unit_Reference_No = 3;
        $new->No_of_Rooms = $request->no_of_bedrooms;
        $new->long = ltrim($request->long);
        $new->lat = ltrim($request->lat);
        $new->title = $request->title;
        $new->purpose = ucfirst($request->property_type);
        if($request->status == 'renting')
            $new->completion_status = 'completed_property';
        else
            $new->completion_status = $request->completion_status;

        //Handle Offplan Feautures
        if($new->completion_status == 'off_plan'){
            $new->per_sqft = $request->per_sqft;
            $new->bedroom_option = $request->bedroom_option;
            $new->bedroom_option = $request->bedroom_option;
            $new->dld_waiver = $request->dld_waiver;
            $new->service_fee_waiver = $request->service_fee_waiver;
            $new->completion_date = $request->completion_date;
            // $new->floor_plans =  json_encode(explode(",", $request->floor_plans));
            $new->video = $request->video;

            if(!empty($request->installment) && count($request->installment) > 0){

                $installment = $request->installment;
                $milestone = $request->milestone;
                $milestone_due = $request->milestone_due;
                $payment = $request->payment;

                $new->installments = count($request->installment);
                $new->installment_details = implode("\n", $request->installment);
                $new->milestones = implode("\n", $request->milestone);
                $new->milestones_due = implode("\n", $request->milestone_due);
                $new->milestone_payments = implode("\n", $request->payment);



            }
        }
        //





        //["properties\/download.jpg","properties\/img_mountains.jpg","properties\/download.jpg","properties\/img_mountains.jpg","properties\/download.jpg","properties\/img_mountains.jpg","properties\/img_snow_wide.jpg","properties\/download.jpg","properties\/img_mountains.jpg","properties\/img_snow_wide.jpg"]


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
        if($request->furnishing_type == 'Yes')
        {


            $furnish_type = 1;
        }
        if($request->furnishing_type == 'No'){
            $furnish_type = 0;
        }
        if($request->furnishing_type == 'Partly')
        {
            $furnish_type = 2;
        }
        if(isset($furnish_type))
            $new->furnish_type= $furnish_type;

        /*                if(isset($request->xml_feed))
                            $new->xml_feed = $request->xml_feed;
                        else
                        $new->xml_feed = 0;*/


                        if($request->has('xml_feed')){

                            if($request->xml_feed==1){
                                $new->xml_feed = 1;
                            }else{
                                $new->xml_feed = 0;
                            }

                        } else{
                            $new->xml_feed = 0;
                        }


        // $new->save();
                        $this->propertyRepository->createOrUpdate($new);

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

                        DB::table('language_meta')->insert(
                            array(
                                'reference_id'     =>   $new->id,
                                'lang_meta_code'     =>   'en_US',
                                'reference_type'   =>   'Botble\RealEstate\Models\Property',
                                'lang_meta_origin' => 'df1db3ffb99b7de92e9aae1da37da0a4'
                            )
                        );
        // echo 'pink';exit;
                        PropertyTempImages::where('key_s',1)->delete();
                        Session::flash('success','New property added');
                        return redirect()->route('admin/properties');

                    }



                    public static function add_watermark_to_image($uploaded,$wtrmk,$new_image_path){

                        $img = Image::make(public_path($uploaded))->encode('jpg', 75);
                        $percentage = 20;
                        $width = $img->width();
                        $width20 = ($percentage / 100) * $width;
                        // echo 'he';
                                        $height = $img->height();
                                        $height20 = ($percentage / 100) * $height;
                        // echo 'whhe';
                                    
                                        $wm_img = Image::make($wtrmk)->encode('png', 75);
                        // resize the image to a width of 300 and constrain aspect ratio (auto height)
                                        $wm_img->resize($width20, null, function ($constraint) {
                                            $constraint->aspectRatio();
                                        });
                        // echo $width = $wm_img->width();
                        // echo 'whhe';
                        // echo $height = $wm_img->height();
                        // exit;
                        $img->insert($wm_img, 'center');

                        $path_info = pathinfo($new_image_path);
                        // dd($path_info);
                                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'.jpg', 80, 'jpg');
                                        $img->resize(250, null, function ($constraint) {
                                            $constraint->aspectRatio();
                                        });
                                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-250'.'.jpg', 80, 'jpg');
                                        $img->resize(261, null, function ($constraint) {
                                            $constraint->aspectRatio();
                                        });
                                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-261'.'.jpg', 80, 'jpg');
                                        $img->resize(225, null, function ($constraint) {
                                            $constraint->aspectRatio();
                                        });
                                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-225'.'.jpg', 80, 'jpg');
                                    
                                        $img->resize(225, null, function ($constraint) {
                                            $constraint->aspectRatio();
                                        });
                                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-225'.'.jpg', 80, 'jpg');
                                    
                                        $img->resize(150, 150);
                                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-150x150'.'.jpg', 80, 'jpg');
                                        $img->resize(180, 180);
                                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-180x180'.'.jpg', 80, 'jpg');
                        // exit;
                        // unlink($new_image_path);
                        // exit;
                        // echo $new_image_path
                    }

                    public static function generate_thumbs($uploaded){
                        $uploaded = 'storage/'.$uploaded;
                        $path_info = pathinfo($uploaded);
                        if(file_exists(public_path($path_info['dirname'].'/'.$path_info['filename']).'-250'.'.jpg')){
                            echo $uploaded." = \n";
                            return;
                        }
                        $img = Image::make(public_path($uploaded))->encode('jpg', 75);
                        

                        $img->resize(250, null, function ($constraint) {
                            $constraint->aspectRatio();
                        });

                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-250'.'.jpg', 80, 'jpg');
                        $img->resize(261, null, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-261'.'.jpg', 80, 'jpg');
                        $img->resize(225, null, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-225'.'.jpg', 80, 'jpg');

                        $img->resize(150, 150);
                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-150x150'.'.jpg', 80, 'jpg');
                        $img->resize(180, 180);
                        $img->save(public_path($path_info['dirname'].'/'.$path_info['filename']).'-180x180'.'.jpg', 80, 'jpg');
                        
                    }



                    public static function generate_banner_image($uploaded){
                        $uploaded = 'storage/'.$uploaded;
                        $fullPath = public_path($uploaded);
                        if (!File::exists($fullPath)) {
                            return null;
                        }

                        $path_info = pathinfo($uploaded);
                        $outputFileName = $path_info['filename'] . '-370x200.jpg';
                        $outputRelativePath = $path_info['dirname'] . '/' . $outputFileName;
                        $outputFullPath = public_path($outputRelativePath);

                        // If already exists, skip processing
                        if (File::exists($outputFullPath)) {
                            return $outputRelativePath;
                        }

                         // Resize and save
                        $img = Image::make($fullPath)->fit(370, 200); // Fit to 370x200
                        $img->save($outputFullPath, 80, 'jpg');

                        // return $outputRelativePath;
                        return Str::replaceFirst('storage/', '', $outputRelativePath);
                    }


                    public function generateThumbs(){
                        $properties = Property::WhereRaw('images is NOT NULL')->get();
                        echo count($properties); 
                        if(count($properties) > 0){
                            foreach ($properties as $property) {
                                foreach ($property->images as $image) {
                                    if(file_exists(public_path('storage/'.$image)))
                                        $this->generate_thumbs($image);

                                }
                            }
                        }
                    }


                    public function convert_to_jpg($image_path){
                        if(file_exists(public_path('storage/'.$image_path))){
                            try{
                                $img = Image::make(public_path('storage/'.$image_path));

                                $path_info = pathinfo($image_path);
                // dd($path_info);
                                $jpg_file = 'storage/'.$path_info['dirname'].'/'.$path_info['filename'].'.jpg';

                                $img->save(public_path($jpg_file), 80, 'jpg');
                // unlink('storage/'.$image_path);
                // exit;
                // echo $new_image_path
                                return $jpg_file;
                            }catch(Exception $e){
                                echo 'Exception';
                // exit;
                            }

                        }
                        return '';
                    }

                    public function bulk_actions(Request $request){
                        $upd = '';
                        if($request->action && !empty($request->action)){
                            // dd($request);
                            $action = $request->action;
                            switch ($action) {
                                case 'delete':
                                Property::whereIn('id',$request->checkbox)->delete();
                                $upd = 'Deleted Successfully';
                                    // code...
                                break;
                                case 'publish':
                                $upd = 'Published Successfully';
                                foreach ($request->checkbox as $id) {
                                    $this->admin_publish_property($id);
                                }
                                /*Property::whereIn('id',$request->checkbox)->update(['moderation_status' => 'approved']);*/
                                    // code...
                                break;
                                case 'unpublish':
                                $upd = 'Unpublished Successfully';
                                Property::whereIn('id',$request->checkbox)->update(['moderation_status' => 'pending']);
                                    // code...
                                break;
                            }

                        }
                        Session::flash('success',$upd);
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

                        $data = explode(',',$request->data[0]);

                        $f1 = $data[0];
                        $f2 = $data[1];

                        $swap1 = explode('image', $f1);
                        $swap2 = explode('image', $f2);

                        $s1 = $swap1[1];
                        $s2 = $swap2[1];

                        $arranged = PropertyTempImages::where('key_s',1)->get();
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


            /*
                             $locs = DubaiLocations::
                     // $query = $_GET['query'];
                             WhereRaw("community LIKE '%".ucwords($_GET['query'])."%'")
                             ->orWhereRaw("subcommunity LIKE '%".ucwords($_GET['query'])."%'")
                             ->orWhereRaw("property LIKE '%".ucwords($_GET['query'])."%'")
                             ->get();*/



                             $string = $_GET['query'];
                             $locs1 = DubaiLocations::WhereRaw("community LIKE '%".$string."%'")->get();
                             $locs2 = DubaiLocations::WhereRaw("subcommunity LIKE '%".$string."%'")->get();
                             $locs3 = DubaiLocations::WhereRaw("property LIKE '%".$string."%'")->get();

                             $matched_array = array();
                             $all_vals = array();
                             if(!empty($locs1)){
                                foreach ($locs1 as $location) {
                    /* if( strpos($location->community, $_GET['query']) !== false ){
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
                     }*/

                     if(!in_array($location->community, $all_vals)){
                        $matched_array[] = array($location->community, 'community', $location->id);
                        $all_vals[] = $location->community;
                    }

                    if(!in_array($location->subcommunity, $all_vals)){
                        // $matched_array[] = array($location->subcommunity, 'subcommunity', $location->id);
                        // $all_vals[] = $location->subcommunity;
                    }

                    if(!in_array($location->property, $all_vals)){
                        // $matched_array[] = array($location->property, 'property', $location->id);
                        // $all_vals[] = $location->property;
                    }



                }
            }


            if(!empty($locs2)){
                foreach ($locs2 as $location) {/*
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
                    */

                        if(!in_array($location->community, $all_vals)){
                        // $matched_array[] = array($location->community, 'community', $location->id);
                        // $all_vals[] = $location->community;
                        }

                        if(!in_array($location->subcommunity, $all_vals)){
                            $matched_array[] = array($location->subcommunity, 'subcommunity', $location->id);
                            $all_vals[] = $location->subcommunity;
                        }

                        if(!in_array($location->property, $all_vals)){
                        // $matched_array[] = array($location->property, 'property', $location->id);
                        // $all_vals[] = $location->property;
                        }


                    }
                }

                if(!empty($locs3)){
                foreach ($locs3 as $location) {/*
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
                    */



                        if(!in_array($location->community, $all_vals)){
                        // $matched_array[] = array($location->community, 'community', $location->id);
                        // $all_vals[] = $location->community;
                        }

                        if(!in_array($location->subcommunity, $all_vals)){
                        // $matched_array[] = array($location->subcommunity, 'subcommunity', $location->id);
                        // $all_vals[] = $location->subcommunity;
                        }

                        if(!in_array($location->property, $all_vals)){
                            $matched_array[] = array($location->property, 'property', $location->id);
                            $all_vals[] = $location->property;
                        }

                    }
                }
            // sort($matched_array);
                echo json_encode($matched_array);
                exit();
            }
        }


        public function admin_property_edit($id){

            $property = Property::where('id',$id)->first();
            $agents = Agent::all();
            $role = Auth::user()->roles[0]->slug;
            $agents = Agent::all();
        // dd(Auth::user()->id);
            if($role == 'agent' || $role == 'sub-admin'){
            // dd(Auth::user());
                $agents = Agent::where('id', Auth::user()->agent_id)->get();
            // dd($agents);
            }
            $property_features = DB::table('re_property_features')->where('property_id',$id)->join('re_features', 're_features.id', '=', 're_property_features.feature_id')->get();
            $categories = Category::all();
            $features = Feature::get()->unique('name');


            $communities = DubaiLocations::select('community','id')->orderBy('community')->get()->unique('community');
            $subcommunities = DubaiLocations::select('community', 'subcommunity','id')->orderBy('community')->orderBy('subcommunity')->get()->unique('subcommunity');
            $property_locations = DubaiLocations::select('community', 'subcommunity', 'property','id')->where('property', '!=', '')->orderBy('community')->orderBy('subcommunity')->orderBy('property')->get();

            return view('core/dashboard::admin_edit_properties',compact('categories','features','property','property_features','agents','communities','subcommunities','property_locations'));

        }


        public function admin_property_update(Request $request){

            $files = $request->images;
            $qr_code = $request->qr_code;
       

        // dd($request->images);exit;
            $new = Property::where('id',$request->form_key)->first();

            $default_image=$new->default_image;

            if(isset($request->qr_code)){
                $existing_qr_code = $request->existing_qr_code;
                $qr_images_array=$existing_qr_code;
                $qrimageName = uniqid().'.jpg';//.$f->extension();
                $qr_code->move(public_path('/storage/property-qr-images'), $qrimageName);
                $pictureQr = 'property-qr-images/'.$qrimageName;
                $new->qr_code = $pictureQr;
            }
        // $images_array = [];
            if(isset($new->images)){
                if(isset($request->images))
                    $files = $request->images;
                if(is_array($files) && count($files) > 0)
            {
            

                    $existing_images = $request->existing_images;
                    $images_array=$existing_images;
                    if(!is_array($images_array))
                        $images_array = array();
                    $total_images = count($files);
                    if(!empty($existing_images)){
                        $total_images += count($existing_images);
                    }else{
                        $existing_images = array();
                    }



                    foreach($files as $index=>$f){


                    // dd($request->all());


                    $imageName = uniqid().'.jpg';//.$f->extension();

                    $f->move(public_path('/storage/properties'), $imageName);

                    $picture = 'properties/'.$imageName;
                    array_push($images_array, $picture);
                    if(count($existing_images) > 0)
                    {
                        if(isset($request->default)){
                            if($request->default <= count($existing_images)){
                                //Default image is in existing images.
                                $default_image = $images_array[$request->default];
                                // exit;
                            }
                        }
                        if($index - count($existing_images) == $request->default)
                        {
                            $default_image=$picture;
                        }
                    }else{
                        if($index==$request->default)
                        {
                            $default_image=$picture;
                        }
                    }


                    $uploaded = 'storage/properties/'.$imageName;
                    //return $uploaded;

                    $new_image_path = 'storage/properties/'.$imageName;

                    $wtrmk=public_path('/storage/').'color-logo-wm.png';

                    // latest carrurnt try
                    self::add_watermark_to_image($uploaded, $wtrmk, $new_image_path);
                    echo $new_image_path;
                    }

                    // $existing_images = array_merge($existing_images,$images_array);
                    // $images_array = $existing_images;
                    $all_images = json_encode($images_array);
                    // print_r($all_images);exit;

                    $new->images = $all_images;

            }
            else{
                // dd($request->existing_images);
                if(isset($request->existing_images)){
                    foreach($request->existing_images    as  $index  =>$img)
                    {
                    // echo $index;
                    // echo '='.$request->default;
                        if($index==$request->default)
                        {
                            $default_image=$img;
                        }

                    }
                    $existing_images = $request->existing_images;
                // $existing_images = array_merge($existing_images,$images_array);
                // $images_array = $existing_images;
                    $all_images = json_encode($existing_images);
                    $new->images = $all_images;
                    $new->default_image = $default_image;
                }
                // dd($all_images);exit;
                // exit;

            }
        }

// exit;
        if(isset($request->property) && !empty($request->property)){
            $comm = DubaiLocations::where('id', $request->property)->first();
            if($comm && isset($comm->property)){
                $new->name = $comm->property;
                $new->Property_Name = $comm->property;}
            }
            else if(isset($request->subcommunity) && !empty($request->subcommunity)){

            //["properties\/5fa6518b56b5b.png","properties\/5fa6518b59c2a.jpeg","properties\/5fa6518b5b45f.jpeg"]


                $comm = DubaiLocations::where('subcommunity', $request->subcommunity)->first();

                $new->name = $comm->subcommunity;
            }
            else
                $new->name = $request->title;


            $new->project_id = 0;
            $new->number_bedroom = $request->no_of_bedrooms;
            $new->number_bathroom = $request->no_of_bathrooms;

            $is_featured=($request->is_featured==1)?1:0;
            $new->is_featured=$is_featured;

            $new->new_launch = $request->new_launch;

            $show_home=($request->show_home==1)?1:0;
            $new->show_home=$show_home;

            $generic_feed=($request->generic_feed==1)?1:0;
            $new->generic_feed=$generic_feed;

            $bayut_feed=($request->bayut_feed==1)?1:0;
            $new->bayut_feed=$bayut_feed;

            $dubizzle_feed=($request->dubizzle_feed==1)?1:0;
            $new->dubizzle_feed=$dubizzle_feed;


            $new->permit_number=$request->permit_number;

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
            // echo $new->price;exit;
            }
            $new->price_unit = NULL;
            if($request->property_type == 'sale')
                $new->status = 'selling';

            if($request->property_type == 'rent')
                $new->status = 'renting';
            $new->default_image = $default_image;
        // echo $default_image;
        // exit;;
            $new->description = $request->description_name;
            $new->content_bayut = $request->content_bayut;
            $new->content_property_finder = $request->content_property_finder;
            $new->content_dubizzle = $request->content_dubizzle;
            $new->currency_id = 1;
        //$new->rent_cycle=$request->price_type;
            $new->city_id = 1;
            $new->period = isset($request->price_type)?$request->price_type:'month';
            $new->author_id = NULL;
            $new->author_type = 'Botble\ACL\Models\User';
            $new->category_id = $request->type;
            $new->type = $request->property_type;
            $new->notes = $request->notes;
            $new->purpose = ucfirst($request->property_type);
            if($request->has('status_type')){
                if((Auth::user()->roles[0]->slug=='admin'))
                {

                    if($request->status_type==1){
                        $new->moderation_status = 'approved';
                        if(empty($new->Property_Ref_No)){
                        // Generate reference number.
                            $pref = '';

                            if($new->purpose == 'Rent') {
                                $pref = Property::WhereRaw("Property_Ref_No LIKE 'AS-R-%'")->max('Property_Ref_No');
                                if(!empty($pref)){
                                    $pref = ++$pref;
                                }
                                else
                                    $pref = 'AS-R-0001';
                            }
                            else if($new->purpose == 'Sale') {
                                $pref = Property::WhereRaw("Property_Ref_No LIKE 'AS-S-%'")->max('Property_Ref_No');
                                if(!empty($pref)){
                                    $pref = ++$pref;
                                }
                                else
                                    $pref = 'AS-S-0001';
                            }

                            $new->Property_Ref_No = $pref;
                        }
                    }else{
                        $new->moderation_status = 'pending';
                    }


                }else{
                    $new->moderation_status = 'pending';


                }

            } else{
                if($request->has('rejcted') || $new->moderation_status == 'rejcted'){
                // echo $new->moderation_status;exit;
                    $new->moderation_status = 'rejected';
                }else{
                    $new->moderation_status = 'pending';
                }
            }
        // exit;
            $new->price_unit = NULL;
            if($request->property_type == 'sale')
                $new->status = 'selling';

            if($request->property_type == 'rent')
                $new->status = 'renting';

            $pref = '';
            if($request->property_type=='rent')
                $new->Cheques = $request->cheques;
        // $new->title = $request->property_name;


        // echo $pref;
        // exit;

            $new->description = $request->description_name;
            $new->content = $request->description_name;
            $new->currency_id = 1;
            $new->city_id = 1;
            $new->period = isset($request->price_type)?$request->price_type:'month';
            $new->author_id = NULL;
            $new->author_type = 'Botble\ACL\Models\User';
            $new->category_id = $request->type;
            $new->type = $request->property_type;

            $new->expire_date = NULL;
            $new->auto_renew = 0;

            $new->unit_number=$request->unit_number;

            $new->never_expired = 1;
            $new->agent_id = $request->agent_id;
            $new->ad_type = ucfirst($request->property_type);
            $new->Unit_Type = NULL;
            $new->Unit_Model = 0;
            $new->Primary_View = "";
            $new->Unit_Builtup_Area = 0;

            if(isset($request->community) && !empty($request->community)){
                $comm = DubaiLocations::where('community', $request->community)->first();
                $new->Community = $comm->community;
                $new->location = $new->Community. ', Dubai';
            }

            if(isset($request->subcommunity) && !empty($request->subcommunity)){
                $comm = DubaiLocations::where('subcommunity', $request->subcommunity)->first();
                $new->subcommunity = $comm->subcommunity;
            }

            $new->Exclusive = NULL;
            if($request->property_type=='rent')
                $new->Cheques = $request->cheques;
        // $new->title = $request->property_name;

            $new->Unit_Reference_No = 3;
            $new->No_of_Rooms = $request->no_of_bedrooms;
            $new->long = ltrim($request->long);
            $new->lat = ltrim($request->lat);
            $new->rent_cycle=$request->price_type;
            $new->title = $request->title;

            if($request->status == 'renting')
                $new->completion_status = 'completed_property';
            else
                $new->completion_status = $request->completion_status;


            if($new->completion_status == 'off_plan'){
                $new->per_sqft = $request->per_sqft;
                $new->bedroom_option = $request->bedroom_option;
                $new->bedroom_option = $request->bedroom_option;
                $new->dld_waiver = $request->dld_waiver;
                $new->service_fee_waiver = $request->service_fee_waiver;
                $new->completion_date = $request->completion_date;
                $new->floor_plans =  json_encode(explode(",", $request->floor_plans));
                $new->video = $request->video;

                if(!empty($request->installment) && count($request->installment) > 0){

                    $installment = $request->installment;
                    $milestone = $request->milestone;
                    $milestone_due = $request->milestone_due;
                    $payment = $request->payment;

                    $new->installments = count($request->installment);
                    $new->installment_details = implode("\n", $request->installment);
                    $new->milestones = implode("\n", $request->milestone);
                    $new->milestones_due = implode("\n", $request->milestone_due);
                    $new->milestone_payments = implode("\n", $request->payment);



                }
            }


            $new->viewings = $request->view;
        // $new->rent_cycle = NULL;
            $new->developer_logo = NULL;
            $new->company = 'Springfield Real Estate';
            $new->Parking = $request->no_of_parking_space;
            $new->price_on_application = $request->price_on_application;
            $new->permit_number = $request->permit_number;
            $new->dewa_number = $request->dewa_number;
            $new->living_type = $request->living_type;
            if($request->furnishing_type == 'Yes')
                $new->furnish_type = 1;
            if($request->furnishing_type == 'No')
                $new->furnish_type = 0;
            if($request->furnishing_type == 'Partly')
                $new->furnish_type = 2;

            if($request->has('xml_feed')){

                if($request->xml_feed==1){
                    $new->xml_feed = 1;
                }else{
                    $new->xml_feed = 0;
                }

            } else{
                $new->xml_feed = 0;
            }
            $new->save();

            $amenties = $request->amenities;

            if(isset($request->amenities)){
                if(sizeof($request->amenities) > 0){
                    DB::table('re_property_features')->where('property_id',$new->id)->delete();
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
// exit;

            event(new UpdatedContentEvent(PROPERTY_MODULE_SCREEN_NAME, $request, $new));

            PropertyTempImages::where('key_s',1)->delete();
            Session::flash('success','Updated');
            return redirect()->route('admin/properties');




        }


        public function admin_remove_image($slug,$id){

            $property = Property::where('id',$id)->first();
            $images = $property->images;

            unset($images[$slug]);
            $images = array_values($images);
            $all_images = json_encode($images);
            $property->images = $all_images;
            $property->save();

            return redirect()->back();

        }

        public function admin_property_delete($id)
        {
            $property = $this->propertyRepository->findOrFail($id);
            $property->features()->detach();
            // $propertyRepository->delete($property);
            $property->delete($property);

            event(new DeletedContentEvent(PROPERTY_MODULE_SCREEN_NAME, request(), $property));
            /*$property = Property::where('id',$id)->delete();*/
            Session::flash('success','Deleted');
            return redirect()->back();
        }


        public function admin_get_property_type(Request $request){

            /*        dd($request);*/
            $b1 = 1;
            $b2 = 1;
            if($request->has('type')){
                if($request->has('property_type')){

                    if($request->type=='residential'){
                        if($request->property_type=='rent'){
                            $b1 = 'rent';
                        }else{
                            $b1 = 'buy';
                        }

                    }else{
                        if($request->property_type=='rent'){
                            $b1 = 'commercial-rent';
                        }else{
                            $b1 = 'commercial-buy';
                        }
                    }
                    $ty = 'single';

                }else{

                    if($request->type=='residential'){
                        $b1 = 'rent';
                        $b1 = 'buy';
                    }else{

                        $b1 = 'commercial-rent';
                        $b1 = 'commercial-buy';
                    }
                    $ty = 'both';

                }

            }

            $categories = Category::get();
            $cat = [];
        // echo $b1;
            foreach($categories as $c){

                if(!empty($c->p_type)){
                    $p_type = $c->p_type;
                    if(empty($p_type)){
                        $p_type = array();
                    }
                    if(!is_array($p_type)){
                        $p_type = json_decode($p_type);
                    }
                    if($ty=='both'){

                        if(in_array($b1,$p_type) || in_array($b2,$p_type)){
                            array_push($cat,$c->id);
                        }

                    }else{

                        if(in_array($b1,$p_type)){
                            array_push($cat,$c->id);
                        }


                    }

                }
            }
        // print_r($cat);

            $category = Category::whereIn('id',$cat)->get();
            return $category;
        }


        public function admin_get_property_type_list(Request $request){

            $type = $request->type;
            $categories = Category::get();
            $cat = [];
            foreach($categories as $c){

                if(!empty($c->p_type)){
                    $p_type = $c->p_type;

                    if(in_array($type,$p_type)){
                        array_push($cat,$c->id);
                    }
                }
            }

            $category = Category::whereIn('id',$cat)->get();
            return $category;
        }


        public function admin_get_property_features(Request $request){
            /*        dd($request);*/
            $b1 = 1;
            $b2 = 1;
            if($request->has('type')){
                if($request->has('property_type') &&  $request->property_type!=null &&  $request->property_type!=NULL){

                    if($request->type=='residential'){
                        if($request->property_type=='rent'){
                            $b1 = 'rent';
                        }else{
                            $b1 = 'buy';
                        }

                    }else{
                        if($request->property_type=='rent'){
                            $b1 = 'commercial-rent';
                        }else{
                            $b1 = 'commercial-buy';
                        }
                    }
                    $ty = 'single';

                }else{

                    if($request->type=='residential'){
                        $b1 = 'rent';
                        $b1 = 'buy';
                    }else{
                        $b1 = 'commercial-rent';
                        $b1 = 'commercial-buy';
                    }
                    $ty = 'both';

                }

            }

            $featuress = Feature::get();
            $cat = [];
            foreach($featuress as $c){

                if(!empty($c->p_type) && $c->p_type!=null && $c->p_type!="null"){
                    $p_type = json_decode($c->p_type);

                    if($ty=='both'){

                        if(in_array($b1,$p_type) || in_array($b2,$p_type)){
                            array_push($cat,$c->id);
                        }

                    }else{

                        if(in_array($b1,$p_type)){
                            array_push($cat,$c->id);
                        }


                    }

                }
            }

            $feature = Feature::whereIn('id',$cat)->get();
            return $feature;

        }

        public function get_fitltered_values(Request $request){

            dd($request);

        }



        public function get_property_list_search(Request $request){



          $id = isset($_GET["id"])?$_GET["id"]:NULL;
          $reference = isset($_GET["reference"])?$_GET["reference"]:NULL;
  $listing = isset($_GET["listing"])?$_GET["listing"]:NULL;//is_featured
  $agent = isset($_GET["agent"])?$_GET["agent"]:NULL;
  $category = isset($_GET["category"])?$_GET["category"]:NULL;
  $type = isset($_GET["type"])?$_GET["type"]:NULL;
  $location = isset($_GET["location"])?$_GET["location"]:NULL;
  $status = isset($_GET["status"])?$_GET["status"]:NULL;
  $bed = isset($_GET["bed"])?$_GET["bed"]:NULL;
  $permit_number = isset($_GET["permit_number"])?$_GET["permit_number"]:NULL;
  $subcommunity = isset($_GET["subcommunity"])?$_GET["subcommunity"]:NULL;



        //dd($request->all());

  $params = array('id' => $id, 'reference' => $reference, 'listing' => $listing, 'agent' => $agent, 'category' => $category, 'type' => $type, 'location' => $location, 'status' => $status, 'bed' => $bed, 'permit_number' => $permit_number);


  $properties = Property::orderBy('id','desc');

  if(Auth::user()->roles[0]->slug=='admin'){

  }
  elseif(Auth::user()->roles[0]->slug=='agent' || Auth::user()->roles[0]->slug=='sub-admin'){
    $properties->where('agent_id', Auth::user()->agent_id);
}

if(!empty($id) && $id!=""){
    $properties = $properties->where('id','LIKE','%'.$id.'%');
}
if(!empty($reference) && $reference!=""){
    $properties = $properties->where('Property_Ref_No','LIKE','%'.$reference.'%');
}

if(!empty($listing) && $listing!=""){
    $properties = $properties->where('is_featured',$listing);
}

if(!empty($agent) && $agent!=""){

    $properties = $properties->where('agent_id',$agent);
}

if(!empty($permit_number) && $permit_number!=""){

    $properties = $properties->where('permit_number',$permit_number);
}   

if(!empty($subcommunity) && $subcommunity!=""){

    $properties = $properties->where('subcommunity',$subcommunity);
}    


if(!empty($category) && $category!=""){
    if($category=='rent'){
        $properties = $properties->where('living_type','residential')->where('type','rent');
    }elseif($category=='buy'){
        $properties = $properties->where('living_type','residential')->where('type','sale');
    }

    if($category=='commercial-rent'){
        $properties = $properties->where('living_type','commercial')->where('type','rent');
    }elseif($category=='commercial-buy'){
        $properties = $properties->where('living_type','commercial')->where('type','sale');
    }


}



if(!empty($type) && $type!=""){


    $properties = $properties->where('category_id',$type);

}


if(!empty($location) && $location!=""){


}

if(!empty($status) && $status!=""){
    if($status=='approved'){
        $properties = $properties->where('moderation_status',$status);
    }else{
        $properties = $properties->where('moderation_status',$status);
    }


}
if(!empty($bed) && $bed!=""){
    $properties = $properties->where('number_bedroom',$bed);

}

//dd($request->all());



$properties = $properties->with('category','agent')->paginate(10);

//dd($properties);



return view('core/dashboard::get_filtered_data',compact('properties','params'));


}
public function admin_publish_property($id){


    $prop = Property::where('id',$id)->first();

    /*if($prop->moderation_status=='approved'){
        $prop->moderation_status = 'pending';
    }else{*/
            // dd($prop);
        if(empty($prop->Property_Ref_No)){
                // Generate reference number.
            $pref = '';

            if($prop->purpose == 'rent') {
                $pref = Property::WhereRaw("Property_Ref_No LIKE 'AS-R-%'")->max('Property_Ref_No');
                if(!empty($pref)){
                        // $pref = $pref->Property_Ref_No;
                        // echo $pref;
                        // $pref = explode("AS-R-", $pref);
                    $pref = ++$pref;

                }
                else
                    $pref = 'AS-R-0001';
            }
            else if($prop->purpose == 'sale') {
                    // echo 'hahyes';exit;
                $pref = Property::WhereRaw("Property_Ref_No LIKE 'AS-S-%'")->max('Property_Ref_No');
                if(!empty($pref)){
                        // $pref = $pref->Property_Ref_No;
                        // echo $pref;
                    $pref = ++$pref;
                        // echo $pref;
                }
                else
                    $pref = 'AS-S-0001';
            }
            $prop->Property_Ref_No = $pref;
        }
        $prop->moderation_status = 'approved';
    // }
        $prop->save();






    }

    public function admin_unpublish_property($id){


        $prop = Property::where('id',$id)->first();

        if($prop->moderation_status=='approved'){
            $prop->moderation_status = 'pending';
        }else{
            // dd($prop);
            if(empty($prop->Property_Ref_No)){
                // Generate reference number.
                $pref = '';

                if($prop->purpose == 'rent') {
                    $pref = Property::WhereRaw("Property_Ref_No LIKE 'AS-R-%'")->max('Property_Ref_No');
                    if(!empty($pref)){
                        // $pref = $pref->Property_Ref_No;
                        // echo $pref;
                        // $pref = explode("AS-R-", $pref);
                        $pref = ++$pref;

                    }
                    else
                        $pref = 'AS-R-0001';
                }
                else if($prop->purpose == 'sale') {
                    // echo 'hahyes';exit;
                    $pref = Property::WhereRaw("Property_Ref_No LIKE 'AS-S-%'")->max('Property_Ref_No');
                    if(!empty($pref)){
                        // $pref = $pref->Property_Ref_No;
                        // echo $pref;
                        $pref = ++$pref;
                        // echo $pref;
                    }
                    else
                        $pref = 'AS-S-0001';
                }
                $prop->Property_Ref_No = $pref;
            }
            $prop->moderation_status = 'approved';
        }
        $prop->save();






    }



    public function admin_reject_property($id){


        $prop = Property::where('id',$id)->first();
        $prop->moderation_status = 'rejected';
        $prop->save();






    }

    public function get_sub_communities(Request $request){
        $value = $request->value;
        $community = DubaiLocations::where('id',$value)->first();
        $subcommunity = DubaiLocations::where('community',$community->community)->get();
        return $subcommunity;
    }


    public function get_sub_properties(Request $request){

        $value = $request->value;
        $community = DubaiLocations::where('id',$value)->first();
        $properties = DubaiLocations::where('subcommunity',$community->subcommunity)->get();
        return $properties;

    }


}
