<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Offer;
use Botble\Base\Enums\BaseStatusEnum;
use Assets;
use Illuminate\Support\Str;
use RvMedia;
use DOMDocument;

use App\PushLead;


use DOMXPath;
use App\Services\LeadPushService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Botble\Base\Events\BeforeEditContentEvent;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Botble\Blog\Http\Resources\ListPostResource;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Blog\Models\Post;
use Botble\Blog\Repositories\Interfaces\PostInterface;
use Botble\Blog\Supports\FilterPost;
use Botble\Slug\Repositories\Interfaces\SlugInterface;
use Illuminate\Support\Facades\File;
use Botble\Dashboard\Http\Controllers\DashboardController;

use EmailHandler;
// use Maatwebsite\Excel\Excel;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Botble\Contact\Http\Requests\ContactRequestApi;
use Botble\Contact\Repositories\Interfaces\ContactInterface;
use Botble\RealEstate\Http\Requests\ConsultRequestApi;
use Botble\RealEstate\Repositories\Interfaces\ConsultInterface;

use Botble\ACL\Repositories\Interfaces\UserInterface;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;

use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetInterface;
use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetSettingInterface;
use Exception;
use SlugHelper;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Intervention\Image\Facades\Image as Image;
use Illuminate\View\View;
use Auth;
use DB;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\Testimonial;
use Botble\RealEstate\Models\Investor;
use Botble\RealEstate\Models\Template;
use Botble\Page\Models\Page;
use Botble\Slug\Models\Slug;
use Botble\Base\Models\MetaBox;
use Botble\RealEstate\Models\PropertyTempImages;
use Botble\RealEstate\Models\DubaiLocations;

use Botble\RealEstate\Models\Category;
use Botble\RealEstate\Models\Agent;
use Botble\RealEstate\Models\Feature;
use Botble\RealEstate\Models\ProjectSite;
use Session;
use Theme;
use Botble\RealEstate\Repositories\Interfaces\CategoryInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Repositories\Interfaces\InvestorInterface;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Botble\Page\Repositories\Interfaces\PageInterface;
use Illuminate\Contracts\Auth\Guard;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Botble\RealEstate\Imports\PropertiesImport;
use Botble\RealEstate\Imports\ProjectImport;
use Botble\RealEstate\Imports\InvestorImport;
use Maatwebsite\Excel\Facades\Excel;


class HomeController extends Controller
{
    private $excel;

    function __construct(Excel $excel)
    {
        $this->excel=$excel;
    }

    public function search(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
        $response_data = array();
        $purpose = null;
        $sort = 'price-lh';
        $sortOrder = 'ASC';
        $completion_status = null;
        $projectRepository = app(ProjectInterface::class);
        $currentPage = $request->input('page', 1); // default to 1 if not passed
        $category_id = $request->category_id;
        $investor_id = $request->investor_id;
        $location_id = $request->location_id;
        $bedrooms = $request->bedrooms;
        $bathrooms = $request->bathrooms;
        $area = $request->area;
        $price = $request->price;
        $sort_by_price = $request->sort_by_price;
        $new_launch = $request->new_launch;
        $search_text = $request->search_text;
  


        if($sort_by_price){
            if($sort_by_price == 1){  // ASCENDING
                $sort = 'price-lh';
                $sortOrder = 'ASC';
            }
            else if($sort_by_price == 2){ // DESCENDING
                $sort = 'price-hl';
                $sortOrder = 'DESC';
            }
            else{
                $sort = 'price-lh';
                $sortOrder = 'ASC';
            }
        }
        else{
            // $sort = 'price-lh';
            // $sortOrder = 'ASC';
            $sort = 'newest';
            $sortOrder = 'DESC';
        
        }
  
     
        if($new_launch == 1){  // ASCENDING
            $sort = 'new_launch';
            $sortOrder = 'DESC';
        }
        else if($new_launch == 0){ // DESCENDING
        
            $sort = 'newest';
            $sortOrder = 'DESC';
        }
        else{
            $sort = 'newest';
            $sortOrder = 'DESC'; 
        }
   
        $filters = [
            // 'completion_status' => $completion_status,
            // 'purpose' => $purpose,
            'isArea' => 1,
            'category_id' => $category_id,
            'investor_id' => $investor_id,
            'dubai_location_id' => $location_id,
            'bedroom' => $bedrooms,
            'bathroom' => $bathrooms,
            'max_area' => $area,
            'max_price' => $price,
            'sort_by' => $sort,
            'keyword' => $search_text,
        ];
   
        $params = [
            'paginate' => [
                'per_page'      => 8,
                // 'current_paged' => 1,
                'current_paged' => $currentPage,
            ],
            'order_by' => ['re_projects.price_from' => $sortOrder],
        ];
        $projects = $projectRepository->getProjects($filters, $params);
        // $properties = $propertyRepository->getPropertiesWithContent($filters, $params);
        if(!$projects->isEmpty()){
            foreach ( $projects as $key => $value) {
                if($value->agent){
                    $valueAgent = $value->agent;
                    $agentPhone = $valueAgent->phone;
                    $agentEmail = $valueAgent->email;
                    $agentWhatsApp = $agentPhone;
                }
                else{
                    $agentPhone = null;
                    $agentEmail = null;
                    $agentWhatsApp = null;
                }

                if($value->images){
                    $projectDefaultImageNew = get_image_url($value->banner_image_updated);
                    if($projectDefaultImageNew != null){
                        $projectDefaultImage3 = $projectDefaultImageNew;
                    }
                    else{
                        $projectDefaultImage3 = get_image_url($value->image);
                    }
                }
                else{
                     $projectDefaultImage3 = null;
                     $projectDefaultImageNew = null;
                }


                $logoDev = null;
                $slugData = Slug::where('reference_id',$value->id)->where('prefix','projects')->first();
                if($slugData){
                    $propSlug = $slugData->key;
                }
                else{
                    $propSlug = null; 
                }
                $getPropInvestor = Investor::where('id',$value->investor_id)->first();
                if($getPropInvestor){
                    $developerLogo = $getPropInvestor->developer_logo;
                    $DefaultImage = asset('storage/' .$developerLogo);
                    $logo = str_replace(['\\"', '"'], '', $DefaultImage);
                    $logo = str_replace(['\\"', '\\\\', '\\'], '', $logo);
         
                    // Ensure there's a slash between folder and filename if missing
                    $logoDev = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo);
                }
                else{
                    $logoDev = null;
                }
                if($value->dubai_location){
                    $getDubaiLocation = $value->dubai_location;
                    $dubaiLocation=$getDubaiLocation->community;
                }
                else{
                    $dubaiLocation= $value->location;
                }
                $result_array[] = [
                    'id' => $value->id,
                    // 'purpose' => $value->purpose,
                    'developer_logo' => $logoDev,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'slug' => $propSlug,
                    // 'image' => get_image_url($value->default_image),
                    'image' => $projectDefaultImage3,
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price_from ? $value->price_from : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $dubaiLocation,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->area_from ? $value->area_from .' sq.ft' : 0  .' sq.ft',
                    'agent_phone' => $agentPhone,
                    'agent_email' => $agentEmail,
                    'agent_whatsapp' => $agentWhatsApp,
                ];   
            }
        }

        $responseData = [
            'data' => $result_array,
            'pagination' => [
                    'total' => $projects->total(),           // Total number of items
                    'per_page' => $projects->perPage(),      // Items per page
                    'current_page' => $projects->currentPage(), // Current page number
                    'last_page' => $projects->lastPage(),    // Last page number
                    'from' => $projects->firstItem(),        // Index of the first item on this page
                    'to' => $projects->lastItem(),           // Index of the last item on this page
                    'links' => [
                        'first' => $projects->url(1),         // URL for the first page
                        'last' => $projects->url($projects->lastPage()), // URL for the last page
                        'prev' => $projects->previousPageUrl(), // URL for the previous page (null if none)
                        'next' => $projects->nextPageUrl(),     // URL for the next page (null if none)
                    ],
            ],
        ];
        return $response
        ->setData($responseData)
           // ->setError()
            // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();

     
       
    }
    public function settings(Request $request, BaseHttpResponse $response)
    {
        $logo2 =get_image_url(setting('admin_logo'));
        $siteTitle =setting('theme-flex-home-site_title');
        $seoTitle =setting('theme-flex-home-seo_title');
        $seoDesc =setting('theme-flex-home-seo_description');
        $phone =setting('theme-flex-home-hotline');
        $whatsapp =setting('theme-flex-home-hotline');
        $address =setting('theme-flex-home-address');
        $email =setting('theme-flex-home-email');
        $google_analytics =setting('google_analytics');
    
    
        $developers = array();
        $communities = array();

     

        // $getTopDevelopers = Investor::where('is_featured',1)->orderBy('id','DESC')->limit(10)->get();
        $getTopDevelopers = Investor::whereNotNull('banner_image')->
        whereNotNull('description')
         ->whereHas('slug', function ($query) {
                $query->where('reference_type', 'Botble\RealEstate\Models\Investor')
                      ->where('prefix', 'investors');
         })
          ->withCount([
            'projects as projects_count' => function ($query) {
                $query->where('status', 'selling'); // Only count projects with status = 1
            }
            ])
        ->orderBy('projects_count', 'DESC') // Sort by number of projects
        ->orderBy('id','DESC')
        ->limit(10)->get();


        if(!$getTopDevelopers->isEmpty()){
            foreach ($getTopDevelopers as $key => $top1) {
                $developerLogo = $top1->developer_logo;
                $DefaultImage = asset('storage/' .$developerLogo);
                $logo = str_replace(['\\"', '"'], '', $DefaultImage);
                $logo = str_replace(['\\"', '\\\\', '\\'], '', $logo);
                // Ensure there's a slash between folder and filename if missing
                $logoDev = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo);


                $checkSlug = Slug::where('reference_id',$top1->id)->where('reference_type','Botble\RealEstate\Models\Investor')->first();
                if($checkSlug){
                    $slugDat = $checkSlug->key;
                }
                else
                {
                    $newSlug = new Slug;
                    $newSlug->key = Str::slug($top1->name);
                    $newSlug->reference_id = $top1->id;
                    $newSlug->reference_type = 'Botble\RealEstate\Models\Investor';
                    $newSlug->prefix = 'investors';
                    $newSlug->created_at = Carbon::now();
                    $newSlug->save();
                    $slugDat = $newSlug->key;
                }


                $developers[] = [
                    'id' => $top1->id,
                    'name' => $top1->name,
                    'image' => $logoDev,
                    'slug' => $slugDat,
                ];
            }
        }
    
        
        // $getTopCommunities = DubaiLocations::where('is_featured',1)->orderBy('id','DESC')->limit(10)->get();
        $getTopCommunities = DubaiLocations::
        // whereNotNull('content')
        // ->whereNotNull('banner_image')
        whereHas('slug', function ($query) {
            $query->where('reference_type', 'Botble\RealEstate\Models\DubaiLocations')
                  ->where('prefix', 'communities');
        })
          ->withCount([
            'projects as projects_count' => function ($query) {
                $query->where('status', 'selling'); // Only count projects with status = 1
            }
            ])
        ->orderBy('projects_count', 'DESC') // Sort by number of projects
        ->orderBy('id','DESC')
        ->limit(10)->get();
     
        if(!$getTopCommunities->isEmpty()){
            foreach ($getTopCommunities as $key => $top2) {
                $comSlug = optional($top2->slug)->key;
                if($comSlug == null){
                    continue;
                }
                if($top2->banner_image){
                    $CommImage = get_image_url($top2->banner_image);
                }
                else{
                    $CommImage = get_image_url('community_image2.jpeg');  
                }
                $communities[] = [
                    'id' => $top2->id,
                    'slug'=> $comSlug, // safe access to the key
                    'community' => $top2->community,
                    'community_ar' => $top2->community_ar,
                    // 'image' => asset('storage/community_image2.jpeg'),
                    'image' => $CommImage,
                    'subcommunity' => $top2->subcommunity,
                    'subcommunity_ar' => $top2->subcommunity_ar,
                    // 'property' => $top2->property,
                    // 'property_ar' => $top2->property_ar,
                    'city_ar' => $top2->city_ar,
                    'city' => $top2->city,
                    'city_ar' => $top2->city_ar,
                ];
            }
        }

        
        $banner = get_image_url(setting('theme-flex-home-vi-home_banner'));
  
        $generalBreadCumbData = array();
        $contactPointData = array();
        $decodedAddress = explode(',',$address);
        $decPostalCode = null;
        $decLocality = null;
        $decStreetAddress = null;
        $decRegion = null;
        $decCountry = null;
        if(!empty($decodedAddress)){
            if(isset($decodedAddress[0])){
                 $decPostalCode = $decodedAddress[0];
            }
            else{
                $decPostalCode = null;
            }

            if(isset($decodedAddress[1])){
                 $decLocality = $decodedAddress[1];
            }
            else{
                $decLocality = null;
            }

            if(isset($decodedAddress[2])){
                 $decStreetAddress = $decodedAddress[2];
            }
            else{
                $decStreetAddress = null;
            }

            if(isset($decodedAddress[3])){
                 $decRegion = $decodedAddress[3];
            }
            else{
                $decRegion = null;
            }

            if(isset($decodedAddress[4])){
                 $decCountry = $decodedAddress[4];
            }
            else{
                $decCountry = null;
            }
        }
      
        $rawPhone = $phone;
        $updatedPhone = preg_replace('/[^+\d]/', '', $rawPhone); // Removes everything except + and 0-9
        $updatedPhone = trim($updatedPhone); // Just in case
        $contactPointData = [
            'type' => 'ContactPoint',
            'telephone' =>  $updatedPhone,
            'contactType' => "Sales",
            'email' => $email,
            'areaServed' => $decCountry,
        ];
        $addressData = [
            'type' => 'PostalAddress',
            'addressCountry' => $decCountry,
            'addressLocality' => $decLocality,
            'addressRegion' => $decRegion,
            'postalCode' => $decPostalCode,
            'streetAddress' => $decStreetAddress,
        ];
        $generalBreadCumbData = [
            'name' => 'A Squared',
            'logo' =>  $logo2,
            'url' => 'https://asquared.ae',
            'contactPoint' => $contactPointData,
            'address' => $addressData,
        ];
        $result_array = [
            // 'logo_image' => Theme::asset()->url('images/logo.png'),
            // 'banner_image' => Theme::asset()->url('images/banner.jpg'),
            'general_breadcumb' => $generalBreadCumbData,
            'analytics_id' => $google_analytics,
            'logo_image' => $logo2,
            'banner_image' => $banner,
            'site_title' => $siteTitle,
            'meta_title' => $seoTitle,
            'meta_description' => $seoDesc,
            'address' => $address,
            'phone' =>  $updatedPhone,
            'email' => $email,
            'whatsapp' => $whatsapp,
            'top_developers' => $developers,
            'top_communities' => $communities
        ];
   

        return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();
    }

    public function developers(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
    
        $DeveloperPage = Page::where('name','Developers')->first();
        if($DeveloperPage){
            $pageBanner = $DeveloperPage->image;
            $pageTitle = $DeveloperPage->page_title;
            $pageDescription = $DeveloperPage->page_description;
            $pageBannerImage =  asset('storage/' . $pageBanner);
            $seoMeta = MetaBox::where('reference_id', $DeveloperPage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        
            $result_array = [
                'id' => $DeveloperPage->id,
                'page_name' => $DeveloperPage->name,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDesc,
                'page_title' => $pageTitle,
                'page_description' => $pageDescription,
                'banner_image' => $pageBannerImage,
                'page_content' => $DeveloperPage->content,
            ];
        }
        return $response
        ->setData($result_array)
     
        ->toApiResponse();

    
    }
    public function communities(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
    
        $CommunityPage = Page::where('name','Communities')->first();
        if($CommunityPage){
            $pageBanner = $CommunityPage->image;
            $pageTitle = $CommunityPage->page_title;
            $pageDescription = $CommunityPage->page_description;
            $pageBannerImage =  asset('storage/' . $pageBanner);
            $seoMeta = MetaBox::where('reference_id', $CommunityPage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        
            $result_array = [
                'id' => $CommunityPage->id,
                'page_name' => $CommunityPage->name,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDesc,
                 'page_title' => $pageTitle,
                'page_description' => $pageDescription,
                'banner_image' => $pageBannerImage,
                'page_content' => $CommunityPage->content,
            ];
        }
        return $response
        ->setData($result_array)
     
        ->toApiResponse();

    
    }


    public function about_us(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
    
        $AboutPage = Page::where('name','About Us')->first();
        if($AboutPage){
            $pageBanner = $AboutPage->image;
              $pageTitle = $AboutPage->page_title;
            $pageDescription = $AboutPage->page_description;
            $pageBannerImage =  asset('storage/' . $pageBanner);
            $seoMeta = MetaBox::where('reference_id', $AboutPage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        
            $result_array = [
                'id' => $AboutPage->id,
                'page_name' => $AboutPage->name,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDesc,
                   'page_title' => $pageTitle,
                'page_description' => $pageDescription,
                'banner_image'=> $pageBannerImage,
                'page_content' => $AboutPage->content,
            ];
        }
        return $response
        ->setData($result_array)
     
        ->toApiResponse();

    
    }


    public function service(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
    
        $ServicePage = Page::where('name','Service')->first();
        if($ServicePage){
            $pageBanner = $ServicePage->image;
                $pageTitle = $ServicePage->page_title;
            $pageDescription = $ServicePage->page_description;
            $pageBannerImage =  asset('storage/' . $pageBanner);
            $seoMeta = MetaBox::where('reference_id', $ServicePage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        
            $result_array = [
                'id' => $ServicePage->id,
                'page_name' => $ServicePage->name,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDesc,
                     'page_title' => $pageTitle,
                'page_description' => $pageDescription,
                'banner_image'=> $pageBannerImage,
                'page_content' => $ServicePage->content,
            ];
        }
        return $response
        ->setData($result_array)
     
        ->toApiResponse();

    
    }


    public function contact(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
    
        $ContactPage = Page::where('name','Contact')->first();
        if($ContactPage){
            $pageBanner = $ContactPage->image;
                $pageTitle = $ContactPage->page_title;
            $pageDescription = $ContactPage->page_description;
            $pageBannerImage =  asset('storage/' . $pageBanner);
            $seoMeta = MetaBox::where('reference_id', $ContactPage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        
            $result_array = [
                'id' => $ContactPage->id,
                'page_name' => $ContactPage->name,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDesc,
                       'page_title' => $pageTitle,
                'page_description' => $pageDescription,
                'banner_image'=> $pageBannerImage,
                'page_content' => $ContactPage->content,
            ];
        }
        return $response
        ->setData($result_array)
     
        ->toApiResponse();

    
    }



       public function blog(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
    
        $BlogPage = Page::where('name','Blog')->first();
        if($BlogPage){
            $pageBanner = $BlogPage->image;
                 $pageTitle = $BlogPage->page_title;
            $pageDescription = $BlogPage->page_description;
            $pageBannerImage =  asset('storage/' . $pageBanner);
            $seoMeta = MetaBox::where('reference_id', $BlogPage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        
            $result_array = [
                'id' => $BlogPage->id,
                'page_name' => $BlogPage->name,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDesc,
                        'page_title' => $pageTitle,
                'page_description' => $pageDescription,
                'banner_image'=> $pageBannerImage,
                'page_content' => $BlogPage->content,
            ];
        }
        return $response
        ->setData($result_array)
     
        ->toApiResponse();

    
    }



    public function home(Request $request, BaseHttpResponse $response)
    {
      
        $totalPublishedProjects = 0;
        $sale_projects = array();
        $saleProjects = array();
        $rentProjects = array();
        $offPlanProjects = array();
        $projectRepository = app(ProjectInterface::class);
     
      
        $filters = [
            // 'completion_status' => 'off_plan',
            'status' => 'selling',
            'isArea' => 1,
        ];

        $params = [
            'paginate' => [
                'per_page'      => 12,
                'current_paged' => 1,
            ],
            'order_by' => ['re_projects.updated_at' => 'DESC'],
        ];


        $forOffPlanProjects = $projectRepository->getProjects($filters, $params);
        // $forOffPlanProjects=$forOffPlanProjects['props'];
        if(!$forOffPlanProjects->isEmpty()){
            foreach ( $forOffPlanProjects as $key => $value) {
           
                if($value->agent){
                    $valueAgent = $value->agent;
                    $agentPhone = $valueAgent->phone;
                    $agentEmail = $valueAgent->email;
                    $agentWhatsApp = $agentPhone;
                }
                else{
                    $agentPhone = null;
                    $agentEmail = null;
                    $agentWhatsApp = null;
                }
                if($value->images){
                    // $projectDefaultImage3 = asset('storage/' . $value->image);
                    $projectDefaultImageNew = get_image_url($value->banner_image_updated);
                    if($projectDefaultImageNew != null){
                        $projectDefaultImage3 = $projectDefaultImageNew;
                    }
                    else{
                        $projectDefaultImage3 = get_image_url($value->image);
                    }
                }
                else{
                     $projectDefaultImage3 = null;
                     $projectDefaultImageNew = null;
                }

                // $slugData = Slug::where('reference_id',$value->id)->where('prefix',SlugHelper::getPrefix(Property::class))->first();
                $slugData = Slug::where('reference_id',$value->id)->where('prefix','projects')->first();
                if($slugData){
                    $projSlug3 = $slugData->key;
                }
                else{
                    $projSlug3 = null; 
                }

                if($value->dubai_location){
                    $getDubaiLocation = $value->dubai_location;
                    $dubaiLocation3=$getDubaiLocation->community;
                }
                else{
                    $dubaiLocation3= $value->location;
                }
                

                $getProjInvestor3 = Investor::where('id',$value->investor_id)->first();
                if($getProjInvestor3){
                    $developerLogo3 = $getProjInvestor3->developer_logo;
                    $DefaultImage3 = asset('storage/' .$developerLogo3);
                    $logo3 = str_replace(['\\"', '"'], '', $DefaultImage3);
                    $logo3 = str_replace(['\\"', '\\\\', '\\'], '', $logo3);
         
                    // Ensure there's a slash between folder and filename if missing
                    $logoDev3 = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo3);
                }
                else{
                    $logoDev3 = null;
                }


                $offPlanProjects[] = [
                    'id' => $value->id,
                    // 'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'developer_logo' => $logoDev3,
                    'slug' => $projSlug3,
                    'image' => $projectDefaultImage3,
                    // 'image_new' => $projectDefaultImageNew,
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price_from ? $value->price_from : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $dubaiLocation3,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    // 'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                    'square' => $value->area_from ? $value->area_from .' sq.ft' : 0  .' sq.ft',
                    'agent_phone' => $agentPhone,
                    'agent_email' => $agentEmail,
                    'agent_whatsapp' => $agentWhatsApp,
                ];   
            }
         
        }


        $result_array = array();
        $sale_projects = [
            'forSale' => $saleProjects,
            'forRent' => $rentProjects,
            'forOffPlan' => $offPlanProjects,
        ];
        
        $logo =get_image_url(setting('admin_logo'));
        $banner = get_image_url(setting('theme-flex-home-vi-home_banner'));
  
      
        $HomePage = Page::where('name','Home')->first();
        if($HomePage){
            $pageBanner = $HomePage->image;
            $pageBannerImage =  asset('storage/' . $pageBanner);
           
          
            $seoMeta = MetaBox::where('reference_id', $HomePage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        }


        // $getTopDevelopers = Investor::where('is_featured',1)->orderBy('id','DESC')->limit(10)->get();
        $getTopDevelopers = Investor::whereNotNull('banner_image')
        ->whereNotNull('description')
        ->whereHas('slug', function ($query) {
                $query->where('reference_type', 'Botble\RealEstate\Models\Investor')
                      ->where('prefix', 'investors');
        })
          ->withCount([
            'projects as projects_count' => function ($query) {
                $query->where('status', 'selling'); // Only count projects with status = 1
            }
            ])
        ->orderBy('projects_count', 'DESC') // Sort by number of projects
        ->orderBy('id','DESC')
        ->limit(6)->get();
        
        $developers = array();
        $communities = array();
        $blogs = array();
        if(!$getTopDevelopers->isEmpty()){
            foreach ($getTopDevelopers as $key => $top1) {
                if($top1->banner_image){
                    $defaultBannerImageNew = get_image_url($top1->banner_image_updated);
                    if($defaultBannerImageNew != null){
                        $defaultBannerImage = $defaultBannerImageNew;
                    }
                    else{
                        $defaultBannerImage = get_image_url($top1->banner_image);
                    }
                }
                else{
                    $defaultBannerImage = get_image_url('developer-banners/placeholder.png');
                }
             
                $defaultLogoImage = get_image_url($top1->developer_logo);

                // $developerLogo = $top1->developer_logo;
                // $DefaultImage = asset('storage/' .$developerLogo);
                // $logo = str_replace(['\\"', '"'], '', $DefaultImage);
                // $logo = str_replace(['\\"', '\\\\', '\\'], '', $logo);
                // // Ensure there's a slash between folder and filename if missing
                // $logoDev = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo);

                $checkSlug = Slug::where('reference_id',$top1->id)->where('reference_type','Botble\RealEstate\Models\Investor')->first();
                if($checkSlug){
                    $slugDat = $checkSlug->key;
                }
                else
                {
                    $newSlug = new Slug;
                    $newSlug->key = Str::slug($top1->name);
                    $newSlug->reference_id = $top1->id;
                    $newSlug->reference_type = 'Botble\RealEstate\Models\Investor';
                    $newSlug->prefix = 'investors';
                    $newSlug->created_at = Carbon::now();
                    $newSlug->save();
                    $slugDat = $newSlug->key;
                }


                $developers[] = [
                    'id' => $top1->id,
                    'name' => $top1->name,
                    'logo' => $defaultLogoImage,
                    'banner_image' => $defaultBannerImage,
                    'slug' => $slugDat,
                    'projects_count' => $top1->projects_count,
                ];
            }
        }




        // $getTopCommunities = DubaiLocations::where('is_featured',1)->orderBy('id','DESC')->limit(10)->get();
        $getTopCommunities = DubaiLocations::
        // whereNotNull('content')
        // ->whereNotNull('banner_image')
        whereHas('slug', function ($query) {
            $query->where('reference_type', 'Botble\RealEstate\Models\DubaiLocations')
                  ->where('prefix', 'communities');
        })
            ->withCount([
            'projects as projects_count' => function ($query) {
                $query->where('status', 'selling'); // Only count projects with status = 1
            }
            ])
        ->orderBy('projects_count', 'DESC') // Sort by number of projects
        ->orderBy('id','DESC')
        ->limit(6)->get();
     
        if(!$getTopCommunities->isEmpty()){
            foreach ($getTopCommunities as $key => $top2) {
                $comSlug = optional($top2->slug)->key;
                if($comSlug == null){
                    continue;
                }
                if($top2->banner_image){
                 $CommImageNew = get_image_url($top2->banner_image_updated);
                    if($CommImageNew != null){
                        $CommImage = $CommImageNew;
                    }
                    else{
                         $CommImage = get_image_url($top2->banner_image);
                    }
                }
                else{
                    $CommImage = get_image_url('community_image2.jpeg');  
                }
                $communities[] = [
                    'id' => $top2->id,
                    'slug'=> $comSlug, // safe access to the key
                    'community' => $top2->community,
                    'banner_image' => $CommImage,
                    'projects_count' => $top2->projects_count,
                ];
            }
        }






        $getTopBlogs = Post::where('status','published')
        ->with(['slugable'])
        ->orderBy('id','DESC')
        ->limit(6)->get();
        if(!$getTopBlogs->isEmpty()){
            foreach ($getTopBlogs as $key => $blog) {
                $blogs[] = [
                        'id' => $blog->id,
                        'slug' => $blog->slug,
                        'name' => $blog->name,
                        'image' => RvMedia::url($blog->image) ?? null,
                ];
            }
        }


        $homeTitle =setting('theme-flex-home-site_title');
        $homeDesc =setting('theme-flex-home-seo_description');

        $result_array = [
            // 'logo_image' => Theme::asset()->url('images/logo.png'),
            // 'banner_image' => Theme::asset()->url('images/banner.jpg'),
            // 'logo_image' => $logo,
            'id' => $HomePage->id,
            'page_name' => $HomePage->name,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDesc,
            'home_title' => $homeTitle,
            'home_description' => $homeDesc,
            'banner_image' => $pageBannerImage,
            'page_content' => $HomePage->content,
            // 'total_published_properties' => $totalPublishedProjects,
            'sale_properties' => $sale_projects,
            'top_developers' => $developers,
            'top_communities' => $communities,
            'top_blogs' => $blogs,
        ];
   

        return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();
   

    }



      public function homeBackUp(Request $request, BaseHttpResponse $response)
    {
      
        $totalPublishedProperties = 0;
        $sale_properties = array();
        $saleProperties = array();
        $rentProperties = array();
        $offPlanProperties = array();
        $propertyRepository = app(PropertyInterface::class);
        $filtersCount = [
            /*'purpose' => 'sale',*/
            'moderation_status' => 'approved',
        ];
        $publishedProperties = Property::where('moderation_status','approved')->count();
        $totalPublishedProperties = $publishedProperties;

        $filters = [
            /*'purpose' => 'sale',*/
            'purpose' => 'Sale',
            'is_featured' => 1,
        ];

        $params = [
            'paginate' => [
                'per_page'      => 9,
                'current_paged' => 1,
            ],
            'order_by' => ['re_properties.created_at' => 'DESC'],
        ];

        $forSaleProperties = $propertyRepository->getProperties($filters, $params);
     
        $forSaleProperties=$forSaleProperties['props'];
        if(!$forSaleProperties->isEmpty()){
            foreach ( $forSaleProperties as $key => $value) {
                if($value->agent){
                    $valueAgent = $value->agent;
                    $agentPhone = $valueAgent->phone;
                    $agentEmail = $valueAgent->email;
                    $agentWhatsApp = $agentPhone;
                }
                else{
                    $agentPhone = null;
                    $agentEmail = null;
                    $agentWhatsApp = null;
                }
                if($value->default_image){
                     $propertyDefaultImage = asset('storage/' . $value->default_image);
                }
                else{
                     $propertyDefaultImage = null;
                }
                $slugData = Slug::where('reference_id',$value->id)->where('prefix',SlugHelper::getPrefix(Property::class))->first();
            
                if($slugData){
                    $propSlug = $slugData->key;
                }
                else{
                    $propSlug = null; 
                }

                if($value->dubai_location){
                    $getDubaiLocation = $value->dubai_location;
                    $dubaiLocation=$getDubaiLocation->community;
                }
                else{
                    $dubaiLocation= $value->location;
                }

                $getPropInvestor1 = Investor::where('id',$value->investor_id)->first();
                if($getPropInvestor1){
                    $developerLogo1 = $getPropInvestor1->developer_logo;
                    $DefaultImage1 = asset('storage/' .$developerLogo1);
                    $logo1 = str_replace(['\\"', '"'], '', $DefaultImage1);
                    $logo1 = str_replace(['\\"', '\\\\', '\\'], '', $logo1);
         
                    // Ensure there's a slash between folder and filename if missing
                    $logoDev1 = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo1);
                }
                else{
                    $logoDev1 = null;
                }


                $saleProperties[] = [
                    'id' => $value->id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'developer_logo' => $logoDev1,
                    'slug'=> $propSlug,
                    'image' => $propertyDefaultImage,
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $dubaiLocation,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                    'agent_phone' => $agentPhone,
                    'agent_email' => $agentEmail,
                    'agent_whatsapp' => $agentWhatsApp,
                ];   
            }
        }
    
        $filters['purpose'] = 'Rent';
        $filters['is_featured'] = 1;
        $forRentProperties = $propertyRepository->getProperties($filters, $params);
        $forRentProperties=$forRentProperties['props'];
        if(!$forRentProperties->isEmpty()){
            foreach ( $forRentProperties as $key => $value) {
                if($value->agent){
                    $valueAgent = $value->agent;
                    $agentPhone = $valueAgent->phone;
                    $agentEmail = $valueAgent->email;
                    $agentWhatsApp = $agentPhone;
                }
                else{
                    $agentPhone = null;
                    $agentEmail = null;
                    $agentWhatsApp = null;
                }
                if($value->default_image){
                     $propertyDefaultImage2 = asset('storage/' . $value->default_image);
                }
                else{
                     $propertyDefaultImage2 = null;
                }

                $slugData = Slug::where('reference_id',$value->id)->where('prefix',SlugHelper::getPrefix(Property::class))->first();
                if($slugData){
                    $propSlug2 = $slugData->key;
                }
                else{
                    $propSlug2 = null; 
                }
                if($value->dubai_location){
                    $getDubaiLocation = $value->dubai_location;
                    $dubaiLocation2=$getDubaiLocation->community;
                }
                else{
                    $dubaiLocation2= $value->location;
                }


                $getPropInvestor2 = Investor::where('id',$value->investor_id)->first();
                if($getPropInvestor2){
                    $developerLogo2 = $getPropInvestor2->developer_logo;
                    $DefaultImage2 = asset('storage/' .$developerLogo2);
                    $logo2 = str_replace(['\\"', '"'], '', $DefaultImage2);
                    $logo2 = str_replace(['\\"', '\\\\', '\\'], '', $logo2);
         
                    // Ensure there's a slash between folder and filename if missing
                    $logoDev2 = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo2);
                }
                else{
                    $logoDev2 = null;
                }


                $rentProperties[] = [
                    'id' => $value->id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'developer_logo' => $logoDev2,
                    'slug' => $propSlug2,
                    'image' => $propertyDefaultImage2,
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $dubaiLocation2,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                    'agent_phone' => $agentPhone,
                    'agent_email' => $agentEmail,
                    'agent_whatsapp' => $agentWhatsApp,
                ];  
            }
        }



        $filters = [
            'completion_status' => 'off_plan',
            // 'is_featured' => 1,
        ];



        $forOffPlanProperties = $propertyRepository->getProperties($filters, $params);
        $forOffPlanProperties=$forOffPlanProperties['props'];
        if(!$forOffPlanProperties->isEmpty()){
            foreach ( $forOffPlanProperties as $key => $value) {
                if($value->agent){
                    $valueAgent = $value->agent;
                    $agentPhone = $valueAgent->phone;
                    $agentEmail = $valueAgent->email;
                    $agentWhatsApp = $agentPhone;
                }
                else{
                    $agentPhone = null;
                    $agentEmail = null;
                    $agentWhatsApp = null;
                }
                if($value->default_image){
                     $propertyDefaultImage3 = asset('storage/' . $value->default_image);
                }
                else{
                     $propertyDefaultImage3 = null;
                }
                $slugData = Slug::where('reference_id',$value->id)->where('prefix',SlugHelper::getPrefix(Property::class))->first();
                if($slugData){
                    $propSlug3 = $slugData->key;
                }
                else{
                    $propSlug3 = null; 
                }

                if($value->dubai_location){
                    $getDubaiLocation = $value->dubai_location;
                    $dubaiLocation3=$getDubaiLocation->community;
                }
                else{
                    $dubaiLocation3= $value->location;
                }
                

                $getPropInvestor3 = Investor::where('id',$value->investor_id)->first();
                if($getPropInvestor3){
                    $developerLogo3 = $getPropInvestor3->developer_logo;
                    $DefaultImage3 = asset('storage/' .$developerLogo3);
                    $logo3 = str_replace(['\\"', '"'], '', $DefaultImage3);
                    $logo3 = str_replace(['\\"', '\\\\', '\\'], '', $logo3);
         
                    // Ensure there's a slash between folder and filename if missing
                    $logoDev3 = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo3);
                }
                else{
                    $logoDev3 = null;
                }


                $offPlanProperties[] = [
                    'id' => $value->id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'developer_logo' => $logoDev3,
                    'slug' => $propSlug3,
                    'image' => $propertyDefaultImage3,
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $dubaiLocation3,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                    'agent_phone' => $agentPhone,
                    'agent_email' => $agentEmail,
                    'agent_whatsapp' => $agentWhatsApp,
                ];   
            }
         
        }


        $result_array = array();
        $sale_properties = [
            'forSale' => $saleProperties,
            'forRent' => $rentProperties,
            'forOffPlan' => $offPlanProperties,
        ];
        
        $logo =get_image_url(setting('admin_logo'));
        $banner = get_image_url(setting('theme-flex-home-vi-home_banner'));
  
      
        $HomePage = Page::where('name','Home')->first();
        if($HomePage){
            $pageBanner = $HomePage->image;
            $pageBannerImage =  asset('storage/' . $pageBanner);
           
          
            $seoMeta = MetaBox::where('reference_id', $HomePage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        }


        $result_array = [
            // 'logo_image' => Theme::asset()->url('images/logo.png'),
            // 'banner_image' => Theme::asset()->url('images/banner.jpg'),
            // 'logo_image' => $logo,
            'id' => $HomePage->id,
            'page_name' => $HomePage->name,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDesc,
            'banner_image' => $pageBannerImage,
            'page_content' => $HomePage->content,
            // 'total_published_properties' => $totalPublishedProperties,
            'sale_properties' => $sale_properties,
        ];
   

        return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();
   

    }


    public function privacy(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
    
        $PrivacyPage = Page::where('name','Privacy Policy')->first();
        if($PrivacyPage){
            $pageBanner = $PrivacyPage->image;
                  $pageTitle = $PrivacyPage->page_title;
            $pageDescription = $PrivacyPage->page_description;
            $pageBannerImage =  asset('storage/' . $pageBanner);
            $seoMeta = MetaBox::where('reference_id', $PrivacyPage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        
            $result_array = [
                'id' => $PrivacyPage->id,
                'page_name' => $PrivacyPage->name,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDesc,
                          'page_title' => $pageTitle,
                'page_description' => $pageDescription,
                'banner_image'=> $pageBannerImage,
                'page_content' => $PrivacyPage->content,
            ];
        }
        return $response
        ->setData($result_array)
     
        ->toApiResponse();

    
    }




    public function terms_condition(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
    
        $TermPage = Page::where('name','Terms And Conditions')->first();
        if($TermPage){
            $pageBanner = $TermPage->image;
                 $pageTitle = $TermPage->page_title;
            $pageDescription = $TermPage->page_description;
            $pageBannerImage =  asset('storage/' . $pageBanner);
            $seoMeta = MetaBox::where('reference_id', $TermPage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        
            $result_array = [
                'id' => $TermPage->id,
                'page_name' => $TermPage->name,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDesc,
                       'page_title' => $pageTitle,
                'page_description' => $pageDescription,
                'banner_image'=> $pageBannerImage,
                'page_content' => $TermPage->content,
            ];
        }
        return $response
        ->setData($result_array)
     
        ->toApiResponse();

    
    }



    public function disclaimer(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
    
        $DisclaimPage = Page::where('name','Disclaimer')->first();
        if($DisclaimPage){
            $pageBanner = $DisclaimPage->image;
                    $pageTitle = $DisclaimPage->page_title;
            $pageDescription = $DisclaimPage->page_description;
            $pageBannerImage =  asset('storage/' . $pageBanner);
            $seoMeta = MetaBox::where('reference_id', $DisclaimPage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        
            $result_array = [
                'id' => $DisclaimPage->id,
                'page_name' => $DisclaimPage->name,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDesc,
                   'page_title' => $pageTitle,
                'page_description' => $pageDescription,
                'banner_image'=> $pageBannerImage,
                'page_content' => $DisclaimPage->content,
            ];
        }
        return $response
        ->setData($result_array)
     
        ->toApiResponse();

    
    }


    public function getProperties(Request $request, BaseHttpResponse $response)
    {

        $sale_properties = array();
        $saleProperties = array();
        $rentProperties = array();
        $offPlanProperties = array();
        $propertyRepository = app(PropertyInterface::class);
        $currentPage = $request->input('page', 1); // default to 1 if not passed
    
        $filters = [
            /*'purpose' => 'sale',*/
            'purpose' => 'Sale',
        ];

        $params = [
            'paginate' => [
                'per_page'      => 12,
                // 'current_paged' => 1,
                'current_paged' => $currentPage,
            ],
            'order_by' => ['re_properties.created_at' => 'DESC'],
        ];

        $forSaleProperties = $propertyRepository->getProperties($filters, $params);
     
        $forSaleProperties=$forSaleProperties['props'];
        if(!$forSaleProperties->isEmpty()){
            foreach ( $forSaleProperties as $key => $value) {
                /////////////////////////////////////////////////////////////
                $checkSlug = Slug::where('reference_id',$value->id)->where('reference_type','Botble\RealEstate\Models\Property')->first();
                if($checkSlug){
                    $checkSlug->key = Str::slug($value->name);
                    $checkSlug->updated_at = Carbon::now();
                    $checkSlug->update();
                    $slugDat = $checkSlug->key;
                }
                else
                {
                    $newSlug = new Slug;
                    $newSlug->key = Str::slug($value->name);
                    $newSlug->reference_id = $value->id;
                    $newSlug->reference_type = 'Botble\RealEstate\Models\Property';
                    $newSlug->prefix = 'properties';
                    $newSlug->created_at = Carbon::now();
                    $newSlug->save();
                    $slugDat = $newSlug->key;
                }
                //////////////////////////////////////////////////////////////////

                if($value->agent){
                    $valueAgent = $value->agent;
                    $agentPhone = $valueAgent->phone;
                    $agentEmail = $valueAgent->email;
                    $agentWhatsApp = $agentPhone;
                }
                else{
                    $agentPhone = null;
                    $agentEmail = null;
                    $agentWhatsApp = null;
                }
                if($value->default_image){
                     $propertyDefaultImage = asset('storage/' . $value->default_image);
                }
                else{
                     $propertyDefaultImage = null;
                }
                $slugData = Slug::where('reference_id',$value->id)->where('prefix',SlugHelper::getPrefix(Property::class))->first();
                if($slugData){
                    $propSlug = $slugData->key;
                }
                else{
                    $propSlug = null; 
                }

                if($value->dubai_location){
                    $getDubaiLocation = $value->dubai_location;
                    $dubaiLocation=$getDubaiLocation->community;
                }
                else{
                    $dubaiLocation= $value->location;
                }

                $saleProperties[] = [
                    'id' => $value->id,
                    'project_id' => $value->project_id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'slug' => $propSlug,
                    'image' => $propertyDefaultImage,
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $dubaiLocation,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                    'agent_phone' => $agentPhone,
                    'agent_email' => $agentEmail,
                    'agent_whatsapp' => $agentWhatsApp,
                ];   
            }
            $salePropertiesResult = [
                'data' => $saleProperties,
                'pagination' => [
                    'total' => $forSaleProperties->total(),
                    'per_page' => $forSaleProperties->perPage(),
                    'current_page' => $forSaleProperties->currentPage(),
                    'last_page' => $forSaleProperties->lastPage(),
                    'from' => $forSaleProperties->firstItem(),
                    'to' => $forSaleProperties->lastItem(),
                    'links' => [
                        'first' => $forSaleProperties->url(1),
                        'last' => $forSaleProperties->url($forSaleProperties->lastPage()),
                        'prev' => $forSaleProperties->previousPageUrl(),
                        'next' => $forSaleProperties->nextPageUrl(),
                    ],
                ],
            ];
        }
        else{
            $salePropertiesResult = [];
        }
    
        $filters['purpose'] = 'Rent';
        $forRentProperties = $propertyRepository->getProperties($filters, $params);
        $forRentProperties=$forRentProperties['props'];
        if(!$forRentProperties->isEmpty()){
            foreach ( $forRentProperties as $key => $value) {
                  /////////////////////////////////////////////////////////////
                  $checkSlug2 = Slug::where('reference_id',$value->id)->where('reference_type','Botble\RealEstate\Models\Property')->first();
                  if($checkSlug2){
                      $checkSlug2->key = Str::slug($value->name);
                      $checkSlug2->updated_at = Carbon::now();
                      $checkSlug2->update();
                      $slugDat2 = $checkSlug2->key;
                  }{
                      $newSlug2 = new Slug;
                      $newSlug2->key = Str::slug($value->name);
                      $newSlug2->reference_id = $value->id;
                      $newSlug2->reference_type = 'Botble\RealEstate\Models\Property';
                      $newSlug2->prefix = 'properties';
                      $newSlug2->created_at = Carbon::now();
                      $newSlug2->save();
                      $slugDat2 = $newSlug2->key;
                  }
                  //////////////////////////////////////////////////////////////////
                if($value->agent){
                    $valueAgent = $value->agent;
                    $agentPhone = $valueAgent->phone;
                    $agentEmail = $valueAgent->email;
                    $agentWhatsApp = $agentPhone;
                }
                else{
                    $agentPhone = null;
                    $agentEmail = null;
                    $agentWhatsApp = null;
                }
                $slugData = Slug::where('reference_id',$value->id)->where('prefix',SlugHelper::getPrefix(Property::class))->first();
                if($slugData){
                    $propSlug2 = $slugData->key;
                }
                else{
                    $propSlug2 = null; 
                }

                if($value->dubai_location){
                    $getDubaiLocation = $value->dubai_location;
                    $dubaiLocation2=$getDubaiLocation->community;
                }
                else{
                    $dubaiLocation2= $value->location;
                }

                if($value->default_image){
                    $propertyDefaultImage2 = asset('storage/' . $value->default_image);
                }
                else{
                     $propertyDefaultImage2 = null;
                }

                $rentProperties[] = [
                    'id' => $value->id,
                    'project_id' => $value->project_id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'slug' => $propSlug2,
                    'image' => $propertyDefaultImage2,
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $dubaiLocation2,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                    'agent_phone' => $agentPhone,
                    'agent_email' => $agentEmail,
                    'agent_whatsapp' => $agentWhatsApp,
                ];  
            }

            $rentPropertiesResult = [
                'data' => $rentProperties,
                'pagination' => [
                    'total' => $forRentProperties->total(),
                    'per_page' => $forRentProperties->perPage(),
                    'current_page' => $forRentProperties->currentPage(),
                    'last_page' => $forRentProperties->lastPage(),
                    'from' => $forRentProperties->firstItem(),
                    'to' => $forRentProperties->lastItem(),
                    'links' => [
                        'first' => $forRentProperties->url(1),
                        'last' => $forRentProperties->url($forRentProperties->lastPage()),
                        'prev' => $forRentProperties->previousPageUrl(),
                        'next' => $forRentProperties->nextPageUrl(),
                    ],
                ],
            ];
        }
        else{
            $rentPropertiesResult = [];
        }



        $filters = [
            'completion_status' => 'off_plan',
        ];
        $forOffPlanProperties = $propertyRepository->getProperties($filters, $params);
        $forOffPlanProperties=$forOffPlanProperties['props'];
        if(!$forOffPlanProperties->isEmpty()){
            foreach ( $forOffPlanProperties as $key => $value) {
                   /////////////////////////////////////////////////////////////
                   $checkSlug3 = Slug::where('reference_id',$value->id)->where('reference_type','Botble\RealEstate\Models\Property')->first();
                   if($checkSlug3){
                       $checkSlug3->key = Str::slug($value->name);
                       $checkSlug3->updated_at = Carbon::now();
                       $checkSlug3->update();
                       $slugDat3 = $checkSlug3->key;
                   }{
                       $newSlug3 = new Slug;
                       $newSlug3->key = Str::slug($value->name);
                       $newSlug3->reference_id = $value->id;
                       $newSlug3->reference_type = 'Botble\RealEstate\Models\Property';
                       $newSlug3->prefix = 'properties';
                       $newSlug3->created_at = Carbon::now();
                       $newSlug3->save();
                       $slugDat3 = $newSlug3->key;
                   }
                   //////////////////////////////////////////////////////////////////

                if($value->agent){
                    $valueAgent = $value->agent;
                    $agentPhone = $valueAgent->phone;
                    $agentEmail = $valueAgent->email;
                    $agentWhatsApp = $agentPhone;
                }
                else{
                    $agentPhone = null;
                    $agentEmail = null;
                    $agentWhatsApp = null;
                }
                $slugData = Slug::where('reference_id',$value->id)->where('prefix',SlugHelper::getPrefix(Property::class))->first();
                if($slugData){
                    $propSlug3 = $slugData->key;
                }
                else{
                    $propSlug3 = null; 
                }

                if($value->dubai_location){
                    $getDubaiLocation = $value->dubai_location;
                    $dubaiLocation3=$getDubaiLocation->community;
                }
                else{
                    $dubaiLocation3= $value->location;
                }

                if($value->default_image){
                    $propertyDefaultImage3 = asset('storage/' . $value->default_image);
                }
                else{
                     $propertyDefaultImage3 = null;
                }

                $offPlanProperties[] = [
                    'id' => $value->id,
                    'project_id' => $value->project_id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'slug' => $propSlug3,
                    'image' => $propertyDefaultImage3,
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $dubaiLocation3,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                    'agent_phone' => $agentPhone,
                    'agent_email' => $agentEmail,
                    'agent_whatsapp' => $agentWhatsApp,
                ];   
            }

            $offPlanPropertiesResult = [
                'data' => $offPlanProperties,
                'pagination' => [
                    'total' => $forOffPlanProperties->total(),
                    'per_page' => $forOffPlanProperties->perPage(),
                    'current_page' => $forOffPlanProperties->currentPage(),
                    'last_page' => $forOffPlanProperties->lastPage(),
                    'from' => $forOffPlanProperties->firstItem(),
                    'to' => $forOffPlanProperties->lastItem(),
                    'links' => [
                        'first' => $forOffPlanProperties->url(1),
                        'last' => $forOffPlanProperties->url($forOffPlanProperties->lastPage()),
                        'prev' => $forOffPlanProperties->previousPageUrl(),
                        'next' => $forOffPlanProperties->nextPageUrl(),
                    ],
                ],
            ];

            // $resultOffplanProperties = [
            //     'testmonials' => $testmonials,
            // ];


            // $responseData = [
            //     'testmonials' => $testmonials,
            //     'pagination' => [
            //         'total' => $getData->total(),
            //         'per_page' => $getData->perPage(),
            //         'current_page' => $getData->currentPage(),
            //         'last_page' => $getData->lastPage(),
            //         'from' => $getData->firstItem(),
            //         'to' => $getData->lastItem(),
            //         'links' => [
            //             'first' => $getData->url(1),
            //             'last' => $getData->url($getData->lastPage()),
            //             'prev' => $getData->previousPageUrl(),
            //             'next' => $getData->nextPageUrl(),
            //         ],
            //     ],
            // ];

        }
        else{
            $offPlanPropertiesResult = [];
        }


        $result_array = array();
        $sale_properties = [
            'forSale' => $salePropertiesResult,
            'forRent' => $rentPropertiesResult,
            'forOffPlan' => $offPlanPropertiesResult,
        ];

        $PropertyPage = Page::where('name','Properties')->first();
        if($PropertyPage){
             $pageBanner = $PropertyPage->image;
                  $pageTitle = $PropertyPage->page_title;
            $pageDescription = $PropertyPage->page_description;
            $pageBannerImage =  asset('storage/' . $pageBanner);
            $seoMeta = MetaBox::where('reference_id', $PropertyPage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        }

    

        $result_array = [
            'id' => $PropertyPage->id,
            'page_name' => $PropertyPage->name,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDesc,
               'page_title' => $pageTitle,
                'page_description' => $pageDescription,
            'banner_image'=> $pageBannerImage,
            'sale_properties' => $sale_properties,
        ];
   

        return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();
   

    }




         public function getTemplates(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
        $getAllTemplates = Template::orderBy('id','DESC')->get();
        if(!$getAllTemplates->isEmpty()){
            foreach ($getAllTemplates as $key => $template) {
                $result_array[] = [
                    'id' => $template->id,
                    'name' => $template->name,
                ];
            }
        }
          return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();
    }




          public function getProjectSites(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
        $getAllProjectSites = ProjectSite::orderBy('id','DESC')->get();
        if(!$getAllProjectSites->isEmpty()){
            foreach ($getAllProjectSites as $key => $site) {
                $result_array[] = [
                    'id' => $site->id,
                    'project_id' => $site->project_id,
                    'template_id' => $site->template_id,
                    'site_url' => $site->site_url,
                ];
            }
        }
          return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();
    }



       public function getProjects(Request $request, BaseHttpResponse $response)
    {

        $sale_projects = array();
        $saleProjects = array();
        $rentProjects = array();
        $offPlanProjects = array();
        $saleProjectsResult = array();
        $rentProjectsResult = array();
        $offplanProjectsResult = array();
        $projectRepository = app(ProjectInterface::class);
        $currentPage = $request->input('page', 1); // default to 1 if not passed
    
         $filters = [
            'status' => 'selling',
            'isArea' => 1,
        ];

        $params = [
            'paginate' => [
                'per_page'      => 12,
                // 'current_paged' => 1,
                'current_paged' => $currentPage,
            ],
            'order_by' => ['re_projects.updated_at' => 'DESC'],
        ];

   

     
        $forOffPlanProjects = $projectRepository->getProjects($filters, $params);
        // $forOffPlanProjects=$forOffPlanProjects['props'];
        // $forOffPlanProperties = $propertyRepository->getProperties($filters, $params);
        // $forOffPlanProperties=$forOffPlanProperties['props'];
     
        if(!$forOffPlanProjects->isEmpty()){
            foreach ( $forOffPlanProjects as $key => $value) {
                   /////////////////////////////////////////////////////////////
                   $checkSlug3 = Slug::where('reference_id',$value->id)->where('reference_type','Botble\RealEstate\Models\Projects')->first();
                   if($checkSlug3){
                       $checkSlug3->key = Str::slug($value->name);
                       $checkSlug3->updated_at = Carbon::now();
                       $checkSlug3->update();
                       $slugDat3 = $checkSlug3->key;
                   }{
                       $newSlug3 = new Slug;
                       $newSlug3->key = Str::slug($value->name);
                       $newSlug3->reference_id = $value->id;
                       $newSlug3->reference_type = 'Botble\RealEstate\Models\Projects';
                       $newSlug3->prefix = 'projects';
                       $newSlug3->created_at = Carbon::now();
                       $newSlug3->save();
                       $slugDat3 = $newSlug3->key;
                   }
                   //////////////////////////////////////////////////////////////////

                if($value->agent){
                    $valueAgent = $value->agent;
                    $agentPhone = $valueAgent->phone;
                    $agentEmail = $valueAgent->email;
                    $agentWhatsApp = $agentPhone;
                }
                else{
                    $agentPhone = null;
                    $agentEmail = null;
                    $agentWhatsApp = null;
                }
                $slugData = Slug::where('reference_id',$value->id)->where('prefix','projects')->first();
                if($slugData){
                    $projSlug3 = $slugData->key;
                }
                else{
                    $projSlug3 = null; 
                }

                if($value->dubaiLocation){
                    $getDubaiLocation = $value->dubaiLocation;
                    $dubaiLocation3=$getDubaiLocation->community;
                    $dubai_location_id = $getDubaiLocation->id;
                }
                else{
                    $dubaiLocation3= $value->location;
                    $dubai_location_id = $value->dubai_location_id;
                }

                if($value->images){
                    // $projectDefaultImage3 = asset('storage/' . $value->default_image);
                 
                    $projectDefaultImageNew = get_image_url($value->banner_image_updated);
                    if($projectDefaultImageNew != null){
                        $projectDefaultImage3 = $projectDefaultImageNew;
                    }
                    else{
                        $projectDefaultImage3 = get_image_url($value->image);
                    }
                }
                else{
                     $projectDefaultImage3 = null;
                     $projectDefaultImageNew = null;
                }

            

                $offPlanProjects[] = [
                    'id' => $value->id,
                    // 'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'slug' => $projSlug3,
                    'image' => $projectDefaultImage3,
                    // 'image_new' => $projectDefaultImageNew,
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price_from ? $value->price_from : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $dubaiLocation3,
                    'location_id'=>$dubai_location_id,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    // 'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                    'square' => $value->area_from ? $value->area_from .' sq.ft' : 0  .' sq.ft',
                    'agent_phone' => $agentPhone,
                    'agent_email' => $agentEmail,
                    'agent_whatsapp' => $agentWhatsApp,
                ];   
            }

            $offPlanProjectsResult = [
                'data' => $offPlanProjects,
                'pagination' => [
                    'total' => $forOffPlanProjects->total(),
                    'per_page' => $forOffPlanProjects->perPage(),
                    'current_page' => $forOffPlanProjects->currentPage(),
                    'last_page' => $forOffPlanProjects->lastPage(),
                    'from' => $forOffPlanProjects->firstItem(),
                    'to' => $forOffPlanProjects->lastItem(),
                    'links' => [
                        'first' => $forOffPlanProjects->url(1),
                        'last' => $forOffPlanProjects->url($forOffPlanProjects->lastPage()),
                        'prev' => $forOffPlanProjects->previousPageUrl(),
                        'next' => $forOffPlanProjects->nextPageUrl(),
                    ],
                ],
            ];

       
        }
        else{
            $offPlanProjectsResult = [];
        }


        $result_array = array();
        $sale_properties = [
            'forSale' => $saleProjectsResult,
            'forRent' => $rentProjectsResult,
            'forOffPlan' => $offPlanProjectsResult,
        ];

        $ProjectPage = Page::where('name','Projects')->first();
        if($ProjectPage){
             $pageBanner = $ProjectPage->image;
                 $pageTitle = $ProjectPage->page_title;
            $pageDescription = $ProjectPage->page_description;
            // $pageBannerImage =  asset('storage/' . $pageBanner);
            $pageBannerImage =  get_image_url($pageBanner);
            $seoMeta = MetaBox::where('reference_id', $ProjectPage->id)->where('reference_type','Botble\Page\Models\Page')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }
        }

    

        $result_array = [
            'id' => $ProjectPage->id,
            'page_name' => $ProjectPage->name,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDesc,
               'page_title' => $pageTitle,
                'page_description' => $pageDescription,
            'banner_image'=> $pageBannerImage,
            'sale_properties' => $sale_properties,
        ];
   

        return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();
   

    }



    public function getPropertyTypes(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
        $categoryRepository = app(CategoryInterface::class);
        $categories = $categoryRepository->pluck('re_categories.id','re_categories.name');
        if(!empty($categories)){
            foreach ($categories as $category_name => $category_id) {
                $result_array[] = [
                    'id' => $category_id,
                    'name' => $category_name,
                ];
            }
        }
   
     
     
        return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();

    }







    public function getPropertyDetail(BaseHttpResponse $response , $property_slug)
    {
   
     
        $result_array = array();
        $propertyRepository = app(PropertyInterface::class);
     

        // $property = $propertyRepository->getProperty($property_id);
        $slugRepository = app(SlugInterface::class);
        $slug = $slugRepository->getFirstBy(['slugs.key' => $property_slug, 'prefix' => SlugHelper::getPrefix(Property::class)]);
        if (!$slug) {
            abort(404);
        }
   
        $property = $propertyRepository->getProperty($slug->reference_id, ['features', 'project', 'currency', 'author', 'category']);
        if (!$property) {
            abort(404);
        }
     
        if($property){
            $multiImages = array();
            $propertyFloorPlans = array();
            $propertyBrochures = array();
            $propImages = $property->images;
            $propFloorPlans = $property->floor_plans;
            $propBrouchers = $property->brochures;
            if(!empty($propImages)){
                // Map relative paths to asset URLs
                $multiImages = array_map(function ($relativePath) {
                    return asset('storage/' . $relativePath);
                }, $propImages);
            }
            if(!empty($propFloorPlans)){
                // Map relative paths to asset URLs
                $propertyFloorPlans = array_map(function ($relativePath2) {
                    return asset('storage/' . $relativePath2);
                }, $propFloorPlans);
            }
            if(!empty($propBrouchers)){
                // Map relative paths to asset URLs
                $propertyBrochures = array_map(function ($relativePath3) {
                    return asset('storage/' . $relativePath3);
                }, $propBrouchers);
            }
           if($property->category){
             $propertyCategory= $property->category;
             $propertyType = $propertyCategory->name;
           }
           else{
            $propertyType = null;
           }

           if($property->default_image){
                $propertyDefaultImage = asset('storage/' . $property->default_image);
           }
           else{
                $propertyDefaultImage = null;
           }


            if($property->qr_code){
            $propertyQRCode = asset('storage/' . $property->qr_code);
            }
            else{
                 $propertyQRCode = null;
            }

            if($property->agent){
                $propertyAgent = $property->agent;
                $agentName = $propertyAgent->name;
                $agentImage = get_image_url($propertyAgent->profile_image);
                $agentPhone = $propertyAgent->phone;
                $agentEmail = $propertyAgent->email;
                $agentWhatsApp = $agentPhone;
            }
            else{
                $agentPhone = null;
                $agentName = null;
                $agentImage = null;
                $agentEmail = null;
                $agentWhatsApp = null;
            }

            $propertyFeatureIds =  array();
            $propertyAmenties =  array();
            $propertyFeatures = DB::table('re_property_features')
            ->where('property_id', $property->id)
            ->get();
            if(!$propertyFeatures->isEmpty()){
                foreach ($propertyFeatures as $key => $propFeature) {
                    $propertyFeatureIds[] = $propFeature->feature_id;
                }
            }
            $getPropFeatures = Feature::whereIn('id',$propertyFeatureIds)->where('status','published')->get();
            if(!$getPropFeatures->isEmpty()){
                foreach ($getPropFeatures as $key => $valueProp) {
                    $propertyAmenties[] = [
                        'name' => $valueProp->name,
                        'icon' => get_object_image(json_decode($valueProp->icon)),
                        // 'icon' =>  Theme::asset()->url('images/'.str_replace("\"","", $valueProp->icon)),
                       
                    ];
                }
            }
            $faqRaw = $property->faqs;
            $faqFormatted = [];
             // Parse the FAQ JSON
             if ($faqRaw) {
                $pairs = explode('$', $faqRaw);
                foreach ($pairs as $pair) {
                    [$question, $answer] = explode(':', $pair, 2); // limit to 2 in case answer has ":"
                    $faqFormatted[] = [
                        'question' => trim($question),
                        'answer' => trim($answer),
                    ];
                }
            }
        

             // Parse Floor Plan Details
            $floorPlanDetails = [];
            if ($property->floor_plan_details) {
                $floorPlanDetails = json_decode($property->floor_plan_details, true); // convert to array
            }




            if($property->dubai_location){
                $getDubaiLocation = $property->dubai_location;
                $dubaiLocation=$getDubaiLocation->community;
            }
            else{
                $dubaiLocation= $property->location;
            }

            $brochureLink = null;
            $propBrouchers = $property->brochures;
            if(!empty($propBrouchers)){
                // Map relative paths to asset URLs
                $propertyBrochures = array_map(function ($relativePath3) {
                    return asset('storage/' . $relativePath3);
                }, $propBrouchers);
            }
            if(isset($propertyBrochures[0])){
                $brochureLink = $propertyBrochures[0];
            }
            
            $investorProp = Investor::where('id',$property->investor_id)->first();
       
            if ($investorProp) {
                $slugDev = $slugRepository->getFirstBy(['slugs.reference_id' => $property->investor_id, 'prefix' => 'investors']);
                if($slugDev){
                    $devSlug = $slugDev->key;
                }
                else{
                    $devSlug = null;
                }
                $developerName = $investorProp->name;
                $devLogo4 = $investorProp->developer_logo;
                $DefaultImage4 = asset('storage/' .$devLogo4);
                $logo4 = str_replace(['\\"', '"'], '', $DefaultImage4);
                $logo4 = str_replace(['\\"', '\\\\', '\\'], '', $logo4);
                $logoDev4 = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo4);
    
                $developerDetails = [
                    'id' => $investorProp->id,
                    'name' => $developerName,
                    'slug' => $devSlug,
                    'logo' => $logoDev4,
                    'is_featured' => $investorProp->is_featured,
                    'status' => $investorProp->status,
                    'description' => $investorProp->description,
                ];
            }
            else{
                $developerName = '';
                $developerDetails = [];
            }
          

            $metaTitle = $property->name. ' By ' .$developerName. ' at ' .$dubaiLocation;
          
            $result_array = [
                'meta_title' => $metaTitle,
                'id' => $property->id,

                'project_id' => 196,
                'template_id' => 2,
                'project_site_id' => null,

                'name' => $property->name,
                'location' => $dubaiLocation,
                'images' => $multiImages,
                // 'project_id' => $property->project_id,
                'number_bedroom' => $property->number_bedroom,
                'number_bathroom' => $property->number_bathroom,
                'number_floor' => $property->number_floor,
                'bedroom_option' => $property->bedroom_option,
                'square' => $property->square,
                'price' => $property->price,
                'price_unit' => $property->price_unit,
                'is_featured' => $property->is_featured,
                'status' => $property->status,
                'created_at' => $property->created_at,
                'updated_at' => $property->updated_at,
                'type' => $property->type,
                'description' => $property->content,
                'currency_id' => $property->currency_id,
                'city_id' => $property->city_id,
                'period' => $property->period,
                'author_id' => $property->author_id,
                'author_type' => $property->author_type,
                'category_id' => $property->category_id,
                'property_type' => $propertyType,
                'moderation_status' => $property->moderation_status,
                'expire_date' => $property->expire_date,
                'auto_renew' => $property->auto_renew,
                'never_expired' => $property->never_expired,
                'agent_id' => $property->agent_id,
                'ad_type' => $property->ad_type,
                'Unit_Type' => $property->Unit_Type,
                'Unit_Model' => $property->Unit_Model,
                'Primary_View' => $property->Primary_View,
                'Unit_Builtup_Area' => $property->Unit_Builtup_Area,
                'Community' => $property->community,
                'Exclusive' => $property->Exclusive,
                'Cheques' => $property->Cheques,
                'Property_Name' => $property->Property_Name,
                'Property_Ref_No' => $property->Property_Ref_No,
                'Unit_Ref_No' => $property->Unit_Ref_No,
                'No_of_Rooms' => $property->No_of_Rooms,
                'long' => $property->long,
                'lat' => $property->lat,
                'title' => $property->title,
                'purpose' => $property->purpose,
                'completion_status' => $property->completion_status,
                'viewings' => $property->viewings,
                'rent_cycle' => $property->rent_cycle,
                'developer_logo' => $property->developer_logo,
                'company' => $property->company,
                'Parking' => $property->Parking,
                'price_on_application' => $property->price_on_application,
                'permit_number' => $property->permit_number,
                'xml_feed' => $property->xml_feed,
                'subcommunity' => $property->subcommunity,
                'location_id' => $property->location_id,
                'dubai_location_id' => $property->dubai_location_id,
                'living_type' => $property->living_type,
                'dewa_number' => $property->dewa_number,
                'furnish_type' => $property->furnish_type,
                'service_charges' => $property->service_charges,
                'default_image' => $propertyDefaultImage,
                'unit_number' => $property->unit_number,
                'notes' => $property->notes,
                'generic_feed' => $property->generic_feed,
                'bayut_feed' => $property->bayut_feed,
                'dubizzle_feed' => $property->dubizzle_feed,
                'show_home' => $property->show_home,
                'video' => $property->video,
            
                'milestone_payments' => $property->milestone_payments,
                'milestones_due' => $property->milestones_due,
                'milestones' => $property->milestones,
                'installment_details' => $property->installment_details,
                'installments' => $property->installments,
                'dld_waiver' => $property->dld_waiver,
              
                'per_sqft' => $property->per_sqft,
                'service_fee_waiver' => $property->service_fee_waiver,
                'completion_date' => $property->completion_date,
                'payment_plans' => $property->payment_plans,
              
                'area_from' => $property->area_from,
                'starting_price' => $property->starting_price,
             
                'availability' => $property->availability,
                'is_deleted' => $property->is_deleted,
                'is_dubai' => $property->is_dubai,
                'qr_code' => $propertyQRCode,
                'agent_name' => $agentName,
                'agent_image' => $agentImage,
                'agent_phone' => $agentPhone,
                'agent_email' => $agentEmail,
                'agent_whatsapp' => $agentWhatsApp,
                'floor_plans' => $propertyFloorPlans,
                'floor_plan_details' => $floorPlanDetails,
                'broucher_link' => $brochureLink,
                'developer_detail' => $developerDetails,
                'amenities' => $propertyAmenties,
                'faqs' => $faqFormatted,
                'category' => $property->category,
            ];
           
            return $response
            ->setData($result_array)
            // ->setError()
            // ->setMessage($ex->getMessage())
              ->setMessage('Results Retrieved')
            ->toApiResponse();
        }
        else{
            return $response
            // ->setData($result_array)
            ->setError()
            // ->setMessage($ex->getMessage())
            ->setMessage('Invalid Property ID. Does not exists')
            ->toApiResponse();
        }
    
    }
  




         public function getProjectDetail(BaseHttpResponse $response , $project_slug)
    {
   
     
        $result_array = array();
        $projectRepository = app(ProjectInterface::class);
     

        // $property = $propertyRepository->getProperty($property_id);
        $slugRepository = app(SlugInterface::class);
        $slug = $slugRepository->getFirstBy(['slugs.key' => $project_slug, 'prefix' => SlugHelper::getPrefix(Project::class)]);
        if (!$slug) {
            abort(404);
        }
   

        // $project = $projectRepository->getProject($slug->reference_id, ['features', 'project', 'currency', 'author', 'category']);
        $property = Project::with(['features', 'property', 'currency', 'category'])
        ->findOrFail($slug->reference_id);
        if (!$property) {
            abort(404);
        }
      
        if($property){
            $multiImages = array();
            $propertyFloorPlans = array();
            $propertyBrochures = array();
            $propImages = $property->images;
            $propFloorPlans = $property->floor_plan;
            $propBrouchers = $property->brochure;
            if(!empty($propImages)){
                // Map relative paths to asset URLs
                $multiImages = array_map(function ($relativePath) {
                    // return asset('storage/' . $relativePath);
                    return get_image_url($relativePath);
                }, $propImages);
            }
            if(!empty($propFloorPlans)){
                // Map relative paths to asset URLs
                $propertyFloorPlans = array_map(function ($relativePath2) {
                    // return asset('storage/' . $relativePath2);
                    return get_image_url($relativePath2);
                }, $propFloorPlans);
            }
            if(!empty($propBrouchers)){
                // Map relative paths to asset URLs
                $propertyBrochures = array_map(function ($relativePath3) {
                    // return asset('storage/' . $relativePath3);
                     return get_image_url($relativePath3);
                }, $propBrouchers);
            }
           if($property->category){
             $projectCategory= $property->category;
             $projectType = $projectCategory->name;
           }
           else{
            $projectType = null;
           }

           if($property->images){
                // $projectDefaultImage = asset('storage/' . $property->default_image);
                $projectDefaultImage = get_image_url($property->image);
           }
           else{
                $projectDefaultImage = null;
           }


            if($property->qr_code){
            // $propertyQRCode = asset('storage/' . $property->qr_code);
               $propertyQRCode = get_image_url($property->qr_code);
            }
            else{
                 $propertyQRCode = null;
            }

            if($property->agent){
                $propertyAgent = $property->agent;
                $agentName = $propertyAgent->name;
                $agentImage = get_image_url($propertyAgent->profile_image);
                $agentPhone = $propertyAgent->phone;
                $agentEmail = $propertyAgent->email;
                $agentWhatsApp = $agentPhone;
            }
            else{
                $agentPhone = null;
                $agentName = null;
                $agentImage = null;
                $agentEmail = null;
                $agentWhatsApp = null;
            }

            $propertyFeatureIds =  array();
            $propertyAmenties =  array();
       
               $propertyFeatures = DB::table('re_project_features')
            ->where('project_id', $property->id)
            ->get();
            if(!$propertyFeatures->isEmpty()){
                foreach ($propertyFeatures as $key => $propFeature) {
                    $propertyFeatureIds[] = $propFeature->feature_id;
                }
            }
            $getPropFeatures = Feature::whereIn('id',$propertyFeatureIds)->where('status','published')->get();
            if(!$getPropFeatures->isEmpty()){
                foreach ($getPropFeatures as $key => $valueProp) {
                    $propertyAmenties[] = [
                        'name' => $valueProp->name,
                        'icon' => get_object_image(json_decode($valueProp->icon)),
                        // 'icon' =>  Theme::asset()->url('images/'.str_replace("\"","", $valueProp->icon)),
                       
                    ];
                }
            }
            $faqRaw = $property->faqs;
            $faqFormatted = [];
             // Parse the FAQ JSON
             if ($faqRaw) {
                $pairs = explode('$', $faqRaw);
                foreach ($pairs as $pair) {
                    [$question, $answer] = explode(':', $pair, 2); // limit to 2 in case answer has ":"
                    $faqFormatted[] = [
                        'question' => trim($question),
                        'answer' => trim($answer),
                    ];
                }
            }
        

             // Parse Floor Plan Details
            $floorPlanDetails = [];
            if ($property->floor_plan_details) {
                $floorPlanDetails = json_decode($property->floor_plan_details, true); // convert to array
            }




            $dubaiLocationLat = null;
            $dubaiLocationLng = null;
            if($property->dubaiLocation){
                    $community = \Botble\RealEstate\Models\DubaiLocations::where('id',$property->dubai_location_id)
                    ->whereNull('subcommunity')
                    ->whereNull('property')
                    // ->whereNotNull('content')
                    // ->whereNotNull('banner_image')
                    ->whereHas('slug', function ($query) {
                            $query->where('reference_type', 'Botble\RealEstate\Models\DubaiLocations')
                                  ->where('prefix', 'communities');
                    })
                    ->first();
                if($community){
                    $getDubaiLocation = $property->dubaiLocation;
                    $dubaiLocation=$getDubaiLocation->community;
                    $locationID = $property->dubai_location_id;
                    $dubaiLocationLat = $getDubaiLocation->lat;
                    $dubaiLocationLng = $getDubaiLocation->long;
                }
                else{
                    $dubaiLocation= $property->location;
                    $locationID = null;
                    $dubaiLocationLat = $property->lat;
                    $dubaiLocationLng = $property->long;
                }
            }
            else{
                // $dubaiLocation= $property->location;
                $dubaiLocation= $property->location;
                $locationID = null;
                $dubaiLocationLat = $property->lat;
                $dubaiLocationLng = $property->long;
            }

            $brochureLink = null;
            $propBrouchers = $property->brochure;
            if(!empty($propBrouchers)){
                // Map relative paths to asset URLs
                $propertyBrochures = array_map(function ($relativePath3) {
                    // return asset('storage/' . $relativePath3);
                     return get_image_url($relativePath3);
                }, $propBrouchers);
            }
            if(isset($propertyBrochures[0])){
                $brochureLink = $propertyBrochures[0];
            }
            
            $investorProj = Investor::where('id',$property->investor_id)
                ->whereNotNull('banner_image')->whereNotNull('description')
                ->whereHas('slug', function ($query) {
                    $query->where('reference_type', 'Botble\RealEstate\Models\Investor')
                          ->where('prefix', 'investors');
                })
                ->withCount([
                'projects as total_projects_count' => function ($query) {
                    $query->where('status', 'selling'); // Only count projects with status = 1
                }])
            ->first();
       


               $communityProj = DubaiLocations::where('id',$property->dubai_location_id)
                // ->whereNotNull('content')
                // ->whereNotNull('banner_image')
                ->whereHas('slug', function ($query) {
                    $query->where('reference_type', 'Botble\RealEstate\Models\DubaiLocations')
                          ->where('prefix', 'communities');
                })
              ->withCount([
            'projects as total_projects_count' => function ($query) {
                $query->where('status', 'selling'); // Only count projects with status = 1
            }])
            ->first();


            if ($communityProj) {
                $slugDev = $slugRepository->getFirstBy(['slugs.reference_id' => $property->dubai_location_id, 'prefix' => 'communities']);
                if($slugDev){
                    $devSlug2 = $slugDev->key;
                }
                else{
                    $devSlug2 = null;
                }
                $communityName = $communityProj->community;
                
                if($communityProj->banner_image){
                    $CommunityImage = get_image_url($communityProj->banner_image);
                }
                else{
                    $CommunityImage = get_image_url('community_image2.jpeg');  
                }
                $communityDetails = [
                    'id' => $communityProj->id,
                    'name' =>  $communityName,
                    'logo' => $CommunityImage,
                    'slug' => $devSlug2,
                    'total_projects' => $communityProj->total_projects_count,
                ];
            }
            else{
                $communityDetails = [];
            }




            $developerBreadCumb = array();
            if ($investorProj) {
                $slugDev = $slugRepository->getFirstBy(['slugs.reference_id' => $property->investor_id, 'prefix' => 'investors']);
                if($slugDev){
                    $devSlug = $slugDev->key;
                }
                else{
                    $devSlug = null;
                }
                $developerName = $investorProj->name;
                $devLogo4 = $investorProj->developer_logo;
                $DefaultImage4 = asset('storage/' .$devLogo4);
                $logo4 = str_replace(['\\"', '"'], '', $DefaultImage4);
                $logo4 = str_replace(['\\"', '\\\\', '\\'], '', $logo4);
                $logoDev4 = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo4);
    
                $developerDetails = [
                    'id' => $investorProj->id,
                    'name' => $developerName,
                    'slug' => $devSlug,
                    'logo' => $logoDev4,
                    'is_featured' => $investorProj->is_featured,
                    'status' => $investorProj->status,
                    'total_projects' => $investorProj->total_projects_count,
                    'description' => $investorProj->description,
                ];
                    $URL = env('FRONTEND_LINK_DEVELOPER');
                        if($devSlug){
                            $slugDat= $devSlug;
                            $developerBreadCumb = [
                                'type' => 'Brand',
                                'name' => $developerName,
                                'url' => $URL.$slugDat,
                            ];
                        }

            }
            else{
                // $developerName = '';
                $developerName = null;
                $developerDetails = [];
            }
          

           
            $siteTitle =setting('theme-flex-home-site_title');
            $seoMeta = MetaBox::where('reference_id', $property->id)->where('reference_type','Botble\RealEstate\Models\Project')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }

            if($metaTitle == null){
                if($dubaiLocation && $developerName != ''){
                    $metaTitle = $property->name. ' at ' .$dubaiLocation. ' - ' .$developerName.' | '.$siteTitle;
                }
                else if($dubaiLocation){
                    $metaTitle = $property->name. ' at ' .$dubaiLocation.' | '.$siteTitle;
                }
                else if($developerName){
                    $metaTitle = $property->name. ' - ' .$developerName.' | '.$siteTitle;
                }
                else{
                    $metaTitle = $property->name.' | '.$siteTitle;
                }
            }
    
            if($dubaiLocation && $developerName != ''){
                $pageTITLE = $property->name. ' at ' .$dubaiLocation. ' - ' .$developerName;
            }
            else if($dubaiLocation){
                $pageTITLE = $property->name. ' at ' .$dubaiLocation;
            }
            else if($developerName){
                $pageTITLE = $property->name. ' - ' .$developerName;
            }
            else{
                $pageTITLE = $property->name;
            }
          


            // if($metaDesc == null){
            //     $metaDesc = 'Explore '.$property->name.' located at '.$dubaiLocation.' by '.$developerName.' offering '
            //     .$property->number_bedroom.' starting from '.$property->area_from.' to '.$property->area_to.' Sq.Ft. Book a FREE Consulation with A Squared Real State';
             
            // }
            if ($metaDesc == null) {
                $name = $property->name ?? '';
                $location = $dubaiLocation ?? '';
                $developer = $developerName ?? '';
                $bedrooms = $property->number_bedroom ?? '';
                $areaFrom = $property->area_from ?? '';
                $areaTo = $property->area_to ?? '';

                $metaDesc = 'Explore ';

                // Add property name if available
                if (!empty($name)) {
                    $metaDesc .= $name . ' ';
                }
            
                // Add location if available
                if (!empty($location)) {
                    $metaDesc .= 'located at ' . $location . ' ';
                }
            
                // Add developer if available
                if (!empty($developer)) {
                    $metaDesc .= 'by ' . $developer;
                }
            
                // Add bedroom info if available
                 // Handle number_bedroom with formatting
                if (!empty($bedrooms)) {
                    // Clean up leading zeros (e.g., "05" → "5")
                    $cleanedBedrooms = preg_replace('/\b0+(\d+)\b/', '$1', $bedrooms);
                
                    // If it looks like a range or descriptive string (contains letters, commas, &) → keep as-is
                    if (preg_match('/[a-zA-Z,&]/', $cleanedBedrooms)) {
                        $metaDesc .= ' offering ' . trim($cleanedBedrooms);
                    } else {
                        // Assume it's a single number
                        $num = (int)$cleanedBedrooms;
                        $bedroomLabel = $num == 1 ? 'bedroom' : 'bedrooms';
                        $metaDesc .= ' offering ' . $num . ' ' . $bedroomLabel;
                    }
                
                    $metaDesc .= ' ';
                }
            
                // Add area range if available
                if (!empty($areaFrom) && !empty($areaTo)) {
                    $metaDesc .= 'starting from ' . $areaFrom . ' to ' . $areaTo . ' Sq.Ft. ';
                } elseif (!empty($areaFrom)) {
                    $metaDesc .= 'starting from ' . $areaFrom . ' Sq.Ft. ';
                } elseif (!empty($areaTo)) {
                    $metaDesc .= 'up to ' . $areaTo . ' Sq.Ft. ';
                }
            
                // Final call to action
                $metaDesc .= 'Book a FREE Consultation with A Squared Real Estate.';
            }

          
            $breadcumbData = array();
            $locationBreadCumb = array();
            $projectBreadCumb = array();
          
            $homePageBreadCumb = [
                'type' => 'Home',
                'name' => 'Home',
                'url' => 'https://asquared.ae/',
            ];

            if($dubaiLocation){
                $URL = env('FRONTEND_LINK_LOCATION');
                if($locationID){
                    $checkSlug = Slug::where('reference_id',$locationID)->where('prefix','communities')->first();
                    if($checkSlug){
                        $slugDat= $checkSlug->key;
                        $locationBreadCumb = [
                            'type' => 'Place',
                            'name' => $dubaiLocation,
                            'url' => $URL.$slugDat,
                        ];
                    }
                } 
            }
        
            $URL = env('FRONTEND_LINK_PROJECT');
            $projectBreadCumb = [
                'type' => 'House',
                'name' => $property->name,
                'url' => $URL.$project_slug,
            ];
            $breadcumbData = [
                $homePageBreadCumb,
                $locationBreadCumb,
                $developerBreadCumb,
                $projectBreadCumb
            ];

            // $paymentPlanData = array();
            // $getPaymentPlans = $property->payment_plans;
          
            // if($getPaymentPlans){
            //     foreach ($getPaymentPlans as $key => $plan) {
            //              dd($getPaymentPlans->milestone);
            //         $paymentPlanData[] =[

            //         ];
            //     }
            // }
        
            $dubaiLocation= $property->location;
            $dubaiLocationLat = $property->lat;
            $dubaiLocationLng = $property->long;


             if(!empty($propertyAmenties)){
                $isAmenities = true;
            }
            else{
                $isAmenities = false;
            }

            if(!empty($propertyFloorPlans)){
                $isFloor = true;
            }
            else{
                $isFloor = false;
            }


            if(!empty($property->payment_plans)){
                $isPayment = true;
            }
            else{
                $isPayment = false;
            }


            if($property->long != null && $property->lat != null){
                $isLoc = true;
            }
            else{
                $isLoc = false;
            }

            if(!empty($multiImages)){
                $isImage = true;
            }
            else{
                $isImage = false;
            }


            if($property->video){
                $isVideo = true;
            }
            else{
                $isVideo = false;
            }

            if($brochureLink != null){
                $isBro = true;
            }
            else{
                $isBro = false;
            }
            $section_status = [
                'amenties' => $isAmenities,
                'floor-plans' => $isFloor,
                'payment-plan' => $isPayment,
                'location-map' => $isLoc,
                'imagesgallery' => $isImage,
                'videos' => $isVideo,
                'download-brochure' => $isBro,
            ];


            $result_array = [
                'sections_status' => $section_status,
                'breadcumb' => $breadcumbData,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDesc,
                'id' => $property->id,
                'name' => $pageTITLE,
                'location' => $dubaiLocation,
                'long' => $property->long,
                'lat' => $property->lat,
                'images' => $multiImages,
                // 'project_id' => $property->project_id,
                'number_bedroom' => $property->number_bedroom,
                'number_bathroom' => $property->number_bathroom,
                'number_floor' => $property->number_floor,
                'bedroom_option' => $property->bedroom_option,
                // 'square' => $property->square,
                'area_from' => $property->area_from,
                'area_to' => $property->area_to,
                'price_from' => $property->price_from,
                'price_to' => $property->price_to,
                // 'price_unit' => $property->price_unit,
                'is_featured' => $property->is_featured,
                'status' => $property->status,
                'created_at' => $property->created_at,
                'updated_at' => $property->updated_at,
                // 'type' => $property->type,
                'description' => $property->content,
                'description_new' => $property->new_content,
                'currency_id' => $property->currency_id,
                'city_id' => $property->city_id,
                // 'period' => $property->period,
                'author_id' => $property->author_id,
                'author_type' => $property->author_type,
                'category_id' => $property->category_id,
                'property_type' => $projectType,
                // 'moderation_status' => $property->moderation_status,
                // 'expire_date' => $property->expire_date,
                // 'auto_renew' => $property->auto_renew,
                // 'never_expired' => $property->never_expired,
                'agent_id' => $property->agent_id,
                // 'ad_type' => $property->ad_type,
                // 'Unit_Type' => $property->Unit_Type,
                // 'Unit_Model' => $property->Unit_Model,
                // 'Primary_View' => $property->Primary_View,
                // 'Unit_Builtup_Area' => $property->Unit_Builtup_Area,
                // 'Community' => $property->community,
                // 'Exclusive' => $property->Exclusive,
                // 'Cheques' => $property->Cheques,
                // 'Property_Name' => $property->Property_Name,
                // 'Property_Ref_No' => $property->Property_Ref_No,
                // 'Unit_Ref_No' => $property->Unit_Ref_No,
                // 'No_of_Rooms' => $property->No_of_Rooms,
             
                // 'title' => $property->title,
                // 'purpose' => $property->purpose,
                'completion_status' => $property->completion_status,
                // 'viewings' => $property->viewings,
                // 'rent_cycle' => $property->rent_cycle,
                // 'developer_logo' => $property->developer_logo,
                // 'company' => $property->company,
                // 'Parking' => $property->Parking,
                // 'price_on_application' => $property->price_on_application,
                // 'permit_number' => $property->permit_number,
                'xml_feed' => $property->xml_feed,
                // 'subcommunity' => $property->subcommunity,
                // 'location_id' => $property->location_id,
                'dubai_location_id' => $property->dubai_location_id,
                // 'living_type' => $property->living_type,
                // 'dewa_number' => $property->dewa_number,
                // 'furnish_type' => $property->furnish_type,
                'service_charges' => $property->service_charges,
                'default_image' => $projectDefaultImage,
                // 'unit_number' => $property->unit_number,
                // 'notes' => $property->notes,
                'generic_feed' => $property->generic_feed,
                // 'bayut_feed' => $property->bayut_feed,
                // 'dubizzle_feed' => $property->dubizzle_feed,
                'content_bayut' => $property->content_bayut,
                'content_dubizzle' => $property->content_dubizzle,
                // 'show_home' => $property->show_home,
                'video' => $property->video,
            
                // 'milestone_payments' => $property->milestone_payments,
                // 'milestones_due' => $property->milestones_due,
                // 'milestones' => $property->milestones,
                'installment_details' => $property->installment_details,
                'installments' => $property->installments,
                // 'dld_waiver' => $property->dld_waiver,
              
                // 'per_sqft' => $property->per_sqft,
                // 'service_fee_waiver' => $property->service_fee_waiver,
                'completion_date' => $property->date_finish,
                'payment_plans' => $property->payment_plans,
              
                // 'starting_price' => $property->starting_price,
             
                // 'availability' => $property->availability,
                // 'is_deleted' => $property->is_deleted,
                'is_dubai' => $property->is_dubai,
                'qr_code' => $propertyQRCode,
                'agent_name' => $agentName,
                'agent_image' => $agentImage,
                'agent_phone' => $agentPhone,
                'agent_email' => $agentEmail,
                'agent_whatsapp' => $agentWhatsApp,
                'floor_plans' => $propertyFloorPlans,
                'floor_plan_details' => $floorPlanDetails,
                'broucher_link' => $brochureLink,
                'developer_detail' => $developerDetails,
                'community_detail' => $communityDetails,
                'amenities' => $propertyAmenties,
                'faqs' => $faqFormatted,
                'category' => $property->category,
            ];
           
            return $response
            ->setData($result_array)
            // ->setError()
            // ->setMessage($ex->getMessage())
              ->setMessage('Results Retrieved')
            ->toApiResponse();
        }
        else{
            return $response
            // ->setData($result_array)
            ->setError()
            // ->setMessage($ex->getMessage())
            ->setMessage('Invalid Property ID. Does not exists')
            ->toApiResponse();
        }
    
    }















          public function getProjectDetailSection(BaseHttpResponse $response , $project_slug,$section = null)
    {
   
     
        $result_array = array();
        $projectRepository = app(ProjectInterface::class);
     

        // $property = $propertyRepository->getProperty($property_id);
        $slugRepository = app(SlugInterface::class);
        $slug = $slugRepository->getFirstBy(['slugs.key' => $project_slug, 'prefix' => SlugHelper::getPrefix(Project::class)]);
        if (!$slug) {
            abort(404);
        }
   

        // $project = $projectRepository->getProject($slug->reference_id, ['features', 'project', 'currency', 'author', 'category']);
        $property = Project::with(['features', 'property', 'currency', 'category'])
        ->findOrFail($slug->reference_id);
        if (!$property) {
            abort(404);
        }
      
        if($property){
            $multiImages = array();
            $propertyFloorPlans = array();
            $propertyBrochures = array();
            $propImages = $property->images;
            $propFloorPlans = $property->floor_plan;
            $propBrouchers = $property->brochure;
            if(!empty($propImages)){
                // Map relative paths to asset URLs
                $multiImages = array_map(function ($relativePath) {
                    // return asset('storage/' . $relativePath);
                    return get_image_url($relativePath);
                }, $propImages);
            }
            if(!empty($propFloorPlans)){
                // Map relative paths to asset URLs
                $propertyFloorPlans = array_map(function ($relativePath2) {
                    // return asset('storage/' . $relativePath2);
                    return get_image_url($relativePath2);
                }, $propFloorPlans);
            }
            if(!empty($propBrouchers)){
                // Map relative paths to asset URLs
                $propertyBrochures = array_map(function ($relativePath3) {
                    // return asset('storage/' . $relativePath3);
                     return get_image_url($relativePath3);
                }, $propBrouchers);
            }
           if($property->category){
             $projectCategory= $property->category;
             $projectType = $projectCategory->name;
           }
           else{
            $projectType = null;
           }

           if($property->images){
                // $projectDefaultImage = asset('storage/' . $property->default_image);
                $projectDefaultImage = get_image_url($property->image);
           }
           else{
                $projectDefaultImage = null;
           }


            if($property->qr_code){
            // $propertyQRCode = asset('storage/' . $property->qr_code);
               $propertyQRCode = get_image_url($property->qr_code);
            }
            else{
                 $propertyQRCode = null;
            }

            if($property->agent){
                $propertyAgent = $property->agent;
                $agentName = $propertyAgent->name;
                $agentImage = get_image_url($propertyAgent->profile_image);
                $agentPhone = $propertyAgent->phone;
                $agentEmail = $propertyAgent->email;
                $agentWhatsApp = $agentPhone;
            }
            else{
                $agentPhone = null;
                $agentName = null;
                $agentImage = null;
                $agentEmail = null;
                $agentWhatsApp = null;
            }

            $propertyFeatureIds =  array();
            $propertyAmenties =  array();
       
               $propertyFeatures = DB::table('re_project_features')
            ->where('project_id', $property->id)
            ->get();
            if(!$propertyFeatures->isEmpty()){
                foreach ($propertyFeatures as $key => $propFeature) {
                    $propertyFeatureIds[] = $propFeature->feature_id;
                }
            }
            $getPropFeatures = Feature::whereIn('id',$propertyFeatureIds)->where('status','published')->get();
            if(!$getPropFeatures->isEmpty()){
                foreach ($getPropFeatures as $key => $valueProp) {
                    $propertyAmenties[] = [
                        'name' => $valueProp->name,
                        'icon' => get_object_image(json_decode($valueProp->icon)),
                        // 'icon' =>  Theme::asset()->url('images/'.str_replace("\"","", $valueProp->icon)),
                       
                    ];
                }
            }
            $faqRaw = $property->faqs;
            $faqFormatted = [];
             // Parse the FAQ JSON
             if ($faqRaw) {
                $pairs = explode('$', $faqRaw);
                foreach ($pairs as $pair) {
                    [$question, $answer] = explode(':', $pair, 2); // limit to 2 in case answer has ":"
                    $faqFormatted[] = [
                        'question' => trim($question),
                        'answer' => trim($answer),
                    ];
                }
            }
        

             // Parse Floor Plan Details
            $floorPlanDetails = [];
            if ($property->floor_plan_details) {
                $floorPlanDetails = json_decode($property->floor_plan_details, true); // convert to array
            }




            $dubaiLocationLat = null;
            $dubaiLocationLng = null;
            if($property->dubaiLocation){
                    $community = \Botble\RealEstate\Models\DubaiLocations::where('id',$property->dubai_location_id)
                    ->whereNull('subcommunity')
                    ->whereNull('property')
                    // ->whereNotNull('content')
                    // ->whereNotNull('banner_image')
                    ->whereHas('slug', function ($query) {
                            $query->where('reference_type', 'Botble\RealEstate\Models\DubaiLocations')
                                  ->where('prefix', 'communities');
                    })
                    ->first();
                if($community){
                    $getDubaiLocation = $property->dubaiLocation;
                    $dubaiLocation=$getDubaiLocation->community;
                    $locationID = $property->dubai_location_id;
                    $dubaiLocationLat = $getDubaiLocation->lat;
                    $dubaiLocationLng = $getDubaiLocation->long;
                }
                else{
                    $dubaiLocation= $property->location;
                    $locationID = null;
                    $dubaiLocationLat = $property->lat;
                    $dubaiLocationLng = $property->long;
                }
            }
            else{
                // $dubaiLocation= $property->location;
                $dubaiLocation= $property->location;
                $locationID = null;
                $dubaiLocationLat = $property->lat;
                $dubaiLocationLng = $property->long;
            }

            $brochureLink = null;
            $propBrouchers = $property->brochure;
            if(!empty($propBrouchers)){
                // Map relative paths to asset URLs
                $propertyBrochures = array_map(function ($relativePath3) {
                    // return asset('storage/' . $relativePath3);
                     return get_image_url($relativePath3);
                }, $propBrouchers);
            }
            if(isset($propertyBrochures[0])){
                $brochureLink = $propertyBrochures[0];
            }
            
            $investorProj = Investor::where('id',$property->investor_id)
                ->whereNotNull('banner_image')->whereNotNull('description')
                ->whereHas('slug', function ($query) {
                    $query->where('reference_type', 'Botble\RealEstate\Models\Investor')
                          ->where('prefix', 'investors');
                })
                ->withCount([
                'projects as total_projects_count' => function ($query) {
                    $query->where('status', 'selling'); // Only count projects with status = 1
                }])
            ->first();
       


               $communityProj = DubaiLocations::where('id',$property->dubai_location_id)
                // ->whereNotNull('content')
                // ->whereNotNull('banner_image')
                ->whereHas('slug', function ($query) {
                    $query->where('reference_type', 'Botble\RealEstate\Models\DubaiLocations')
                          ->where('prefix', 'communities');
                })
              ->withCount([
            'projects as total_projects_count' => function ($query) {
                $query->where('status', 'selling'); // Only count projects with status = 1
            }])
            ->first();


            if ($communityProj) {
                $slugDev = $slugRepository->getFirstBy(['slugs.reference_id' => $property->dubai_location_id, 'prefix' => 'communities']);
                if($slugDev){
                    $devSlug2 = $slugDev->key;
                }
                else{
                    $devSlug2 = null;
                }
                $communityName = $communityProj->community;
                
                if($communityProj->banner_image){
                    $CommunityImage = get_image_url($communityProj->banner_image);
                }
                else{
                    $CommunityImage = get_image_url('community_image2.jpeg');  
                }
                $communityDetails = [
                    'id' => $communityProj->id,
                    'name' =>  $communityName,
                    'logo' => $CommunityImage,
                    'slug' => $devSlug2,
                    'total_projects' => $communityProj->total_projects_count,
                ];
            }
            else{
                $communityDetails = [];
            }




            $developerBreadCumb = array();
            if ($investorProj) {
                $slugDev = $slugRepository->getFirstBy(['slugs.reference_id' => $property->investor_id, 'prefix' => 'investors']);
                if($slugDev){
                    $devSlug = $slugDev->key;
                }
                else{
                    $devSlug = null;
                }
                $developerName = $investorProj->name;
                $devLogo4 = $investorProj->developer_logo;
                $DefaultImage4 = asset('storage/' .$devLogo4);
                $logo4 = str_replace(['\\"', '"'], '', $DefaultImage4);
                $logo4 = str_replace(['\\"', '\\\\', '\\'], '', $logo4);
                $logoDev4 = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo4);
    
                $developerDetails = [
                    'id' => $investorProj->id,
                    'name' => $developerName,
                    'slug' => $devSlug,
                    'logo' => $logoDev4,
                    'is_featured' => $investorProj->is_featured,
                    'status' => $investorProj->status,
                    'total_projects' => $investorProj->total_projects_count,
                    'description' => $investorProj->description,
                ];
                    $URL = env('FRONTEND_LINK_DEVELOPER');
                        if($devSlug){
                            $slugDat= $devSlug;
                            $developerBreadCumb = [
                                'type' => 'Brand',
                                'name' => $developerName,
                                'url' => $URL.$slugDat,
                            ];
                        }

            }
            else{
                // $developerName = '';
                $developerName = null;
                $developerDetails = [];
            }
          

           
            $siteTitle =setting('theme-flex-home-site_title');
            $seoMeta = MetaBox::where('reference_id', $property->id)->where('reference_type','Botble\RealEstate\Models\Project')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }

            if($metaTitle == null){
                if($dubaiLocation && $developerName != ''){
                    $metaTitle = $property->name. ' at ' .$dubaiLocation. ' - ' .$developerName.' | '.$siteTitle;
                }
                else if($dubaiLocation){
                    $metaTitle = $property->name. ' at ' .$dubaiLocation.' | '.$siteTitle;
                }
                else if($developerName){
                    $metaTitle = $property->name. ' - ' .$developerName.' | '.$siteTitle;
                }
                else{
                    $metaTitle = $property->name.' | '.$siteTitle;
                }
            }
    
            if($dubaiLocation && $developerName != ''){
                $pageTITLE = $property->name. ' at ' .$dubaiLocation. ' - ' .$developerName;
            }
            else if($dubaiLocation){
                $pageTITLE = $property->name. ' at ' .$dubaiLocation;
            }
            else if($developerName){
                $pageTITLE = $property->name. ' - ' .$developerName;
            }
            else{
                $pageTITLE = $property->name;
            }
          


            // if($metaDesc == null){
            //     $metaDesc = 'Explore '.$property->name.' located at '.$dubaiLocation.' by '.$developerName.' offering '
            //     .$property->number_bedroom.' starting from '.$property->area_from.' to '.$property->area_to.' Sq.Ft. Book a FREE Consulation with A Squared Real State';
             
            // }
            if ($metaDesc == null) {
                $name = $property->name ?? '';
                $location = $dubaiLocation ?? '';
                $developer = $developerName ?? '';
                $bedrooms = $property->number_bedroom ?? '';
                $areaFrom = $property->area_from ?? '';
                $areaTo = $property->area_to ?? '';

                $metaDesc = 'Explore ';

                // Add property name if available
                if (!empty($name)) {
                    $metaDesc .= $name . ' ';
                }
            
                // Add location if available
                if (!empty($location)) {
                    $metaDesc .= 'located at ' . $location . ' ';
                }
            
                // Add developer if available
                if (!empty($developer)) {
                    $metaDesc .= 'by ' . $developer;
                }
            
                // Add bedroom info if available
                 // Handle number_bedroom with formatting
                if (!empty($bedrooms)) {
                    // Clean up leading zeros (e.g., "05" → "5")
                    $cleanedBedrooms = preg_replace('/\b0+(\d+)\b/', '$1', $bedrooms);
                
                    // If it looks like a range or descriptive string (contains letters, commas, &) → keep as-is
                    if (preg_match('/[a-zA-Z,&]/', $cleanedBedrooms)) {
                        $metaDesc .= ' offering ' . trim($cleanedBedrooms);
                    } else {
                        // Assume it's a single number
                        $num = (int)$cleanedBedrooms;
                        $bedroomLabel = $num == 1 ? 'bedroom' : 'bedrooms';
                        $metaDesc .= ' offering ' . $num . ' ' . $bedroomLabel;
                    }
                
                    $metaDesc .= ' ';
                }
            
                // Add area range if available
                if (!empty($areaFrom) && !empty($areaTo)) {
                    $metaDesc .= 'starting from ' . $areaFrom . ' to ' . $areaTo . ' Sq.Ft. ';
                } elseif (!empty($areaFrom)) {
                    $metaDesc .= 'starting from ' . $areaFrom . ' Sq.Ft. ';
                } elseif (!empty($areaTo)) {
                    $metaDesc .= 'up to ' . $areaTo . ' Sq.Ft. ';
                }
            
                // Final call to action
                $metaDesc .= 'Book a FREE Consultation with A Squared Real Estate.';
            }

          
            $breadcumbData = array();
            $locationBreadCumb = array();
            $projectBreadCumb = array();
          
            $homePageBreadCumb = [
                'type' => 'Home',
                'name' => 'Home',
                'url' => 'https://asquared.ae/',
            ];

            if($dubaiLocation){
                $URL = env('FRONTEND_LINK_LOCATION');
                if($locationID){
                    $checkSlug = Slug::where('reference_id',$locationID)->where('prefix','communities')->first();
                    if($checkSlug){
                        $slugDat= $checkSlug->key;
                        $locationBreadCumb = [
                            'type' => 'Place',
                            'name' => $dubaiLocation,
                            'url' => $URL.$slugDat,
                        ];
                    }
                } 
            }
        
            $URL = env('FRONTEND_LINK_PROJECT');
            $projectBreadCumb = [
                'type' => 'House',
                'name' => $property->name,
                'url' => $URL.$project_slug,
            ];
         

            // $paymentPlanData = array();
            // $getPaymentPlans = $property->payment_plans;
          
            // if($getPaymentPlans){
            //     foreach ($getPaymentPlans as $key => $plan) {
            //              dd($getPaymentPlans->milestone);
            //         $paymentPlanData[] =[

            //         ];
            //     }
            // }
        
            $dubaiLocation= $property->location;
            $dubaiLocationLat = $property->lat;
            $dubaiLocationLng = $property->long;

            if(!empty($propertyAmenties)){
                $isAmenities = true;
            }
            else{
                $isAmenities = false;
            }

            if(!empty($propertyFloorPlans)){
                $isFloor = true;
            }
            else{
                $isFloor = false;
            }


            if(!empty($property->payment_plans)){
                $isPayment = true;
            }
            else{
                $isPayment = false;
            }


            if($property->long != null && $property->lat != null){
                $isLoc = true;
            }
            else{
                $isLoc = false;
            }

            if(!empty($multiImages)){
                $isImage = true;
            }
            else{
                $isImage = false;
            }


            if($property->video){
                $isVideo = true;
            }
            else{
                $isVideo = false;
            }

            if($brochureLink != null){
                $isBro = true;
            }
            else{
                $isBro = false;
            }
            $section_status = [
                'amenties' => $isAmenities,
                'floor-plans' => $isFloor,
                'payment-plan' => $isPayment,
                'location-map' => $isLoc,
                'imagesgallery' => $isImage,
                'videos' => $isVideo,
                'download-brochure' => $isBro,
            ];
            if($section){
                if($section == 'amenities'){
                    $amentiesBreadCumb = [
                        'type' => 'amenities',
                        'name' => 'Amenities',
                        'url' => $URL.$project_slug.'/amenities',
                    ];
                    $breadcumbData = [
                        $homePageBreadCumb,
                        $locationBreadCumb,
                        $developerBreadCumb,
                        $projectBreadCumb,
                        $amentiesBreadCumb,
                    ];
                    if($metaTitle != null){
                        $metaTitle .= ' - Amenities';
                    }
                    else{
                        $metaTitle = 'Project Amenities';
                    }
                    if($metaDesc != null){
                        $metaDesc .= ' Amenities.';
                    }
                    else{
                        $metaDesc = 'Project Amenities Meta Description.';
                    }
                    $result_array = [
                        'sections_status' => $section_status,
                        'meta_title' => $metaTitle,
                        'meta_description' => $metaDesc,
                        'breadcumb' => $breadcumbData,
                        'id' => $property->id,
                        'slug' => $project_slug,
                        'name' => $pageTITLE,
                        'amenities' => $propertyAmenties,
                    ];
                }
                else if($section == 'floor-plans'){
                    $floorPlansBreadCumb = [
                        'type' => 'floor-plans',
                        'name' => 'Floor Plans',
                        'url' => $URL.$project_slug.'/floor-plans',
                    ];
                    $breadcumbData = [
                        $homePageBreadCumb,
                        $locationBreadCumb,
                        $developerBreadCumb,
                        $projectBreadCumb,
                        $floorPlansBreadCumb,
                    ];
                    if($metaTitle != null){
                        $metaTitle .= ' - Floor Plans';
                    }
                    else{
                        $metaTitle = 'Project Floor Plans';
                    }
                    if($metaDesc != null){
                        $metaDesc .= ' Floor Plans.';
                    }
                    else{
                        $metaDesc = 'Project Floor Plans Meta Description.';
                    }
                    $result_array = [
                        'sections_status' => $section_status,
                        'meta_title' => $metaTitle,
                        'meta_description' => $metaDesc,
                        'breadcumb' => $breadcumbData,
                        'id' => $property->id,
                        'slug' => $project_slug,
                        'name' => $pageTITLE,
                        'floor_plans' => $propertyFloorPlans,
                        'floor_plan_details' => $floorPlanDetails,
                    ];
                }
                else if($section == 'payment-plan'){
                    $paymentPlanBreadCumb = [
                        'type' => 'payment-plan',
                        'name' => 'Payment Plan',
                        'url' => $URL.$project_slug.'/payment-plan',
                    ];
                    $breadcumbData = [
                        $homePageBreadCumb,
                        $locationBreadCumb,
                        $developerBreadCumb,
                        $projectBreadCumb,
                        $paymentPlanBreadCumb,
                    ];
                    if($metaTitle != null){
                        $metaTitle .= ' - Payment Plan';
                    }
                    else{
                        $metaTitle = 'Project Payment Plan';
                    }
                    if($metaDesc != null){
                        $metaDesc .= ' Payment Plan.';
                    }
                    else{
                        $metaDesc = 'Project Payment Plan Meta Description.';
                    }
                    $result_array = [
                        'sections_status' => $section_status,
                        'meta_title' => $metaTitle,
                        'meta_description' => $metaDesc,
                        'breadcumb' => $breadcumbData,
                        'id' => $property->id,
                        'slug' => $project_slug,
                        'name' => $pageTITLE,
                        'payment_plans' => $property->payment_plans,
                    ];
                }
                else if($section == 'location-map'){
                    $locationMapBreadCumb = [
                        'type' => 'location-map',
                        'name' => 'Location Map',
                        'url' => $URL.$project_slug.'/location-map',
                    ];
                    $breadcumbData = [
                        $homePageBreadCumb,
                        $locationBreadCumb,
                        $developerBreadCumb,
                        $projectBreadCumb,
                        $locationMapBreadCumb,
                    ];
                    if($metaTitle != null){
                        $metaTitle .= ' - Location Map';
                    }
                    else{
                        $metaTitle = 'Project Location Map';
                    }
                    if($metaDesc != null){
                        $metaDesc .= ' Location Map.';
                    }
                    else{
                        $metaDesc = 'Project Location Map Meta Description.';
                    }
                    $result_array = [
                        'sections_status' => $section_status,
                        'meta_title' => $metaTitle,
                        'meta_description' => $metaDesc,
                        'breadcumb' => $breadcumbData,
                        'id' => $property->id,
                        'slug' => $project_slug,
                        'name' => $pageTITLE,
                        'location' => $dubaiLocation,
                        'long' => $property->long,
                        'lat' => $property->lat,
                    ];
                }
                else if($section == 'imagesgallery'){
                    $imagesGalleryBreadCumb = [
                        'type' => 'imagesgallery',
                        'name' => 'Images Gallery',
                        'url' => $URL.$project_slug.'/imagesgallery',
                    ];
                    $breadcumbData = [
                        $homePageBreadCumb,
                        $locationBreadCumb,
                        $developerBreadCumb,
                        $projectBreadCumb,
                        $imagesGalleryBreadCumb,
                    ];
                    if($metaTitle != null){
                        $metaTitle .= ' - Images Gallery';
                    }
                    else{
                        $metaTitle = 'Project Images Gallery';
                    }
                    if($metaDesc != null){
                        $metaDesc .= ' Images Gallery.';
                    }
                    else{
                        $metaDesc = 'Project Images Gallery Meta Description.';
                    }
                    $result_array = [
                        'sections_status' => $section_status,
                        'meta_title' => $metaTitle,
                        'meta_description' => $metaDesc,
                        'breadcumb' => $breadcumbData,
                        'id' => $property->id,
                        'slug' => $project_slug,
                        'name' => $pageTITLE,
                        'images' => $multiImages,
                    ];
                }
                else if($section == 'videos'){
                    $videosBreadCumb = [
                        'type' => 'videos',
                        'name' => 'Videos',
                        'url' => $URL.$project_slug.'/videos',
                    ];
                    $breadcumbData = [
                        $homePageBreadCumb,
                        $locationBreadCumb,
                        $developerBreadCumb,
                        $projectBreadCumb,
                        $videosBreadCumb,
                    ];
                    if($metaTitle != null){
                        $metaTitle .= ' - Videos';
                    }
                    else{
                        $metaTitle = 'Project Videos';
                    }
                    if($metaDesc != null){
                        $metaDesc .= ' Videos.';
                    }
                    else{
                        $metaDesc = 'Project Videos Meta Description.';
                    }
                    $result_array = [
                        'sections_status' => $section_status,
                        'meta_title' => $metaTitle,
                        'meta_description' => $metaDesc,
                        'breadcumb' => $breadcumbData,
                        'id' => $property->id,
                        'slug' => $project_slug,
                        'name' => $pageTITLE,
                        'video' => $property->video,
                    ];
                }
                else if($section == 'download-brochure'){
                    $brochureBreadCumb = [
                        'type' => 'download-brochure',
                        'name' => 'Brochures',
                        'url' => $URL.$project_slug.'/download-brochure',
                    ];
                    $breadcumbData = [
                        $homePageBreadCumb,
                        $locationBreadCumb,
                        $developerBreadCumb,
                        $projectBreadCumb,
                        $brochureBreadCumb,
                    ];
                    if($metaTitle != null){
                        $metaTitle .= ' - Brochures';
                    }
                    else{
                        $metaTitle = 'Project Brochures';
                    }
                    if($metaDesc != null){
                        $metaDesc .= ' Brochures.';
                    }
                    else{
                        $metaDesc = 'Project Brochures Meta Description.';
                    }
                    $result_array = [
                        'sections_status' => $section_status,
                        'meta_title' => $metaTitle,
                        'meta_description' => $metaDesc,
                        'breadcumb' => $breadcumbData,
                        'id' => $property->id,
                        'slug' => $project_slug,
                        'name' => $pageTITLE,
                        'broucher_link' => $brochureLink,
                    ];
                }
                else{
                    abort(404);
                }
            }
            else{
                $result_array = [
                    'sections_status' => $section_status,
                    'breadcumb' => $breadcumbData,
                    'meta_title' => $metaTitle,
                    'meta_description' => $metaDesc,
                    'id' => $property->id,
                    'name' => $pageTITLE,
                    'location' => $dubaiLocation,
                    'long' => $property->long,
                    'lat' => $property->lat,
                    'images' => $multiImages,
                    
                    'number_bedroom' => $property->number_bedroom,
                    'number_bathroom' => $property->number_bathroom,
                    'number_floor' => $property->number_floor,
                    'bedroom_option' => $property->bedroom_option,
                    
                    'area_from' => $property->area_from,
                    'area_to' => $property->area_to,
                    'price_from' => $property->price_from,
                    'price_to' => $property->price_to,
                    
                    'is_featured' => $property->is_featured,
                    'status' => $property->status,
                    'created_at' => $property->created_at,
                    'updated_at' => $property->updated_at,
                    
                    'description' => $property->content,
                    'description_new' => $property->new_content,
                    'currency_id' => $property->currency_id,
                    'city_id' => $property->city_id,
                    
                    'author_id' => $property->author_id,
                    'author_type' => $property->author_type,
                    'category_id' => $property->category_id,
                    'property_type' => $projectType,
                    'agent_id' => $property->agent_id,
                    
                    
                    'completion_status' => $property->completion_status,
                    
                    'xml_feed' => $property->xml_feed,
                    
                    'dubai_location_id' => $property->dubai_location_id,
                    
                    'service_charges' => $property->service_charges,
                    'default_image' => $projectDefaultImage,
                    
                    'generic_feed' => $property->generic_feed,
                    
                    'content_bayut' => $property->content_bayut,
                    'content_dubizzle' => $property->content_dubizzle,
                    
                    'video' => $property->video,
                    
                    
                    'installment_details' => $property->installment_details,
                    'installments' => $property->installments,
                    
                    'completion_date' => $property->date_finish,
                    'payment_plans' => $property->payment_plans,
                    'is_dubai' => $property->is_dubai,
                    'qr_code' => $propertyQRCode,
                    'agent_name' => $agentName,
                    'agent_image' => $agentImage,
                    'agent_phone' => $agentPhone,
                    'agent_email' => $agentEmail,
                    'agent_whatsapp' => $agentWhatsApp,
                    'floor_plans' => $propertyFloorPlans,
                    'floor_plan_details' => $floorPlanDetails,
                    'broucher_link' => $brochureLink,
                    'developer_detail' => $developerDetails,
                    'community_detail' => $communityDetails,
                    'amenities' => $propertyAmenties,
                    'faqs' => $faqFormatted,
                    'category' => $property->category,
                ];
            }
           
           
            return $response
            ->setData($result_array)
            // ->setError()
            // ->setMessage($ex->getMessage())
              ->setMessage('Results Retrieved')
            ->toApiResponse();
        }
        else{
            return $response
            // ->setData($result_array)
            ->setError()
            // ->setMessage($ex->getMessage())
            ->setMessage('Invalid Property ID. Does not exists')
            ->toApiResponse();
        }
    
    }




      public function getProjectSiteDetail(BaseHttpResponse $response ,$template_id, $project_slug)
    {
       
        $result_array = array();
        $topBarArray = array();
        $headerArray = array();
          $sectionOneArray = array();
            $sectionTwoArray = array();
              $sectionThreeArray = array();
        $amenitiesArray = array();
        $videoSection = null;
        $imagesSliderArray = array();
        $communityFeaturesArray = array();
        $propertiesSectionArray = array();
        $faqsArray = array();
        $footerArray = array();

        $topBarArray = [
            "logo_type"=> "Text",
            "logo"=> "The Oasis Website",
            "whatsapp"=> "+923125577435",
            "email"=> "ali.750hz@gmail.com",
            "phone"=> "+923125577434"
        ];

        $headerArray = [
            "heading"=> "The Oasis Website",
            "sub_heading"=> "The Oasis Website Sub Title",
           "banner_image"=> get_image_url('page-images/banner.jpg'),
            // "banner_image"=> "http://localhost:8000/storage/page-images/developer1-dvb38oix.png"
        ];

        $sectionOneArray = [
            "title"=> "Section One Title",
            "description"=> "<p>Section One Description</p>",
            "image_one"=> get_image_url('page-images/banner-410x270.jpg'),
            "image_two"=> get_image_url('page-images/banner-410x270.jpg'),
            "image_three"=> get_image_url('page-images/banner-410x270.jpg'),
            "image_four"=> get_image_url('page-images/banner-410x270.jpg'),
            "bullet_points"=> [
                [
                    "icon"=> get_image_url('page-images/banner-150x150.jpg'),
                    "title"=> "Section One Bullet Point 1",
                    "subtitle"=> "Section One Bullet Point 1 Sub"
                ],
                [
                    "icon"=> get_image_url('page-images/banner-150x150.jpg'),
                    "title"=> "Section One Bullet Point 2",
                    "subtitle"=> "Section One Bullet Point 2 Sub"
                ]
            ]
        ];
        $sectionTwoArray = [
            "title"=> "Section Two Title",
            "description"=> "<p>TSection Two Description</p>",
            "banner_image"=> get_image_url('page-images/banner.jpg'),
            "bullet_points"=> [
                [
                    "icon"=> get_image_url('page-images/banner-150x150.jpg'),
                    "title"=> "Section Two Bullet Points 1",
                    "subtitle"=> "Section Two Bullet Points 1"
                ],
                [
                    "icon"=> get_image_url('page-images/banner-150x150.jpg'),
                    "title"=> "Section Two Bullet Points 2",
                    "subtitle"=> "Section Two Bullet Points 2"
                ]
            ]
        ];
        $sectionThreeArray = [
            "title"=> "Section Three Title",
            "description"=> "<p>Section Three Description</p>",
            "banner_image"=> get_image_url('page-images/banner.jpg'),
            "bullet_points"=> [
                [
                    "icon"=> get_image_url('page-images/banner-150x150.jpg'),
                    "title"=> "Section Three Bullet Points 1",
                    "subtitle"=> "Section Three Bullet Points 1"
                ],
                [
                    "icon"=> get_image_url('page-images/banner-150x150.jpg'),
                    "title"=> "Section Three Bullet Points 2",
                    "subtitle"=> "Section Three Bullet Points 2"
                ]
            ]
        ];
        $amenitiesArray = [
            "title"=> "Amenities Title",
            "description"=> "<p>Amenities Desc</p>",
            "amenities"=> [
                [
                    "icon"=> get_image_url('page-images/banner-150x150.jpg'),
                    "name"=> "Security",
                    "subtitle"=> "Security"
                ],
                [
                    "icon"=> get_image_url('page-images/banner-150x150.jpg'),
                    "name"=> "Wifi",
                    "subtitle"=> "Wifi"
                ]
            ]
        ];
        $communityFeaturesArray = [
            "title"=> "Community Features Title",
            "description"=> "<p>Community Decriptrion</p>",
            "image"=> get_image_url('page-images/service-ciz44grf-410x270.png'),
            "features"=> [
                [
                    "icon"=> get_image_url('page-images/banner-150x150.jpg'),
                    "name"=> "Garden",
                    "subtitle"=> "Garden Feature"
                ],
                [
                    "icon"=> get_image_url('page-images/banner-150x150.jpg'),
                    "name"=> "Lounge",
                    "subtitle"=> "Lounge Feature"
                ]
            ]
        ];
        $videoSection = "https://www.youtube.com/watch?v=blyZM1UfkEo";
        $imagesSliderArray = [
            get_image_url('page-images/service-ciz44grf-410x270.png'),
            get_image_url('page-images/service-ciz44grf-150x150.png'),
            get_image_url('page-images/aboutimg-bociejj3.png'),
             get_image_url('page-images/community-duh-1hjy.png'),
            get_image_url('page-images/contactimg-bsx6zzvs.png'),
        ];
        $propertiesSectionArray = [
            "title"=> "Properties Section",
            "description"=> "Properties Description",
            "properties"=> [
                [
                    "id"=> 8380,
                    "slug"=> "binghatti-elite",
                    "image"=> get_image_url('properties/Binghatti_Elite/images/binghatti-elite_banner.jpg'),
                    "name"=> "Binghatti Elite",
                    "bedrooms"=> 5,
                    "price"=> "1700000",
                    "area"=> 790,
                    "category"=> "Studios",
                    "brochure"=> get_image_url('page-images/brochure.pdf')
                ],
                [
                    "id"=> 9282,
                    "slug"=> "hillmont-residences",
                    "image"=> get_image_url('properties/NSHAMA_The_Mayfair/images/nshama-the-mayfair_banner.jpg'),
                    "name"=> "Hillmont Residences",
                    "bedrooms"=> 6,
                    "price"=> "1800000",
                    "area"=> 890,
                    "category"=> "Studios",
                    "brochure"=> get_image_url('page-images/brochure.pdf')
                ],
                [
                    "id"=> 9024,
                    "slug"=> "nshama-the-mayfair",
                    "image"=> get_image_url('properties/NSHAMA_The_Mayfair/images/nshama-the-mayfair_banner.jpg'),
                    "name"=> "Ocean Star 3",
                    "bedrooms"=> 6,
                    "price"=> "1800000",
                    "area"=> 890,
                    "category"=> "Studios",
                    "brochure"=> get_image_url('page-images/brochure.pdf')
                ],
            ]
        ];

        $faqsArray = [
            [
                "question"=> "Faq 1",
                "answer"=> "Faq Ans 1"
            ],
            [
                "question"=> "Faq 2",
                "answer"=> "Faq Ans 2"
            ]
        ];

        $footerArray = [
            "logo_type"=> "Text",
            "logo"=> "The Oasis Website",
            "description"=> "<p>Footer Description</p>",
            "facebook"=> "https://www.facebook.com/springfielduae",
            "twitter"=> "https://twitter.com/Springfieldubai",
            "instagram"=> "https://www.instagram.com/springfielduae/",
            "linkedin"=> "https://www.instagram.com/springfielduae/",
            "address"=> "22 Lane 4",
            "footer_line"=> "Footer Line"
        ];

          $LocationSectionArray = [
            "title"=> "Location Section",
            "description"=> "Location Section Description",
            "bullet_points"=> [
                [
                  
                    "title"=> "30 Min",
                    "subtitle"=> "To Sheikh Zayed Road"
                ],
                [
                   
                    "title"=> "20 Min",
                    "subtitle"=> "To Palm Jumeirah"
                ]
            ]
        ];



        $result_array = [
            'project_id' => 196,
            'template_id' => $template_id,
            'project_site_id' => null,
            'topBar' => $topBarArray,
            'header' => $headerArray,
            'section_one' => $sectionOneArray,
            'section_two' => $sectionTwoArray,
            'section_three' => $sectionThreeArray,
            'amenities' => $amenitiesArray,
            'community_features' => $communityFeaturesArray,
            'video' => $videoSection,
            'images_slider' => $imagesSliderArray,
            'properties' => $propertiesSectionArray,
            'location_section' => $LocationSectionArray,
            'faqs' => $faqsArray,
            'footer' => $footerArray,
        ];



        return $response
          ->setData($result_array)
          // ->setError()
          // ->setMessage($ex->getMessage())
            ->setMessage('Result Retrieved')
          ->toApiResponse();
    
  
    }




        public function getProjectSiteDetail2(BaseHttpResponse $response ,$template_id, $project_slug)
    {
        $checkTemplate = Template::where('id',$template_id)->first();
        if($checkTemplate == null){
             return $response
            ->setError()
            ->setCode(404)
            ->setMessage('Invalid Tempate ID. Does not exists')
            ->toApiResponse();
        }

        $slugRepository = app(SlugInterface::class);
        $slug = $slugRepository->getFirstBy(['slugs.key' => $project_slug, 'prefix' => SlugHelper::getPrefix(Project::class)]);
        if (!$slug) {
            return $response
            ->setError()
            ->setCode(404)
            ->setMessage('Invalid Project Slug. Does not exists')
            ->toApiResponse();
        }
   

        $project = Project::with(['features', 'property', 'currency', 'category'])
        ->findOrFail($slug->reference_id);
        if (!$project) {
            return $response
            ->setError()
            ->setCode(404)
            ->setMessage('Invalid Project Slug. Does not exists')
            ->toApiResponse();
        }


        $checkProjectSite = ProjectSite::where('template_id',$template_id)->where('project_id',$project->id)->first();
        if($checkProjectSite == null){
            return $response
            ->setError()
            ->setCode(404)
            ->setMessage('Given Project is not yet deployed on given template')
            ->toApiResponse();
        }
        $result_array = array();
        $topBarArray = array();
        $headerArray = array();
          $sectionOneArray = array();
            $sectionTwoArray = array();
              $sectionThreeArray = array();
        $amenitiesArray = array();
        $videoSection = null;
        $imagesSliderArray = array();
        $communityFeaturesArray = array();
        $propertiesSectionArray = array();
        $LocationSectionArray = array();
        $faqsArray = array();
        $footerArray = array();



        $sectionOneDecode = json_decode($checkProjectSite->secondary_bullet_points,true);
        $icons = data_get($sectionOneDecode, 'icon', []);
        $titles   = data_get($sectionOneDecode, 'title', []);
        $subtitles   = data_get($sectionOneDecode, 'subtitle', []);
        $sectionOneBulletPoints = array_map(
            function ($q, $a,$b) {
                $iconPath = asset('secondary_bullet_icons/'.$q);
                return [
                    'icon' => $iconPath,
                    'title'   => $a,
                    'subtitle'   => $b,
                ];
            },
            $icons,
            $titles,
            $subtitles
        );
     
        $sectionOneArray = [
            'title' => $checkProjectSite->secondary_title,
            'description' => $checkProjectSite->secondary_description,
            'image_one' => get_image_url($checkProjectSite->secondary_image_one),
            'image_two' => get_image_url($checkProjectSite->secondary_image_two),
            'image_three' => get_image_url($checkProjectSite->secondary_image_three),
            'image_four' => get_image_url($checkProjectSite->secondary_image_four),
            'bullet_points'=> $sectionOneBulletPoints,
        ];















        $sectionTwoDecode = json_decode($checkProjectSite->tertiary_bullet_points,true);
        $icons = data_get($sectionTwoDecode, 'icon', []);
        $titles   = data_get($sectionTwoDecode, 'title', []);
        $subtitles   = data_get($sectionTwoDecode, 'subtitle', []);
        $sectionTwoBulletPoints = array_map(
            function ($q, $a,$b) {
                $iconPath = asset('tertiary_bullet_icons/'.$q);
                return [
                    'icon' => $iconPath,
                    'title'   => $a,
                    'subtitle'   => $b,
                ];
            },
            $icons,
            $titles,
            $subtitles
        );
     
        $sectionTwoArray = [
            'title' => $checkProjectSite->tertiary_title,
            'description' => $checkProjectSite->tertiary_description,
            'banner_image' => get_image_url($checkProjectSite->tertiary_banner_image),
            'bullet_points'=> $sectionTwoBulletPoints,
        ];










        $sectionThreeDecode = json_decode($checkProjectSite->quarternary_bullet_points,true);
        $icons = data_get($sectionThreeDecode, 'icon', []);
        $titles   = data_get($sectionThreeDecode, 'title', []);
        $subtitles   = data_get($sectionThreeDecode, 'subtitle', []);
        $sectionThreeBulletPoints = array_map(
            function ($q, $a,$b) {
                $iconPath = asset('quarternary_bullet_icons/'.$q);
                return [
                    'icon' => $iconPath,
                    'title'   => $a,
                    'subtitle'   => $b,
                ];
            },
            $icons,
            $titles,
            $subtitles
        );
     
        $sectionThreeArray = [
            'title' => $checkProjectSite->quarternary_title,
            'description' => $checkProjectSite->quarternary_description,
            'banner_image' => get_image_url($checkProjectSite->quarternary_banner_image),
            'bullet_points'=> $sectionThreeBulletPoints,
        ];

        $videoSection = $checkProjectSite->video;

        if(!empty($checkProjectSite->images)){
         
            // Map relative paths to asset URLs
            $imagesSliderArray = array_map(function ($relativePath) {
                // return asset('storage/' . $relativePath);
                return get_image_url($relativePath);
            }, json_decode($checkProjectSite->images,true));
        }


       
        if($checkProjectSite->logo_type == 1){
            $logoType = __('Text');
            $Logo = $checkProjectSite->logo_text;
        }
        else{
            $logoType = __('Image');
            $Logo = get_image_url($checkProjectSite->logo_image);
        }
        $headerBannerImage = get_image_url($checkProjectSite->header_banner_image);
        $topBarArray = [
            'logo_type' => $logoType,
            'logo' => $Logo,
            'whatsapp' => $checkProjectSite->whatsapp_number,
            'email' => $checkProjectSite->email,
            'phone' => $checkProjectSite->phone_number,
        ];
        $headerArray = [
            'heading' => $checkProjectSite->heading,
            'sub_heading' => $checkProjectSite->sub_title,
            'banner_image' => $headerBannerImage,
        ];

        $featuresDecode = json_decode($checkProjectSite->community_features,true);
        $icons = data_get($featuresDecode, 'icon', []);
        $feature_ids   = data_get($featuresDecode, 'feature_id', []);
        $subtitles   = data_get($featuresDecode, 'subtitle', []);
        $featuresArray = array_map(
            function ($q, $a,$b) {
                $iconPath = asset('community_feature_icons/'.$q);
                $getFeatureInfo = Feature::where('id',$a)->first();
                if($getFeatureInfo){
                    $featureName = $getFeatureInfo->name;
                }
                else{
                     $featureName = null;
                }
                return [
                    'icon' => $iconPath,
                    'name'   => $featureName,
                    'subtitle'   => $b,
                ];
            },
            $icons,
            $feature_ids,
            $subtitles
        );
        $communityFeaturesArray = [
            'title' => $checkProjectSite->community_features_title,
            'description' => $checkProjectSite->community_features_description,
            'image' => get_image_url($checkProjectSite->community_feature_banner_image),
            'features'=>$featuresArray,
        ];



        $amenitiesDecode = json_decode($checkProjectSite->amenities,true);
        $icons = data_get($amenitiesDecode, 'icon', []);
        $amenities_ids   = data_get($amenitiesDecode, 'amenity_id', []);
        $subtitles   = data_get($amenitiesDecode, 'subtitle', []);
        $amenitiesArrayData = array_map(
            function ($q, $a,$b) {
                $iconPath = asset('amenities_icons/'.$q);
                $getAmenityInfo = Feature::where('id',$a)->first();
                if($getAmenityInfo){
                    $amenityName = $getAmenityInfo->name;
                }
                else{
                     $amenityName = null;
                }
                return [
                    'icon' => $iconPath,
                    'name'   => $amenityName,
                    'subtitle'   => $b,
                ];
            },
            $icons,
            $amenities_ids,
            $subtitles
        );
        $amenitiesArray = [
            'title' => $checkProjectSite->amenities_title,
            'description' => $checkProjectSite->amenities_description,
            'amenities'=>$amenitiesArrayData,
        ];


        $faqsDecode = json_decode($checkProjectSite->faqs,true);
        $questions = data_get($faqsDecode, 'question', []);
        $answers   = data_get($faqsDecode, 'answer', []);
        $faqsArray = array_map(
            function ($q, $a) {
                return [
                    'question' => $q,
                    'answer'   => $a,
                ];
            },
            $questions,
            $answers
        );
     
    
        $footerArray = [
            'logo_type' => $logoType,
            'logo' => $Logo,
            'description' => $checkProjectSite->footer_description,
            'facebook' => $checkProjectSite->facebook,
            'twitter' => $checkProjectSite->twitter,
            'instagram' => $checkProjectSite->instagram,
            'linkedin' => $checkProjectSite->linkedin,
            'address' => $checkProjectSite->address,
            'footer_line' => $checkProjectSite->footer_line,
        ];

        $propertiesArray = array();
        if(!$checkProjectSite->project->property->isEmpty()){
            foreach ($checkProjectSite->project->property as $key => $prop) {
                $checkSlug = Slug::where('reference_id',$prop->id)->where('reference_type','Botble\RealEstate\Models\Property')->first();
                if($checkSlug){
                    $slugDat = $checkSlug->key;
                }
                else
                {
                    continue;
                }

                // if($prop->default_image){
                //      $propertyDefaultImage = asset('storage/' . $prop->default_image);
                // }
                // else{
                //      $propertyDefaultImage = null;
                // }


                $brochureLink = null;
                $propBrouchers = $prop->brochures;
                if(!empty($propBrouchers)){
                    // Map relative paths to asset URLs
                    $propertyBrochures = array_map(function ($relativePath3) {
                        return asset('storage/' . $relativePath3);
                    }, $propBrouchers);
                }
                if(isset($propertyBrochures[0])){
                    $brochureLink = $propertyBrochures[0];
                }

                $propertiesArray[] =[
                    'id' => $prop->id,
                    'slug' => $slugDat,
                    'image' => get_image_url($prop->image),
                    'name' => $prop->image,
                    'bedrooms' => $prop->number_bedroom,
                    'price' => $prop->price,
                    'area' => $prop->square,
                    'category' => $prop->category->name,
                    'brochure' => $brochureLink,
                ];
            }
        }
        $propertiesSectionArray = [
            'title' => $checkProjectSite->properties_section_title,
            'description' => $checkProjectSite->properties_section_description,
            'properties' => $propertiesArray,
        ];
      



        $locationSectionDecode = json_decode($checkProjectSite->location_section_bullets,true);
        $titles   = data_get($locationSectionDecode, 'title', []);
        $subtitles   = data_get($locationSectionDecode, 'subtitle', []);
        $locationSectionBulletPoints = array_map(
            function ($a,$b) {
                return [
                    'title'   => $a,
                    'subtitle'   => $b,
                ];
            },
            $titles,
            $subtitles
        );


        $LocationSectionArray = [
            'title' => $checkProjectSite->location_section_title,
            'description' => $checkProjectSite->location_section_description,
            'bullet_points' => $locationSectionBulletPoints,
        ];


        $result_array = [
            'project_id' => $checkProjectSite->project_id,
            'template_id' => $checkProjectSite->template_id,
            'project_site_id' => $checkProjectSite->id,
            'topBar' => $topBarArray,
            'header' => $headerArray,
            'section_one' => $sectionOneArray,
            'section_two' => $sectionTwoArray,
            'section_three' => $sectionThreeArray,
            'amenities' => $amenitiesArray,
            'community_features' => $communityFeaturesArray,
            'video' => $videoSection,
            'images_slider' => $imagesSliderArray,
            'properties' => $propertiesSectionArray,
            'location_section' => $LocationSectionArray,
            'faqs' => $faqsArray,
            'footer' => $footerArray,
        ];



     

        return $response
          ->setData($result_array)
          // ->setError()
          // ->setMessage($ex->getMessage())
            ->setMessage('Result Retrieved')
          ->toApiResponse();
    
  
    }


          public function getProjectSiteDetail3(BaseHttpResponse $response ,$template_id, $project_slug)
    {
        $checkTemplate = Template::where('id',$template_id)->first();
        if($checkTemplate == null){
             return $response
            ->setError()
            ->setCode(404)
            ->setMessage('Invalid Tempate ID. Does not exists')
            ->toApiResponse();
        }

        $slugRepository = app(SlugInterface::class);
        $slug = $slugRepository->getFirstBy(['slugs.key' => $project_slug, 'prefix' => SlugHelper::getPrefix(Project::class)]);
        if (!$slug) {
            return $response
            ->setError()
            ->setCode(404)
            ->setMessage('Invalid Project Slug. Does not exists')
            ->toApiResponse();
        }
   

        $project = Project::with(['features', 'property', 'currency', 'category'])
        ->findOrFail($slug->reference_id);
        if (!$project) {
            return $response
            ->setError()
            ->setCode(404)
            ->setMessage('Invalid Project Slug. Does not exists')
            ->toApiResponse();
        }


        $checkProjectSite = ProjectSite::where('template_id',$template_id)->where('project_id',$project->id)->first();
        if($checkProjectSite == null){
            return $response
            ->setError()
            ->setCode(404)
            ->setMessage('Given Project is not yet deployed on given template')
            ->toApiResponse();
        }
        $result_array = array();
        $topBarArray = array();
        $headerArray = array();
          $sectionOneArray = array();
            $sectionTwoArray = array();
              $sectionThreeArray = array();
        $amenitiesArray = array();
        $videoSection = null;
        $imagesSliderArray = array();
        $communityFeaturesArray = array();
        $propertiesSectionArray = array();
        $LocationSectionArray = array();
        $faqsArray = array();
        $footerArray = array();



        $sectionOneDecode = json_decode($checkProjectSite->secondary_bullet_points,true);
        $icons = data_get($sectionOneDecode, 'icon', []);
        $titles   = data_get($sectionOneDecode, 'title', []);
        $subtitles   = data_get($sectionOneDecode, 'subtitle', []);
        $sectionOneBulletPoints = array_map(
            function ($q, $a,$b) {
                $iconPath = asset('secondary_bullet_icons/'.$q);
                return [
                    'icon' => $iconPath,
                    'title'   => $a,
                    'subtitle'   => $b,
                ];
            },
            $icons,
            $titles,
            $subtitles
        );
     
        $sectionOneArray = [
            'title' => $checkProjectSite->secondary_title,
            'description' => $checkProjectSite->secondary_description,
            'image_one' => get_image_url($checkProjectSite->secondary_image_one),
            'image_two' => get_image_url($checkProjectSite->secondary_image_two),
            'image_three' => get_image_url($checkProjectSite->secondary_image_three),
            'image_four' => get_image_url($checkProjectSite->secondary_image_four),
            'bullet_points'=> $sectionOneBulletPoints,
        ];















        $sectionTwoDecode = json_decode($checkProjectSite->tertiary_bullet_points,true);
        $icons = data_get($sectionTwoDecode, 'icon', []);
        $titles   = data_get($sectionTwoDecode, 'title', []);
        $subtitles   = data_get($sectionTwoDecode, 'subtitle', []);
        $sectionTwoBulletPoints = array_map(
            function ($q, $a,$b) {
                $iconPath = asset('tertiary_bullet_icons/'.$q);
                return [
                    'icon' => $iconPath,
                    'title'   => $a,
                    'subtitle'   => $b,
                ];
            },
            $icons,
            $titles,
            $subtitles
        );
     
        $sectionTwoArray = [
            'title' => $checkProjectSite->tertiary_title,
            'description' => $checkProjectSite->tertiary_description,
            'banner_image' => get_image_url($checkProjectSite->tertiary_banner_image),
            'bullet_points'=> $sectionTwoBulletPoints,
        ];










        $sectionThreeDecode = json_decode($checkProjectSite->quarternary_bullet_points,true);
        $icons = data_get($sectionThreeDecode, 'icon', []);
        $titles   = data_get($sectionThreeDecode, 'title', []);
        $subtitles   = data_get($sectionThreeDecode, 'subtitle', []);
        $sectionThreeBulletPoints = array_map(
            function ($q, $a,$b) {
                $iconPath = asset('quarternary_bullet_icons/'.$q);
                return [
                    'icon' => $iconPath,
                    'title'   => $a,
                    'subtitle'   => $b,
                ];
            },
            $icons,
            $titles,
            $subtitles
        );
     
        $sectionThreeArray = [
            'title' => $checkProjectSite->quarternary_title,
            'description' => $checkProjectSite->quarternary_description,
            'banner_image' => get_image_url($checkProjectSite->quarternary_banner_image),
            'bullet_points'=> $sectionThreeBulletPoints,
        ];

        $videoSection = $checkProjectSite->video;

        if(!empty($checkProjectSite->images)){
         
            // Map relative paths to asset URLs
            $imagesSliderArray = array_map(function ($relativePath) {
                // return asset('storage/' . $relativePath);
                return get_image_url($relativePath);
            }, json_decode($checkProjectSite->images,true));
        }


       
        if($checkProjectSite->logo_type == 1){
            $logoType = __('Text');
            $Logo = $checkProjectSite->logo_text;
        }
        else{
            $logoType = __('Image');
            $Logo = get_image_url($checkProjectSite->logo_image);
        }
        $headerBannerImage = get_image_url($checkProjectSite->header_banner_image);
        $topBarArray = [
            'logo_type' => $logoType,
            'logo' => $Logo,
            'whatsapp' => $checkProjectSite->whatsapp_number,
            'email' => $checkProjectSite->email,
            'phone' => $checkProjectSite->phone_number,
        ];
        $headerArray = [
            'heading' => $checkProjectSite->heading,
            'sub_heading' => $checkProjectSite->sub_title,
            'banner_image' => $headerBannerImage,
        ];

        $featuresDecode = json_decode($checkProjectSite->community_features,true);
        $icons = data_get($featuresDecode, 'icon', []);
        $feature_ids   = data_get($featuresDecode, 'feature_id', []);
        $subtitles   = data_get($featuresDecode, 'subtitle', []);
        $featuresArray = array_map(
            function ($q, $a,$b) {
                $iconPath = asset('community_feature_icons/'.$q);
                $getFeatureInfo = Feature::where('id',$a)->first();
                if($getFeatureInfo){
                    $featureName = $getFeatureInfo->name;
                }
                else{
                     $featureName = null;
                }
                return [
                    'icon' => $iconPath,
                    'name'   => $featureName,
                    'subtitle'   => $b,
                ];
            },
            $icons,
            $feature_ids,
            $subtitles
        );
        $communityFeaturesArray = [
            'title' => $checkProjectSite->community_features_title,
            'description' => $checkProjectSite->community_features_description,
            'image' => get_image_url($checkProjectSite->community_feature_banner_image),
            'features'=>$featuresArray,
        ];



        $amenitiesDecode = json_decode($checkProjectSite->amenities,true);
        $icons = data_get($amenitiesDecode, 'icon', []);
        $amenities_ids   = data_get($amenitiesDecode, 'amenity_id', []);
        $subtitles   = data_get($amenitiesDecode, 'subtitle', []);
        $amenitiesArrayData = array_map(
            function ($q, $a,$b) {
                $iconPath = asset('amenities_icons/'.$q);
                $getAmenityInfo = Feature::where('id',$a)->first();
                if($getAmenityInfo){
                    $amenityName = $getAmenityInfo->name;
                }
                else{
                     $amenityName = null;
                }
                return [
                    'icon' => $iconPath,
                    'name'   => $amenityName,
                    'subtitle'   => $b,
                ];
            },
            $icons,
            $amenities_ids,
            $subtitles
        );
        $amenitiesArray = [
            'title' => $checkProjectSite->amenities_title,
            'description' => $checkProjectSite->amenities_description,
            'amenities'=>$amenitiesArrayData,
        ];


        $faqsDecode = json_decode($checkProjectSite->faqs,true);
        $questions = data_get($faqsDecode, 'question', []);
        $answers   = data_get($faqsDecode, 'answer', []);
        $faqsArray = array_map(
            function ($q, $a) {
                return [
                    'question' => $q,
                    'answer'   => $a,
                ];
            },
            $questions,
            $answers
        );
     
    
        $footerArray = [
            'logo_type' => $logoType,
            'logo' => $Logo,
            'description' => $checkProjectSite->footer_description,
            'facebook' => $checkProjectSite->facebook,
            'twitter' => $checkProjectSite->twitter,
            'instagram' => $checkProjectSite->instagram,
            'linkedin' => $checkProjectSite->linkedin,
            'address' => $checkProjectSite->address,
            'footer_line' => $checkProjectSite->footer_line,
        ];

        $propertiesArray = array();
        if(!$checkProjectSite->project->property->isEmpty()){
            foreach ($checkProjectSite->project->property as $key => $prop) {
                $checkSlug = Slug::where('reference_id',$prop->id)->where('reference_type','Botble\RealEstate\Models\Property')->first();
                if($checkSlug){
                    $slugDat = $checkSlug->key;
                }
                else
                {
                    continue;
                }

                // if($prop->default_image){
                //      $propertyDefaultImage = asset('storage/' . $prop->default_image);
                // }
                // else{
                //      $propertyDefaultImage = null;
                // }


                $brochureLink = null;
                $propBrouchers = $prop->brochures;
                if(!empty($propBrouchers)){
                    // Map relative paths to asset URLs
                    $propertyBrochures = array_map(function ($relativePath3) {
                        return asset('storage/' . $relativePath3);
                    }, $propBrouchers);
                }
                if(isset($propertyBrochures[0])){
                    $brochureLink = $propertyBrochures[0];
                }

                $propertiesArray[] =[
                    'id' => $prop->id,
                    'slug' => $slugDat,
                    'image' => get_image_url($prop->image),
                    'name' => $prop->image,
                    'bedrooms' => $prop->number_bedroom,
                    'price' => $prop->price,
                    'area' => $prop->square,
                    'category' => $prop->category->name,
                    'brochure' => $brochureLink,
                ];
            }
        }
        $propertiesSectionArray = [
            'title' => $checkProjectSite->properties_section_title,
            'description' => $checkProjectSite->properties_section_description,
            'properties' => $propertiesArray,
        ];
      



        $locationSectionDecode = json_decode($checkProjectSite->location_section_bullets,true);
        $titles   = data_get($locationSectionDecode, 'title', []);
        $subtitles   = data_get($locationSectionDecode, 'subtitle', []);
        $locationSectionBulletPoints = array_map(
            function ($a,$b) {
                return [
                    'title'   => $a,
                    'subtitle'   => $b,
                ];
            },
            $titles,
            $subtitles
        );


        $LocationSectionArray = [
            'title' => $checkProjectSite->location_section_title,
            'description' => $checkProjectSite->location_section_description,
            'bullet_points' => $locationSectionBulletPoints,
        ];


        $result_array = [
            'project_id' => $checkProjectSite->project_id,
            'template_id' => $checkProjectSite->template_id,
            'project_site_id' => $checkProjectSite->id,
            'topBar' => $topBarArray,
            'header' => $headerArray,
            'section_one' => $sectionOneArray,
            'section_two' => $sectionTwoArray,
            'section_three' => $sectionThreeArray,
            'amenities' => $amenitiesArray,
            'community_features' => $communityFeaturesArray,
            'video' => $videoSection,
            'images_slider' => $imagesSliderArray,
            'properties' => $propertiesSectionArray,
            'location_section' => $LocationSectionArray,
            'faqs' => $faqsArray,
            'footer' => $footerArray,
        ];



     

        return $response
          ->setData($result_array)
          // ->setError()
          // ->setMessage($ex->getMessage())
            ->setMessage('Result Retrieved')
          ->toApiResponse();
    
  
    }



    public function postContact(ContactRequestApi $request, BaseHttpResponse $response)
    {
        try {
          
            $contactRepository = app(ContactInterface::class);
            $contact = $contactRepository->getModel();
            $contact->fill($request->input());
            $ajax = $request->input('ajax');

            $contactRepository->createOrUpdate($contact);

            EmailHandler::setModule(CONTACT_MODULE_SCREEN_NAME)
                ->setVariableValues([
                    'contact_name'    => $contact->name ?? 'N/A',
                    'contact_subject' => $contact->subject ?? 'N/A',
                    'contact_email'   => $contact->email ?? 'N/A',
                    'contact_phone'   => $contact->phone ?? 'N/A',
                    'contact_address' => $contact->address ?? 'N/A',
                    'contact_content' => $contact->content ?? 'N/A',
                ])
                ->sendUsingTemplate('notice');
                if(!empty($ajax)){
                    echo json_encode(['status' => 200, 'message' => 'Thank you for contacting asquared.']);
                    exit;
                }
            return $response->setMessage(trans('plugins/contact::contact.email.success'));
        } catch (Exception $exception) {
            info($exception->getMessage());
            return $response
                ->setError()
                ->setMessage(trans('plugins/contact::contact.email.failed'));
        }
    }





    public function getPostContactPurposes(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
    
        $result_array = [
            'buy a property' => "I'd like to buy a property",
            'discuss advertising' => "I'd like to discuss advertising",
            'business idea' => "I'd like to share a business idea",
            'list property' => "I'd like to list a proeprty with you",
            'general comment' => "I have a general comment",
            'rent a property' => "I'd like to rent a property",
            'join team' => "I'd like to join your team",
        ];
        return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();

    }







    public function getDevelopers(Request $request, BaseHttpResponse $response)
    {

        $result_array = array();
        $investors = array();
        $slugDat = null;
        $investorRepository = app(InvestorInterface::class);
        
        $search_text = $request->search_text;
        $filter_by = $request->filter_by;


        $query = Investor::where('status', 'published')
         ->whereNotNull('banner_image')
         ->whereNotNull('description')
         ->withCount([
        'projects as projects_count' => function ($query) {
            $query->where('status', 'selling'); 
        },
        'communities' 
        ])
        ->whereHas('slug', function ($query) {
            $query->where('reference_type', 'Botble\RealEstate\Models\Investor')
                  ->where('prefix', 'investors');
        })
        ->with(['slug' => function ($query) {
            $query->where('reference_type', 'Botble\RealEstate\Models\Investor')
                  ->where('prefix', 'investors');
        }]);

         // Apply search filter on developer name
        if (!empty($search_text)) {
            $query->where('name', 'LIKE', '%' . $search_text . '%');
        }
     

        // Apply community filter by checking if developer has projects in that community
        if (!empty($filter_by)) {
            $query->whereHas('projects', function ($projectQuery) use ($filter_by) {
                $projectQuery->where('dubai_location_id', $filter_by);
            });
        }


        $forDevelopers = $query
        ->orderBy('projects_count', 'DESC')
        ->orderBy('id', 'DESC')
        ->paginate(12);

      

        if(!$forDevelopers->isEmpty()){
            foreach ($forDevelopers as $key => $forDev) {
                if($forDev->banner_image){
                    $defaultBannerImageNew = get_image_url($forDev->banner_image_updated);
                    if($defaultBannerImageNew != null){
                        $defaultBannerImage = $defaultBannerImageNew;
                    }
                    else{
                        $defaultBannerImage = get_image_url($forDev->banner_image);
                    }
                }
                else{
                    $defaultBannerImage = get_image_url('developer-banners/placeholder.png');
                }
             
                $defaultLogoImage = get_image_url($forDev->developer_logo);
                $DefaultImage = asset('storage/' . $forDev->developer_logo);
                $logo = str_replace(['\\"', '"'], '', $DefaultImage);
                $logo = str_replace(['\\"', '\\\\', '\\'], '', $logo);

                // Ensure there's a slash between folder and filename if missing
                $logo = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo);
            
                $slugDat = optional($forDev->slug)->key; // safe access to the 
               
                if($forDev->description){
                    // $shortDescription = $this->limitWordsWithTags($forDev->description, 50);
                    $descriptionWords = str_word_count(strip_tags($forDev->description), 1);
                    $shortDescription = implode(' ', array_slice($descriptionWords, 0, 500));
                    if (count($descriptionWords) > 500) {
                        $shortDescription .= '...';
                    }
                }
                else{
                    $shortDescription = null;
                }
              
            
                $investors[] = [
                    'id' => $forDev->id,
                    'name' => $forDev->name,
                    'slug' => $slugDat,
                    // 'logo' => $logo,
                    'logo' => $defaultLogoImage,
                    'banner_image' => $defaultBannerImage,
                    'projects' => $forDev->projects_count,
                    'communities' => $forDev->communities_count,
                    'description' => $shortDescription,
                ];
            }
               $result_array = [
                'developers' => $investors,
                'pagination' => [
                    'total' => $forDevelopers->total(),
                    'per_page' => $forDevelopers->perPage(),
                    'current_page' => $forDevelopers->currentPage(),
                    'last_page' => $forDevelopers->lastPage(),
                    'from' => $forDevelopers->firstItem(),
                    'to' => $forDevelopers->lastItem(),
                    'links' => [
                        'first' => $forDevelopers->url(1),
                        'last' => $forDevelopers->url($forDevelopers->lastPage()),
                        'prev' => $forDevelopers->previousPageUrl(),
                        'next' => $forDevelopers->nextPageUrl(),
                    ],
                ],
            ];
        }
    
    

       



        return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();
   

    }




  public function limitWordsWithTags($string, $wordLimit = 50)
{
    // Load the string into DOMDocument
    $doc = new DOMDocument();
    @$doc->loadHTML('<?xml encoding="utf-8" ?>' . $string); // @ to suppress warnings

    // Get all text nodes
    $xpath = new DOMXPath($doc);
    $textNodes = $xpath->query('//text()[not(ancestor::script)][not(ancestor::style)]');

    $wordCount = 0;
    $nodesToRemove = [];

    foreach ($textNodes as $node) {
        $words = preg_split('/\s+/', trim($node->nodeValue), -1, PREG_SPLIT_NO_EMPTY);
        $wordCount += count($words);

        if ($wordCount > $wordLimit) {
            $wordsToKeep = array_slice($words, 0, $wordLimit - ($wordCount - count($words)));
            $node->nodeValue = implode(' ', $wordsToKeep) . '...';
            $nodesToRemove[] = $node;
        }
    }

    // Remove excess text nodes
    foreach ($nodesToRemove as $node) {
        $next = $node->nextSibling;
        while ($next) {
            $next->parentNode->removeChild($next);
            $next = $node->nextSibling;
        }
    }

    // Extract the HTML, removing DOCTYPE and html/body tags
    $body = $doc->getElementsByTagName('body')->item(0);
    $result = '';
    foreach ($body->childNodes as $child) {
        $result .= $doc->saveHTML($child);
    }

    return $result;
}



    public function getDeveloperDetail(BaseHttpResponse $response , $developer_slug)
    {

        $result_array = array();
     
        // $property = $propertyRepository->getProperty($property_id);
        $slugRepository = app(SlugInterface::class);
     
        $slug = $slugRepository->getFirstBy(['slugs.key' => $developer_slug, 'prefix' => 'investors']);
        if (!$slug) {
            abort(404);
        }
   
        $investor = Investor::where('id',$slug->reference_id)
        ->withCount([
        'projects as total_projects_count' => function ($query) {
            $query->where('status', 'selling'); // Only count projects with status = 1
        }])
        ->first();
    
        if (!$investor) {

            abort(404);
        }
     
        if($investor){
            $developer_projects = array();
            $developer_property_types = array();
           $DefaultImage = asset('storage/' .$investor->developer_logo);
           $logo = str_replace(['\\"', '"'], '', $DefaultImage);
           $logo = str_replace(['\\"', '\\\\', '\\'], '', $logo);

           // Ensure there's a slash between folder and filename if missing
           $logo = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $logo);


           $DefaultBannerImage = asset('storage/' .$investor->banner_image);
           $banner_image = str_replace(['\\"', '"'], '', $DefaultBannerImage);
           $banner_image = str_replace(['\\"', '\\\\', '\\'], '', $banner_image);
           $banner_image = preg_replace('/(developer-logos-\d+)([a-zA-Z0-9\-]+\.(png|jpg|jpeg|gif))/', '$1/$2', $banner_image);


            // $developerProperties = Property::where('investor_id',$investor->id)->get();
            // if(!$developerProperties->isEmpty()){
            //     foreach ($developerProperties as $key => $devProp) {
            //         $slug2 = $slugRepository->getFirstBy(['slugs.reference_id' => $devProp->id, 'prefix' => 'properties']);
            //         if($slug2){
            //             $devPropSlug = $slug2->key;
            //         }
            //         else{
            //             $devPropSlug = null;
            //         }

            //         if($devProp->default_image){
            //             $propertyDefaultImage = asset('storage/' . $devProp->default_image);
            //        }
            //        else{
            //             $propertyDefaultImage = null;
            //        }

            //         $developer_properties[] = [
            //             'id' => $devProp->id,
            //             'name' => $devProp->name,
            //             'slug' => $devPropSlug,
            //             'default_image' =>  $propertyDefaultImage,
            //         ];
            //     }
            // }






               $developerProjects = Project::where('investor_id',$investor->id)->get();
            if(!$developerProjects->isEmpty()){
                foreach ($developerProjects as $key => $devProp) {
                    $slug2 = $slugRepository->getFirstBy(['slugs.reference_id' => $devProp->id, 'prefix' => 'projects']);
                    if($slug2){
                        $devPropSlug = $slug2->key;
                    }
                    else{
                        $devPropSlug = null;
                    }

                    if($devProp->images){
                        // $propertyDefaultImage = asset('storage/' . $devProp->default_image);
                        $propertyDefaultImage = get_image_url($devProp->image);
                   }
                   else{
                        $propertyDefaultImage = null;
                   }

                    $developer_projects[] = [
                        'id' => $devProp->id,
                        'name' => $devProp->name,
                        'slug' => $devPropSlug,
                        'default_image' =>  $propertyDefaultImage,
                    ];
                }
            }
            
           

          
            $getDevProp = Project::where('investor_id',$investor->id)->first();
            if($getDevProp != null){
                $devPropName = $getDevProp->name;
                if($getDevProp->dubaiLocation){
                    $getDubaiLocation = $getDevProp->dubaiLocation;
                    $devPropLocation=$getDubaiLocation->community;
                }
                else{
                    $devPropLocation= $getDevProp->location;
                }
                // $metaTitle = $property->name. ' By ' .$investor->name. ' at ' .$dubaiLocation;
                $metaTitle = $investor->name. ' Off Plan Projects in Dubai UAE - Luxury Real Estate Projects ';
                // <Developer Name> Off Plan Projects in Dubai UAE - Luxury Real Estate Projects

            }
            else{
                $metaTitle = 'Developers';
            }
            $investorId = $investor->id;
            $categories = Category::whereHas('pivotProjects', function ($query) use ($investorId) {
                $query->whereHas('investor', function ($q) use ($investorId) {
                    $q->where('id', $investorId);
                });
            })->get();
            // dd($categories);
            if(!$categories->isEmpty()){
                foreach ($categories as $key => $cat) {
                    $developer_property_types[] = [
                        'id' => $cat->id,
                        'name' => $cat->name,
                    ];
                }
            }
        
            // $totalDubaiLocations = DB::table('re_properties')
            //     ->where('investor_id', $investorId)
            //     ->distinct('dubai_location_id')
            //     ->count('dubai_location_id');

                $totalDubaiLocations = DB::table('re_projects')
                ->where('investor_id', $investorId)
                ->distinct('dubai_location_id')
                ->count('dubai_location_id');

                // $totalProjects = DB::table('re_properties')
                // ->where('investor_id', $investorId)
                // ->whereNotNull('project_id')
                // ->where('project_id', '!=', 0)
                // ->distinct('project_id')
                // ->count('project_id');

        

                $totalProjects = DB::table('re_projects')
                ->where('investor_id', $investorId)
                ->where('status', 'selling')
                ->count('id');


            $result_array = [
                'meta_title' => $metaTitle,
                   'seo_title' => $investor->seo_title,
                      'seo_description' => $investor->seo_description,
                'id' => $investor->id,
                'name' => $investor->name,
                'slug' => $developer_slug,
                'logo' => $logo,
                'banner_image' => $banner_image,
                'description' => $investor->description,
                'developer_communities' => $totalDubaiLocations,
                'total_developer_projects' => $investor->total_projects_count,
                'developer_properties' => $developer_projects,
                'developer_property_types' => $developer_property_types
            ];
           
            return $response
            ->setData($result_array)
            // ->setError()
            // ->setMessage($ex->getMessage())
              ->setMessage('Result Retrieved')
            ->toApiResponse();
        }
        else{
            return $response
            // ->setData($result_array)
            ->setError()
            // ->setMessage($ex->getMessage())
            ->setMessage('Invalid Investor ID. Does not exists')
            ->toApiResponse();
        }
    
    }
  







    public function importInvestors(Excel $excel,Request $request,BaseHttpResponse $response)
    {
        if(!$request->hasFile('import_file')){
            // $response['status'] = false;
            // $response['message'] = 'Please upload excel file';
            // return response()->json($response,500);

            return $response
            ->setMessage('Please upload excel file.')
            ->setPreviousUrl(url()->previous())->toApiResponse();
        }
        try {
            $investorImport = new InvestorImport();
                // Initiate the import process
            Excel::import($investorImport, $request->file('import_file'));
            // Excel::import(new InvestorImport(), $request->file('import_file'));
            // Return success message
            return $response
            ->setMessage('Import started at background now...')
            ->setData(['import_id' => $investorImport->getImportId()])
            ->setPreviousUrl(url()->previous())->toApiResponse();
 
         } catch (\Exception $e) {
             // Log the error for debugging
             Log::error('Investor import failed: ' . $e->getMessage());
             return $response
                 ->setError()
                 ->setMessage('Failed to start import: ' . $e->getMessage())
                 ->setPreviousUrl(url()->previous())->toApiResponse();
         }

   
    }




    public function checkInvestorImportStatus(Request $request, BaseHttpResponse $response)
{
    $importId = $request->input('import_id');
    if (!$importId) {
        return $response
            ->setError()
            ->setMessage('Import ID is required.')
            ->toApiResponse();
    }

    // Fetch stats directly from cache using the provided importId
    $stats = Cache::get($importId, [
        'inserted' => 0,
        'updated' => 0,
        'rejected' => 0,
        'total' => 0,
        'processed' => 0,
    ]);

    // Check if import is complete
    $isComplete = $stats['processed'] >= $stats['total'];
    // Generate message similar to InvestorImport::getMessage
    $message = $isComplete
        ? "Import completed: {$stats['inserted']} inserted, {$stats['updated']} updated, {$stats['rejected']} rejected."
        : 'Import is still processing...';

    return $response
        ->setData([
            'total' => $stats['total'],
            'inserted' => $stats['inserted'],
            'updated' => $stats['updated'],
            'rejected' => $stats['rejected'],
            'processed' => $stats['processed'],
            'is_complete' => $isComplete,
           'message' => $message,
        ])
        ->setMessage($isComplete ? 'Import completed.' : 'Import in progress.')
        ->toApiResponse();
}




public function importProjects(Excel $excel,Request $request,BaseHttpResponse $response)
{
    if(!$request->hasFile('import_file')){
        // $response['status'] = false;
        // $response['message'] = 'Please upload excel file';
        // return response()->json($response,500);

        return $response
        ->setMessage('Please upload excel file.')
        ->setPreviousUrl(url()->previous())->toApiResponse();
    }
    try {
        $projectImport = new ProjectImport();
            // Initiate the import process
        Excel::import($projectImport, $request->file('import_file'));
        // Excel::import(new ProjectImport(), $request->file('import_file'));
        // Return success message
        return $response
        ->setMessage('Import started at background now...')
        ->setData(['import_id' => $projectImport->getImportId()])
        ->setPreviousUrl(url()->previous())->toApiResponse();

     } catch (\Exception $e) {
         // Log the error for debugging
         Log::error('Project import failed: ' . $e->getMessage());
         return $response
             ->setError()
             ->setMessage('Failed to start import: ' . $e->getMessage())
             ->setPreviousUrl(url()->previous())->toApiResponse();
     }


}




public function checkProjectImportStatus(Request $request, BaseHttpResponse $response)
{
    $importId = $request->input('import_id');
    if (!$importId) {
        return $response
            ->setError()
            ->setMessage('Import ID is required.')
            ->toApiResponse();
    }

    // Fetch stats directly from cache using the provided importId
    $stats = Cache::get($importId, [
        'inserted' => 0,
        'updated' => 0,
        'rejected' => 0,
        'total' => 0,
        'processed' => 0,
    ]);

    // Check if import is complete
    $isComplete = $stats['processed'] >= $stats['total'];
    // Generate message similar to InvestorImport::getMessage
    $message = $isComplete
        ? "Import completed: {$stats['inserted']} inserted, {$stats['updated']} updated, {$stats['rejected']} rejected."
        : 'Import is still processing...';

    return $response
        ->setData([
            'total' => $stats['total'],
            'inserted' => $stats['inserted'],
            'updated' => $stats['updated'],
            'rejected' => $stats['rejected'],
            'processed' => $stats['processed'],
            'is_complete' => $isComplete,
           'message' => $message,
        ])
        ->setMessage($isComplete ? 'Import completed.' : 'Import in progress.')
        ->toApiResponse();
}






public function postConsult(ConsultRequestApi $request, BaseHttpResponse $response,    PropertyInterface $propertyRepository,
ProjectInterface $projectRepository)
{
    try {
     
        $consultRepository = app(ConsultInterface::class);
        $consult = $consultRepository->getModel();

        $sendTo = null;
        $link = null;
        $subject = null;
       
        if($request->input('project_id')){
            $checkProj = Project::where('id',$request->input('project_id'))->first();
            if($checkProj == null){
                return $response
                ->setError()
                ->setMessage('Given Project ID Does Not Exists'); 
            }
            $request->merge(['project_id' => $request->input('project_id')]);
           
            $project = $projectRepository->findById($request->input('project_id'));
         
            if ($project) {
                $link = $project->url;
                $subject = $project->name;
            }
        }
     
        if($request->input('property_id')){
            $checkProp = Property::where('id',$request->input('property_id'))->first();
            if($checkProp == null){
                return $response
                ->setError()
                ->setMessage('Given Property ID Does Not Exists'); 
            }
            $request->merge(['property_id' => $request->input('property_id')]);
            $property = $propertyRepository->findById($request->input('property_id'), ['author']);
            if ($property && $property->author->email) {
                $sendTo = $property->author->email;
                $link = $property->url;
                $subject = $property->name;
            }
        }
         
        if($request->input('template_id')){
            $checkTemp = Template::where('id',$request->input('template_id'))->first();
            if($checkTemp == null){
                return $response
                ->setError()
                ->setMessage('Given Template ID Does Not Exists'); 
            }
            $request->merge(['template_id' => $request->input('template_id')]);
        }
        
       
        if($request->input('project_site_id')){
          
            $checkProjSite = ProjectSite::where('id',$request->input('project_site_id'))->first();
            if($checkProjSite == null){
                return $response
                ->setError()
                ->setMessage('Given Project Site ID Does Not Exists'); 
            }
            $request->merge(['project_site_id' => $request->input('project_site_id')]);
        }
    
       $consult->fill($request->input());
        
        EmailHandler::setModule(REAL_ESTATE_MODULE_SCREEN_NAME)
            ->setVariableValues([
                'consult_name'    => $consult->name ?? 'N/A',
                'consult_email'   => $consult->email ?? 'N/A',
                'consult_phone'   => $consult->phone ?? 'N/A',
                'consult_content' => $consult->content ?? 'N/A',
                'consult_link'    => $link ?? 'N/A',
                'consult_subject' => $subject ?? 'N/A',
            ])
            ->sendUsingTemplate('notice', $sendTo);
  
 
             
     
     
        $consultRepository->createOrUpdate($consult);
                  
        $mapped = $this->mapLead($consult);
     
        // $mapped['COMMENTS'] .= "\n\nInternal Lead ID: " . $consult->id;
     
        // dd($mapped);
        $this->pushToBitrix($mapped);

     

        return $response->setMessage(trans('plugins/real-estate::consult.email.success'));
    } catch (Exception $ex) {
        info($ex->getMessage());
        return $response
            ->setError()
            ->setMessage(trans('plugins/real-estate::consult.email.failed'));
    }
}






protected function mapLead($lead)
{
    if($lead->property){
        $leadProperty = $lead->property;
        $propertyReference = $leadProperty->Property_Ref_No;
    }
    else{
        $propertyReference ='No Ref'; 
    }
 
    if($propertyReference == 'No Ref'){
         return [
            'TITLE' => 'New Lead from Website',
            'SOURCE_ID' => 'WEB',
            'NAME' => $lead->name ?? 'Unknown',
            'EMAIL' => [
                ['VALUE' => $lead->email ?? '', 'VALUE_TYPE' => 'WORK']
            ],
            'PHONE' => [
                ['VALUE' => $lead->phone ?? '', 'VALUE_TYPE' => 'WORK']
            ],
            // 'COMMENTS' => $lead->content ?? '',
      
        ];
    }
    else{
         return [
            'TITLE' => 'New Lead from Website - ' . ($propertyReference),
            'SOURCE_ID' => 'WEB',
            'NAME' => $lead->name ?? 'Unknown',
            'EMAIL' => [
                ['VALUE' => $lead->email ?? '', 'VALUE_TYPE' => 'WORK']
            ],
            'PHONE' => [
                ['VALUE' => $lead->phone ?? '', 'VALUE_TYPE' => 'WORK']
            ],
            // 'COMMENTS' => $lead->content ?? '',
      
        ];
    }
   
}





protected function pushToBitrix(array $fields)
{
    
    $response = Http::post(env('BITRIX_WEBHOOK_URL'), [
        'fields' => $fields,
    ]);
    if (!$response->successful()) {
        Log::error('Failed to push lead to Bitrix: ' . $response->body());
    }
}







public function getTestmonials(Request $request, BaseHttpResponse $response)
{

    $testmonials = array();
    $result_testmonials = array();

    $getData = Agent::orderBy('id','DESC')->paginate(20);

    if(!$getData->isEmpty()){
        foreach ( $getData as $key => $value) {
            $testmonials[] = [
                'id' => $value->id,
                'name' => $value->name,
                'title' => $value->title,
                'phone' => $value->phone,
                'email' => $value->email,
                'whats_app' => $value->phone,
                'pic' =>  get_image_url($value->profile_image),
            ];   
        }
    }

    $responseData = [
        'testmonials' => $testmonials,
        'pagination' => [
            'total' => $getData->total(),
            'per_page' => $getData->perPage(),
            'current_page' => $getData->currentPage(),
            'last_page' => $getData->lastPage(),
            'from' => $getData->firstItem(),
            'to' => $getData->lastItem(),
            'links' => [
                'first' => $getData->url(1),
                'last' => $getData->url($getData->lastPage()),
                'prev' => $getData->previousPageUrl(),
                'next' => $getData->nextPageUrl(),
            ],
        ],
    ];
    return $response
    ->setData($responseData)
    ->toApiResponse();
}






public function getTestmonialsData(Request $request, BaseHttpResponse $response)
{

    $testmonials = array();
    $result_testmonials = array();

    $getData = Testimonial::orderBy('id','DESC')->paginate(20);

    if(!$getData->isEmpty()){
        foreach ( $getData as $key => $value) {
            $testmonials[] = [
                'id' => $value->id,
                'name' => $value->name,
                'pic' => get_object_image($value->picture),
                'review_date' => $value->review_date,
                'rating' => $value->rating,
                'review' => $value->review,
            ];   
        }
    }

    $responseData = [
        'testmonials' => $testmonials,
        'pagination' => [
            'total' => $getData->total(),
            'per_page' => $getData->perPage(),
            'current_page' => $getData->currentPage(),
            'last_page' => $getData->lastPage(),
            'from' => $getData->firstItem(),
            'to' => $getData->lastItem(),
            'links' => [
                'first' => $getData->url(1),
                'last' => $getData->url($getData->lastPage()),
                'prev' => $getData->previousPageUrl(),
                'next' => $getData->nextPageUrl(),
            ],
        ],
    ];
    return $response
    ->setData($responseData)
    ->toApiResponse();
}





public function getCommunities(Request $request, BaseHttpResponse $response)
{

    $result_array = array();
    $communitiesArray = array();
    $slugDat = null;
    
    // $communities = DubaiLocations::whereNotNull('content')->whereNull('property')
    //     ->withCount([
    //             'projects',
    //             'developers'
    //         ])->orderBy('id','DESC')->paginate(12);
   

    // Manual pagination
    $page = request()->get('page', 1);
    $perPage = 12;

//   $LocationsRaw = DB::table('re_dubai_locations as dl')
//     ->select(
//         'dl.*',
//         DB::raw('(SELECT COUNT(DISTINCT p.id) FROM re_projects as p WHERE p.location LIKE CONCAT("%", dl.community, "%")) as projects_count'),
//         DB::raw('(SELECT COUNT(DISTINCT i.id) FROM re_investors as i JOIN re_projects as p ON i.id = p.investor_id WHERE p.location LIKE CONCAT("%", dl.community, "%")) as developers_count')
//     )
//     ->whereNotNull('dl.content')
//     ->whereNotNull('dl.banner_image')
//     ->orderBy('dl.id', 'desc')
//     ->skip(($page - 1) * $perPage)
//     ->take($perPage)
//     ->get();

// $subQuery = DB::table('re_dubai_locations as dl')
//     ->select(
//         'dl.*',
//         // Only count projects with status = 1
//         DB::raw('(
//             SELECT COUNT(DISTINCT p.id)
//             FROM re_projects as p
//             WHERE p.status = "selling"
//               AND p.location LIKE CONCAT("%", dl.community, "%")
//         ) as projects_count'),
//         // Count all distinct developers (no status filter)
//         DB::raw('(
//             SELECT COUNT(DISTINCT i.id)
//             FROM re_investors as i
//             JOIN re_projects as p ON i.id = p.investor_id
//             WHERE p.location LIKE CONCAT("%", dl.community, "%")
//         ) as developers_count')
//     )
//     ->whereNotNull('dl.content')
//     ->whereNotNull('dl.banner_image');


    $subQuery = DB::table('re_dubai_locations as dl')
    ->select(
        'dl.*',
        // Count projects with status = "selling" and matching dubai_location_id
        DB::raw('(
            SELECT COUNT(DISTINCT p.id)
            FROM re_projects as p
            WHERE p.status = "selling"
              AND p.dubai_location_id = dl.id
        ) as projects_count'),
        
        // Count all distinct developers (investors) for the location
        DB::raw('(
            SELECT COUNT(DISTINCT i.id)
            FROM re_investors as i
            JOIN re_projects as p ON i.id = p.investor_id
            WHERE p.dubai_location_id = dl.id
        ) as developers_count'),
        // DB::raw('(
        //     SELECT COUNT(DISTINCT p.investor_id)
        //     FROM re_projects as p
        //     WHERE p.dubai_location_id = dl.id
        //       AND p.investor_id IS NOT NULL
        // ) as developers_count')
    )
    ->whereNotNull('dl.content')
    ->whereNotNull('dl.banner_image')
    ->whereNull('dl.property')
    ->whereNull('dl.subcommunity');


    

$LocationsRaw = DB::table(DB::raw("({$subQuery->toSql()}) as sub"))
    ->mergeBindings($subQuery)
    ->orderBy('projects_count', 'desc')
    ->orderBy('id', 'desc')
    ->skip(($page - 1) * $perPage)
    ->take($perPage)
    ->get();

// Total count of filtered locations
$totalCount = DB::table('re_dubai_locations as dl')
    ->whereNotNull('dl.content')
    ->whereNotNull('dl.banner_image')
    ->count();

$communities = new LengthAwarePaginator(
    $LocationsRaw, 
    $totalCount, 
    $perPage, 
    $page, 
    ['path' => request()->url(), 'query' => request()->query()]
);

 
    if(!$communities->isEmpty()){
        foreach ($communities as $key => $comm) {
            if($comm->banner_image){
                 $CommImageNew = get_image_url($comm->banner_image_updated);
                    if($CommImageNew != null){
                        $CommImage = $CommImageNew;
                    }
                    else{
                         $CommImage = get_image_url($comm->banner_image);
                    }
            }
            else{
                $CommImage = get_image_url('community_image2.jpeg');  
            }
           
            $checkSlug = Slug::where('reference_id',$comm->id)->where('prefix','communities')->first();
            if($checkSlug){
                $slugDat= $checkSlug->key;
            }
            else{
                continue;
            }

         
            // $slugDat = optional($comm->slug)->key; // safe access to the key
            $communitiesArray[] = [
                'id' => $comm->id,
                'slug' => $slugDat,
                'image' => $CommImage,
                // 'image' => get_image_url($comm->banner_image),
                'community' => $comm->community,
                // 'sub_community' => $comm->sub_community,
                'lat' => $comm->lat,
                'long' => $comm->long,
                'location' => $comm->location,
                'projects' => $comm->projects_count,
                'developers' => $comm->developers_count,
            ];
        }
         $result_array = [
                'communities' => $communitiesArray,
                'pagination' => [
                    'total' => $communities->total(),
                    'per_page' => $communities->perPage(),
                    'current_page' => $communities->currentPage(),
                    'last_page' => $communities->lastPage(),
                    'from' => $communities->firstItem(),
                    'to' => $communities->lastItem(),
                    'links' => [
                        'first' => $communities->url(1),
                        'last' => $communities->url($communities->lastPage()),
                        'prev' => $communities->previousPageUrl(),
                        'next' => $communities->nextPageUrl(),
                    ],
                ],
            ];

    }


    return $response
    ->setData($result_array)
    // ->setError()
    // ->setMessage($ex->getMessage())
      // ->setMessage('Results Retrieved')
    ->toApiResponse();


}
































































public function getCommunitiesList(Request $request, BaseHttpResponse $response)
{

    $result_array = array();
    $communitiesArray = array();
    $slugDat = null;
 


    $subQuery = DB::table('re_dubai_locations as dl')
    ->select(
        'dl.*',
        // Count projects with status = "selling" and matching dubai_location_id
        DB::raw('(
            SELECT COUNT(DISTINCT p.id)
            FROM re_projects as p
            WHERE p.status = "selling"
              AND p.dubai_location_id = dl.id
        ) as projects_count'),
        
        // Count all distinct developers (investors) for the location
        DB::raw('(
            SELECT COUNT(DISTINCT i.id)
            FROM re_investors as i
            JOIN re_projects as p ON i.id = p.investor_id
            WHERE p.dubai_location_id = dl.id
        ) as developers_count'),
        // DB::raw('(
        //     SELECT COUNT(DISTINCT p.investor_id)
        //     FROM re_projects as p
        //     WHERE p.dubai_location_id = dl.id
        //       AND p.investor_id IS NOT NULL
        // ) as developers_count')
    )
    ->whereNotNull('dl.content')
    ->whereNotNull('dl.banner_image');


$communities = DB::table(DB::raw("({$subQuery->toSql()}) as sub"))
    ->mergeBindings($subQuery)
    ->orderBy('projects_count', 'desc')
    ->orderBy('id', 'desc')
    ->get();


  

 
    if(!$communities->isEmpty()){
        foreach ($communities as $key => $comm) {
            if($comm->banner_image){
                 $CommImageNew = get_image_url($comm->banner_image_updated);
                    if($CommImageNew != null){
                        $CommImage = $CommImageNew;
                    }
                    else{
                         $CommImage = get_image_url($comm->banner_image);
                    }
            }
            else{
                $CommImage = get_image_url('community_image2.jpeg');  
            }
           
            $checkSlug = Slug::where('reference_id',$comm->id)->where('prefix','communities')->first();
            if($checkSlug){
                $slugDat= $checkSlug->key;
            }
            else{
                continue;
            }

         
            // $slugDat = optional($comm->slug)->key; // safe access to the key
            $communitiesArray[] = [
                'id' => $comm->id,
                'community' => $comm->community,
            ];
        }
    

    }


    return $response
    ->setData($communitiesArray)
    // ->setError()
    // ->setMessage($ex->getMessage())
      // ->setMessage('Results Retrieved')
    ->toApiResponse();


}


public function getCommunityDetail(BaseHttpResponse $response , $community_slug)
{

    // Get pagination parameters
    $perPage = request()->get('per_page', 12);
    $page = request()->get('page', 1);
    $result_array = array();
 
    // $property = $propertyRepository->getProperty($property_id);
    $slugRepository = app(SlugInterface::class);
    $slug = $slugRepository->getFirstBy(['slugs.key' => $community_slug, 'prefix' => 'communities']);
    if (!$slug) {
        abort(404);
    }
    $community =  DubaiLocations::where('id',$slug->reference_id)->first();
    if (!$community) {
        abort(404);
    }
    if($community->content == null){
        return $response
        ->setData($result_array)
        ->setMessage('Given Community Has Its Content Null!!!')
        ->toApiResponse();
    }
    else if($community->property != null){
        return $response
        ->setData($result_array)
        ->setMessage('Given Community Has Its Property Not Null!!!')
        ->toApiResponse();
    }
  

    if($community){
         if($community->banner_image){
                $CommunityImage = get_image_url($community->banner_image);
            }
            else{
                $CommunityImage = get_image_url('community_image2.jpeg');  
            }

            // Paginate developers
            $paginator = $community->developers()
            ->select('re_investors.id', 're_investors.name', 're_investors.developer_logo', 're_investors.banner_image', 're_investors.banner_image_updated')
            ->whereNotNull('re_investors.banner_image')->whereNotNull('re_investors.description')
            ->whereHas('slug', function ($query) {
                $query->where('reference_type', 'Botble\RealEstate\Models\Investor')
                      ->where('prefix', 'investors');
            })
            ->with(['slug' => function ($query) {
                $query->where('reference_type', 'Botble\RealEstate\Models\Investor')
                      ->where('prefix', 'investors');
            }])
               ->withCount([
                'projects as projects_count' => function ($query) {
                    $query->where('status', 'selling'); // Only count projects with status = 1
                }])
            ->distinct()
            ->paginate($perPage, ['*'], 'page', $page);

             // Get list of developers for this community using relationship
            // Map developers
            $developers = $paginator->getCollection()->map(function ($dev) {
                if ($dev->banner_image) {
                    $defaultBannerImageNew = get_image_url($dev->banner_image_updated);
                    $defaultBannerImage = $defaultBannerImageNew ?: get_image_url($dev->banner_image);
                } else {
                    $defaultBannerImage = get_image_url('developer-banners/placeholder.png');
                }
                $devSlug = $dev->slug;
                if($devSlug){
                    $Slug = $devSlug->key;
                }
                else{
                    $Slug = null;
                }


                if($dev->description){
                    // $shortDescription = $this->limitWordsWithTags($forDev->description, 50);
                    $descriptionWords = str_word_count(strip_tags($dev->description), 1);
                    $shortDescription = implode(' ', array_slice($descriptionWords, 0, 500));
                    if (count($descriptionWords) > 500) {
                        $shortDescription .= '...';
                    }
                }
                else{
                    $shortDescription = null;
                }
              

                return [
                    'id' => $dev->id,
                    'name' => $dev->name,
                    'slug' => $Slug,
                    'logo' => $dev->developer_logo ? get_image_url($dev->developer_logo) : null,
                    'banner_image' => $defaultBannerImage,
                    'projects' => $dev->projects_count,
                    'description' => $shortDescription
                ];
            });

            $paginator->setCollection($developers);
            $pagination = [
                'total' => $paginator->total(),
                'per_page' => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
                'links' => [
                    'first' => $paginator->url(1),
                    'last' => $paginator->url($paginator->lastPage()),
                    'prev' => $paginator->previousPageUrl(),
                    'next' => $paginator->nextPageUrl(),
                ],
            ];


            $siteTitle =setting('theme-flex-home-site_title');
            $seoMeta = MetaBox::where('reference_id', $community->id)->where('reference_type','Botble\RealEstate\Models\DubaiLocations')->first();
            if($seoMeta){
                $seoMetaDec = $seoMeta->meta_value;
                $metaTitle =  $seoMetaDec[0]['seo_title'];
                $metaDesc =  $seoMetaDec[0]['seo_description'];
            }
            else{
                $metaTitle =  null;
                $metaDesc =  null;
            }

            if($metaTitle == null){
                if($community->city){
                    $metaTitle = $community->community.' in '.$community->city.' : Area Guide | '.$siteTitle;
                }
                else{
                    $metaTitle = $community->community.' : Area Guide | '.$siteTitle;
                }
               
            }
    
            if($community->city){
                $pageTitle = $community->community.', '.$community->city;
            }
            else{
                $pageTitle = $community->community;
            }
          


            if($metaDesc == null){
                if($community->city){
                    $metaDesc = 'Explore '.$community->community.' community in '.$community->city.' with '.$siteTitle.', Providing properties for sale / rent, off plan projects, apartments, villa, townhouses, market overview, area & school guide';
                }
                else{
                    $metaDesc = 'Explore '.$community->community.' community with '.$siteTitle.', Providing properties for sale / rent, off plan projects, apartments, villa, townhouses, market overview, area & school guide';
                }
               
             
            }
         



        $result_array = [
            'meta_title' => $metaTitle,
            'meta_description' => $metaDesc,
            'id' => $community->id,
            'slug' => $community_slug,
            // 'image' => asset('storage/community_image.png'),
            'image' => $CommunityImage,
            // 'community' => $community->community,
            'community' => $pageTitle,
            'lat' => $community->lat,
            'long' => $community->long,
            'location' => $community->location,
            'content' => $community->content,
            'developers' => $developers,
            'developers_pagination' => $pagination,
        ];
       
        return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          ->setMessage('Results Retrieved')
        ->toApiResponse();
    }
    else{
        return $response
        // ->setData($result_array)
        ->setError()
        // ->setMessage($ex->getMessage())
        ->setMessage('Invalid Community Slug. Does not exist')
        ->toApiResponse();
    }

}







public function getBlogDetail(BaseHttpResponse $response , $blog_id)
{

    $result_array = array();
 
    $blog =  Post::where('id',$blog_id)
      ->with(['slugable'])
      ->first();
    if (!$blog) {
         return $response
        ->setError()
        ->setMessage('Given Blog ID Does Not Exists In Records!!!')
        ->toApiResponse();
    }
  
    if($blog){
        $blogTags = array();
        $blogCategories = array();
         if($blog->image){
                $BlogImage = RvMedia::url($blog->image);
            }
            else{
                $BlogImage = null;  
            }

            if(!$blog->tags->isEmpty()){
                foreach ($blog->tags as $key => $tag) {
                   $blogTags[] = $tag->name;
                }
            }
            if(!$blog->categories->isEmpty()){
                foreach ($blog->categories as $key => $category) {
                   $blogCategories[] = $category->name;
                }
            }
        $result_array = [
            'id' => $blog->id,
            'slug' => $blog->slug,
            // 'image' => asset('storage/community_image.png'),
            'image' => $BlogImage,
            'name' => $blog->name,
            'description' => $blog->description,
            'content' => $blog->content,
            'tags' => $blogTags,
            'categories' => $blogCategories,
            'total_views' => $blog->views,
            'format_type' => $blog->format_type,
            'created_at' => $blog->created_at,
        ];
       
        return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          ->setMessage('Results Retrieved')
        ->toApiResponse();
    }
    else{
        return $response
        // ->setData($result_array)
        ->setError()
        // ->setMessage($ex->getMessage())
        ->setMessage('Invalid Blog ID. Does not exist')
        ->toApiResponse();
    }

}







public function updateCommunitiesContent(Request $request, BaseHttpResponse $response)
{

    $communitiesArray = array();
    $slugDat = null;
    
    // $communities = DubaiLocations::whereNotNull('content')->whereNotNull('location')->whereNull('property')->get();
    // $communities = DubaiLocations::orderBy('id','DESC')->get();
    $communities = DubaiLocations::whereNull('subcommunity')->whereNull('property')->orderBy('id','DESC')->get();
    // $communities = DubaiLocations::whereNotNull('subcommunity')->whereNull('property')->orderBy('id','DESC')->get();
    // $communities = DubaiLocations::whereNotNull('subcommunity')->whereNotNull('property')->orderBy('id','DESC')->get();
 
    if(!$communities->isEmpty()){
        foreach ($communities as $key => $comm) {
                $checkSlug = Slug::where('reference_id',$comm->id)->where('reference_type','Botble\RealEstate\Models\DubaiLocations')->first();
                if($checkSlug){
                    continue;
                }
                else
                {
                    $newSlug = new Slug;
                    // $newSlug->key = Str::slug($comm->community);
                    // $newSlug->key = Str::slug($comm->subcommunity);

                    if($comm->property == "" || $comm->property == " "){
                        $newSlug->key = Str::slug($comm->community);
                    }
                    else{
                        $newSlug->key = Str::slug($comm->community);
                    }
                   
                    $newSlug->reference_id = $comm->id;
                    $newSlug->reference_type = 'Botble\RealEstate\Models\DubaiLocations';
                    $newSlug->prefix = 'communities';
                    $newSlug->created_at = Carbon::now();
                    $newSlug->save();
                }
        }
    }


    return $response
    // ->setData($communitiesArray)
    // ->setError()
    // ->setMessage($ex->getMessage())
      ->setMessage('Done')
    ->toApiResponse();


}




public function updateCommunityContent(Request $request, BaseHttpResponse $response)
{

    $communitiesArray = array();
    $slugDat = null;
    
    // $communities = DubaiLocations::whereNotNull('content')->whereNotNull('location')->whereNull('property')->get();
    $community = DubaiLocations::orderBy('id','DESC')->first();
    if($community){
        $community->content = 'Mina Rashid is a vibrant waterfront community in Dubai that blends maritime heritage with modern luxury living. Located along the Arabian Gulf, it offers residents stunning sea views, a world-class marina, and easy access to cultural and leisure attractions. Designed with elegant residences, promenade cafes, and lush parks, Mina Rashid also features the historic QE2 cruise ship and a yacht club, reflecting its rich nautical history. This upscale neighborhood provides a unique coastal lifestyle while being conveniently close to the heart of Dubai.';
        $community->location = $community->community;
        $community->update();
    }


    return $response
    // ->setData($communitiesArray)
    // ->setError()
    // ->setMessage($ex->getMessage())
      ->setMessage('Done')
    ->toApiResponse();


}



public function deleteCommunitiesSlug(Request $request, BaseHttpResponse $response)
{

    $communitiesArray = array();
    $slugDat = null;
    
    // $communities = DubaiLocations::whereNotNull('content')->whereNotNull('location')->whereNull('property')->get();
    $communities = DubaiLocations::orderBy('id','DESC')->get();
    // $communities = DubaiLocations::whereNotNull('content')->whereNull('subcommunity')->whereNull('property')->orderBy('id','DESC')->get();
    if(!$communities->isEmpty()){
        foreach ($communities as $key => $comm) {
                $checkSlug = Slug::where('reference_id',$comm->id)->where('reference_type','Botble\RealEstate\Models\DubaiLocations')->first();
                if($checkSlug){
                    $checkSlug->delete();  
                }
                else
                {
                    continue;
                }
        }
    }


    return $response
    // ->setData($communitiesArray)
    // ->setError()
    // ->setMessage($ex->getMessage())
      ->setMessage('Done')
    ->toApiResponse();


}



public function handleTest(){
        // Projects
        $projects = Project::whereNull('banner_image_updated')->orderBy('id','DESC')->get();
        if(!$projects->isEmpty()){
            foreach ($projects as $key => $project) {
                if($project->images){
                    $originalPath = public_path('storage/' . $project->image);
                    // $originalPath = get_image_url($project->image);
                      if (File::exists($originalPath)) {
                        $updatedPath =  DashboardController::generate_banner_image($project->image);
                        // Save the new path to DB
                        if ($updatedPath) {
                            $project->banner_image_updated = $updatedPath;
                            $project->save();
                        }
                    }
                }  
            }
        }
}




  public function getBlogs(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
        $postRepository = app(PostInterface::class);
        $data = $postRepository
            ->getModel()
            ->where(['status' => BaseStatusEnum::PUBLISHED])
            ->with(['tags', 'categories', 'author', 'slugable'])
            ->select([
                'posts.id',
                'posts.name',
                'posts.description',
                'posts.content',
                'posts.image',
                'posts.created_at',
                'posts.status',
                'posts.updated_at',
                'posts.author_id',
                'posts.author_type',
            ])
            ->paginate($request->input('page', 12));

            $getAllPosts = Post::where('status',BaseStatusEnum::PUBLISHED)
             ->with(['slugable'])
             ->paginate(12);
            if(!$getAllPosts->isEmpty()){
                $post_array = array();
                foreach ($getAllPosts as $key => $post) {
                   $post_array[] = [
                        'id' => $post->id,
                        'slug' => $post->slug,
                        'name' => $post->name,
                        'image' => RvMedia::url($post->image) ?? null,
                   ];
                }
                $result_array = [
                'posts' => $post_array,
                'pagination' => [
                    'total' => $getAllPosts->total(),
                    'per_page' => $getAllPosts->perPage(),
                    'current_page' => $getAllPosts->currentPage(),
                    'last_page' => $getAllPosts->lastPage(),
                    'from' => $getAllPosts->firstItem(),
                    'to' => $getAllPosts->lastItem(),
                    'links' => [
                        'first' => $getAllPosts->url(1),
                        'last' => $getAllPosts->url($getAllPosts->lastPage()),
                        'prev' => $getAllPosts->previousPageUrl(),
                        'next' => $getAllPosts->nextPageUrl(),
                    ],
                ],
            ];
            }
        return $response
            ->setData($result_array)
            ->toApiResponse();
    }





    public function receiveBayutLeads (Request $request){
         // 1. Get raw body content
     
        $body = $request->getContent();
           
        // 2. Get the Bayut signature from header
        $signature = $request->header('X-Bayut-Signature');
      
         // 3. Retrieve secret key
        $secret_key = env('BAYUT_API_SECRET_KEY');
        
        // 4. Compute expected signature
        $expectedSignature = md5($secret_key . $body,false);
    
        $pushInfo = new PushLead;
        $pushInfo->portal = 'bayut';
        $pushInfo->header_signature = $signature;
        $pushInfo->expected_signature = $expectedSignature;
        $pushInfo->payload = $body;
        $pushInfo->created_at = Carbon::now();
        $pushInfo->save();
    
         // 5. Validate signature
        if (!$signature || $signature !== $expectedSignature) {
            Log::error('Bayut webhook signature validation failed.');
            return response('Invalid signature', 403);
        }
        // 6. Decode JSON payload
        $payload = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('Invalid JSON payload: ' . json_last_error_msg());
            return response('Invalid Payload JSON', 400);
        }
        $service = new LeadPushService();
          $service->PushFromPortal($payload);
        return response('Webhook received and processed successfully', 200);
         
    
    }




     public function receivePropertyFinderLeads (Request $request){
        // 1. Get raw body first
        $body = $request->getContent();

        // 2. Get signature from header
        $signature = $request->header('X-Propertyfinder-Signature');

        // 3. Retrieve API key
        $apiKey = env('PROPERTYFINDER_API_KEY');
     

        $expectedSignature = md5($apiKey . $body);


        $pushInfo = new PushLead;
        $pushInfo->portal = 'property_finder';
        $pushInfo->header_signature = $signature;
        $pushInfo->expected_signature = $expectedSignature;
        $pushInfo->payload = $body;
        $pushInfo->created_at = Carbon::now();
        $pushInfo->save();


       

         // 4. Validate signature
        if (!$signature || empty($body)) {
            Log::error('Missing signature or body');
            return response('Invalid request', 400);
        }

       
        
        if ($signature !== $expectedSignature) {
            Log::error('Signature mismatch');
            return response('Invalid signature', 403);
        }
      
         // 5. Decode JSON payload
        $payload = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('Invalid JSON payload: ' . json_last_error_msg());
            return response('Invalid JSON', 400);
        }

      
        $lead = $payload['data'];
   

  
        if(isset($payload['data']['relationships']['agents']['data'][0]['attributes']['full_name'])){
            $name = $payload['data']['relationships']['agents']['data'][0]['attributes']['full_name'];
        }
        else{
            $name = null;
        }
        if(isset($payload['data']['relationships']['agents']['data'][0]['attributes']['email'])){
            $email = $payload['data']['relationships']['agents']['data'][0]['attributes']['email'];
        }
        else{
            $email = null;
        }
        if(isset($payload['data']['relationships']['agents']['data'][0]['attributes']['whatsapp_phone_number'])){
            $phone = $payload['data']['relationships']['agents']['data'][0]['attributes']['whatsapp_phone_number'];
        }
        else{
            $phone = null;
        }

          if(isset($payload['data']['relationships']['properties'][0]['data']['attributes']['type'])){
                $propertyType = $payload['data']['relationships']['properties'][0]['data']['attributes']['type'];
          }
          else{
            $propertyType = null;
          }


        if(isset($payload['data']['relationships']['properties'][0]['data']['attributes']['reference'])){
                $propertyRef = $payload['data']['relationships']['properties'][0]['data']['attributes']['reference'];
          }
          else{
            $propertyRef = null;
          }


        if(isset($payload['data']['relationships']['properties'][0]['data']['id'])){
                $propertyID = $payload['data']['relationships']['properties'][0]['data']['id'];
          }
          else{
            $propertyID = null;
          }


    $carbonDate = Carbon::createFromFormat('Y-m-d\TH:i:s\Z', $payload['data']['attributes']['received_at'], 'UTC');
    $mysqlTimestamp = $carbonDate->format('Y-m-d H:i:s');

          $result = [
            'id' => $payload['data']['id'],
            'portal' => $payload['data']['type'],
            'agent' => [
                'name' => $name,
                'email'       => $email,
                'phone'       => $phone,
            ],
          'current_type' => $propertyType,
             'property_reference' => $propertyRef,
             'message' => $payload['data']['attributes']['message'],
            'date_time' => $mysqlTimestamp,
            'created_at'      => Carbon::now(),
              'property_id' => $propertyID,
                'project_id'  => null,
            
        ];

       
        $service = new LeadPushService();
          $service->PushFromPortal($result);
        return response('Webhook processed', 200);
         
    
    }

    public function fetchProjectData($id){
         $project = Project::find($id);
     
        if (!$project) {
            return response()->json([], 404);
        }
       

        if($project->agent){
            $projectAgent = $project->agent;
            $whatsApp = $projectAgent->phone;
            $phone = $projectAgent->phone;
            $email = $projectAgent->email;
            $facebook = $projectAgent->facebook;
            $instagram = $projectAgent->instagram;
            $twitter = $projectAgent->twitter;
            $linkedIn = $projectAgent->linkedin;
        }
        else{

        $phone =setting('theme-flex-home-hotline');
        $whatsApp =setting('theme-flex-home-hotline');
        $email =setting('theme-flex-home-email');

            $facebook = null;
            $instagram = null;
            $twitter =null;
            $linkedIn = null;
        }
     
          $address =setting('theme-flex-home-address');
      

        $logo = setting('admin_logo');
        $sliderImages = [];
        foreach ($project->images as $key => $image) {
            // $updatedImage =get_image_url($image, 'thumb', false, config('media.default-img'));
              $updatedImage =get_image_url($image);
           $sliderImages[] = $updatedImage;
           
        }
        $faqs = null;
        $faqs = $project->faqs;



        $propertyFeatureIds =  array();
        $propertyAmenties =  array();
    
         $propertyFeatures = DB::table('re_project_features')
        ->where('project_id', $project->id)
        ->get();
        if(!$propertyFeatures->isEmpty()){
            foreach ($propertyFeatures as $key => $propFeature) {
                $propertyFeatureIds[] = $propFeature->feature_id;
            }
        }
        $getPropFeatures = Feature::whereIn('id',$propertyFeatureIds)->where('status','published')->get();
        if(!$getPropFeatures->isEmpty()){
            foreach ($getPropFeatures as $key => $valueProp) {
                $propertyAmenties[] = [
                    'icon' => get_object_image(json_decode($valueProp->icon)),
                    'title' => $valueProp->name,
                    'sub_title' => $valueProp->name,
                ];
            }
        }



        return response()->json([
            'name' => $project->name,
            'id'   => $project->id,
            'video' => $project->video,
            'main_image' => $project->banner, // Path like "projects/25H_Heimat/images/image.jpg"
            'whatsapp'   => $whatsApp,
             'email'   => $email,
              'phone'   => $phone,
               'facebook'   => $facebook,
             'instagram'   => $instagram,
              'twitter'   => $twitter,
               'linkedIn'   => $linkedIn,
               'address'   => $address,
             
                'logo_image' => $logo,
                'slider_images' => $sliderImages,
                'faqs' => $faqs,
                'amenities' => $propertyAmenties,
        ]);

    }



     public function fetchTemplateData($template_id){
        $template = Template::find($template_id);
        if (!$template) {
            return response()->json([], 404);
        }


        $footer_line =  null;
        $footer_line = $template->name.' . All Rights Reserved';

        $logo_text = $template->name;
    


    

        return response()->json([
               'footer_line' => $footer_line,
                'logo_text' => $logo_text,
              
        ]);

    }


}
