<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Offer;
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
use Theme;
use Botble\RealEstate\Repositories\Interfaces\CategoryInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Illuminate\Contracts\Auth\Guard;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Botble\RealEstate\Imports\PropertiesImport;
use Maatwebsite\Excel\Facades\Excel;


class HomeController extends Controller
{
    public function search(Request $request, BaseHttpResponse $response)
    {
        $result_array = array();
        $purpose = null;
        $sort = 'price-lh';
        $sortOrder = 'ASC';
        $completion_status = null;
        $propertyRepository = app(PropertyInterface::class);
        $category_id = $request->category_id;
        $bedrooms = $request->bedrooms;
        $bathrooms = $request->bathrooms;
        $area = $request->area;
        $price = $request->price;
        $sort_by_price = $request->sort_by_price;
        $for_type = $request->for_type;
   
        if($for_type == 'Sale' || $for_type == 'sale'){
            $purpose = 'Sale';
        }
        else if($for_type == 'Rent' || $for_type == 'rent'){
            $purpose = 'Rent';
        }
        else if($for_type == 'off_plan' || $for_type == 'Off_plan' || $for_type == 'OffPlan'){
            $completion_status = 'off_plan';
        }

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
            $sort = 'price-lh';
            $sortOrder = 'ASC';
        }
        
        $filters = [
            'completion_status' => $completion_status,
            'purpose' => $purpose,
            'category_id' => $category_id,
            'bedroom' => $bedrooms,
            'bathroom' => $bathrooms,
            'max_area' => $area,
            'max_price' => $price,
            'sort' => $sort,
        ];
        $params = [
            'paginate' => [
                'per_page'      => 8,
                'current_paged' => 1,
            ],
            'order_by' => ['re_properties.price' => $sortOrder],
        ];
        $properties = $propertyRepository->getProperties($filters, $params);
        $resultProperties=$properties['props'];
        if(!$resultProperties->isEmpty()){
            foreach ( $resultProperties as $key => $value) {
                $result_array[] = [
                    'id' => $value->id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'image' => Theme::asset()->url($value->default_image),
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $value->location,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                ];   
            }
            $result_array[] = [
                'pagination' => [
                    'total' => $resultProperties->total(),           // Total number of items
                    'per_page' => $resultProperties->perPage(),      // Items per page
                    'current_page' => $resultProperties->currentPage(), // Current page number
                    'last_page' => $resultProperties->lastPage(),    // Last page number
                    'from' => $resultProperties->firstItem(),        // Index of the first item on this page
                    'to' => $resultProperties->lastItem(),           // Index of the last item on this page
                    'links' => [
                        'first' => $resultProperties->url(1),         // URL for the first page
                        'last' => $resultProperties->url($resultProperties->lastPage()), // URL for the last page
                        'prev' => $resultProperties->previousPageUrl(), // URL for the previous page (null if none)
                        'next' => $resultProperties->nextPageUrl(),     // URL for the next page (null if none)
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
        
        dd($properties);
       
    }
    public function home(Request $request, BaseHttpResponse $response)
    {
      
        $sale_properties = array();
        $saleProperties = array();
        $rentProperties = array();
        $offPlanProperties = array();
        $propertyRepository = app(PropertyInterface::class);
        $filters = [
            /*'purpose' => 'sale',*/
            'purpose' => 'Sale',
        ];

        $params = [
            'paginate' => [
                'per_page'      => 8,
                'current_paged' => 1,
            ],
            'order_by' => ['re_properties.created_at' => 'DESC'],
        ];

        $forSaleProperties = $propertyRepository->getProperties($filters, $params);
     
        $forSaleProperties=$forSaleProperties['props'];
        if(!$forSaleProperties->isEmpty()){
            foreach ( $forSaleProperties as $key => $value) {
                $saleProperties[] = [
                    'id' => $value->id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'image' => Theme::asset()->url($value->default_image),
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $value->location,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                ];   
            }
            $saleProperties[] = [
                'pagination' => [
                    'total' => $forSaleProperties->total(),           // Total number of items
                    'per_page' => $forSaleProperties->perPage(),      // Items per page
                    'current_page' => $forSaleProperties->currentPage(), // Current page number
                    'last_page' => $forSaleProperties->lastPage(),    // Last page number
                    'from' => $forSaleProperties->firstItem(),        // Index of the first item on this page
                    'to' => $forSaleProperties->lastItem(),           // Index of the last item on this page
                    'links' => [
                        'first' => $forSaleProperties->url(1),         // URL for the first page
                        'last' => $forSaleProperties->url($forSaleProperties->lastPage()), // URL for the last page
                        'prev' => $forSaleProperties->previousPageUrl(), // URL for the previous page (null if none)
                        'next' => $forSaleProperties->nextPageUrl(),     // URL for the next page (null if none)
                    ],
                ],
            ];
        }
    
        $filters['purpose'] = 'Rent';
        $forRentProperties = $propertyRepository->getProperties($filters, $params);
        $forRentProperties=$forRentProperties['props'];
        if(!$forRentProperties->isEmpty()){
            foreach ( $forRentProperties as $key => $value) {
                $rentProperties[] = [
                    'id' => $value->id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'image' => Theme::asset()->url($value->default_image),
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $value->location,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                ];  
            }
            $rentProperties[] = [
                'pagination' => [
                    'total' => $forRentProperties->total(),           // Total number of items
                    'per_page' => $forRentProperties->perPage(),      // Items per page
                    'current_page' => $forRentProperties->currentPage(), // Current page number
                    'last_page' => $forRentProperties->lastPage(),    // Last page number
                    'from' => $forRentProperties->firstItem(),        // Index of the first item on this page
                    'to' => $forRentProperties->lastItem(),           // Index of the last item on this page
                    'links' => [
                        'first' => $forRentProperties->url(1),         // URL for the first page
                        'last' => $forRentProperties->url($forRentProperties->lastPage()), // URL for the last page
                        'prev' => $forRentProperties->previousPageUrl(), // URL for the previous page (null if none)
                        'next' => $forRentProperties->nextPageUrl(),     // URL for the next page (null if none)
                    ],
                ],
            ];
        }



        $filters = [
            'completion_status' => 'off_plan',
        ];
        $forOffPlanProperties = $propertyRepository->getProperties($filters, $params);
        $forOffPlanProperties=$forOffPlanProperties['props'];
        if(!$forOffPlanProperties->isEmpty()){
            foreach ( $forOffPlanProperties as $key => $value) {
                $offPlanProperties[] = [
                    'id' => $value->id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'image' => Theme::asset()->url($value->default_image),
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $value->location,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                ];   
            }
            $offPlanProperties[] = [
                'pagination' => [
                    'total' => $forOffPlanProperties->total(),           // Total number of items
                    'per_page' => $forOffPlanProperties->perPage(),      // Items per page
                    'current_page' => $forOffPlanProperties->currentPage(), // Current page number
                    'last_page' => $forOffPlanProperties->lastPage(),    // Last page number
                    'from' => $forOffPlanProperties->firstItem(),        // Index of the first item on this page
                    'to' => $forOffPlanProperties->lastItem(),           // Index of the last item on this page
                    'links' => [
                        'first' => $forOffPlanProperties->url(1),         // URL for the first page
                        'last' => $forOffPlanProperties->url($forOffPlanProperties->lastPage()), // URL for the last page
                        'prev' => $forOffPlanProperties->previousPageUrl(), // URL for the previous page (null if none)
                        'next' => $forOffPlanProperties->nextPageUrl(),     // URL for the next page (null if none)
                    ],
                ],
            ];
        }


        $result_array = array();
        $sale_properties = [
            'forSale' => $saleProperties,
            'forRent' => $rentProperties,
            'forOffPlan' => $offPlanProperties,
        ];
        
        $logo =get_image_url(setting('admin_logo'));
        $banner = get_image_url(setting('theme-flex-home-vi-home_banner'));
  
      
        $result_array = [
            // 'logo_image' => Theme::asset()->url('images/logo.png'),
            // 'banner_image' => Theme::asset()->url('images/banner.jpg'),
            'logo_image' => $logo,
            'banner_image' => $banner,
            'sale_properties' => $sale_properties,
        ];
   

        return $response
        ->setData($result_array)
        // ->setError()
        // ->setMessage($ex->getMessage())
          // ->setMessage('Results Retrieved')
        ->toApiResponse();
   

    }



    public function getProperties(Request $request, BaseHttpResponse $response)
    {

        $sale_properties = array();
        $saleProperties = array();
        $rentProperties = array();
        $offPlanProperties = array();
        $propertyRepository = app(PropertyInterface::class);
        $filters = [
            /*'purpose' => 'sale',*/
            'purpose' => 'Sale',
        ];

        $params = [
            'paginate' => [
                'per_page'      => 8,
                'current_paged' => 1,
            ],
            'order_by' => ['re_properties.created_at' => 'DESC'],
        ];

        $forSaleProperties = $propertyRepository->getProperties($filters, $params);
     
        $forSaleProperties=$forSaleProperties['props'];
        if(!$forSaleProperties->isEmpty()){
            foreach ( $forSaleProperties as $key => $value) {
                $saleProperties[] = [
                    'id' => $value->id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'image' => Theme::asset()->url($value->default_image),
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $value->location,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                ];   
            }
            $saleProperties[] = [
                'pagination' => [
                    'total' => $forSaleProperties->total(),           // Total number of items
                    'per_page' => $forSaleProperties->perPage(),      // Items per page
                    'current_page' => $forSaleProperties->currentPage(), // Current page number
                    'last_page' => $forSaleProperties->lastPage(),    // Last page number
                    'from' => $forSaleProperties->firstItem(),        // Index of the first item on this page
                    'to' => $forSaleProperties->lastItem(),           // Index of the last item on this page
                    'links' => [
                        'first' => $forSaleProperties->url(1),         // URL for the first page
                        'last' => $forSaleProperties->url($forSaleProperties->lastPage()), // URL for the last page
                        'prev' => $forSaleProperties->previousPageUrl(), // URL for the previous page (null if none)
                        'next' => $forSaleProperties->nextPageUrl(),     // URL for the next page (null if none)
                    ],
                ],
            ];
        }
    
        $filters['purpose'] = 'Rent';
        $forRentProperties = $propertyRepository->getProperties($filters, $params);
        $forRentProperties=$forRentProperties['props'];
        if(!$forRentProperties->isEmpty()){
            foreach ( $forRentProperties as $key => $value) {
                $rentProperties[] = [
                    'id' => $value->id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'image' => Theme::asset()->url($value->default_image),
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $value->location,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                ];  
            }
            $rentProperties[] = [
                'pagination' => [
                    'total' => $forRentProperties->total(),           // Total number of items
                    'per_page' => $forRentProperties->perPage(),      // Items per page
                    'current_page' => $forRentProperties->currentPage(), // Current page number
                    'last_page' => $forRentProperties->lastPage(),    // Last page number
                    'from' => $forRentProperties->firstItem(),        // Index of the first item on this page
                    'to' => $forRentProperties->lastItem(),           // Index of the last item on this page
                    'links' => [
                        'first' => $forRentProperties->url(1),         // URL for the first page
                        'last' => $forRentProperties->url($forRentProperties->lastPage()), // URL for the last page
                        'prev' => $forRentProperties->previousPageUrl(), // URL for the previous page (null if none)
                        'next' => $forRentProperties->nextPageUrl(),     // URL for the next page (null if none)
                    ],
                ],
            ];
        }



        $filters = [
            'completion_status' => 'off_plan',
        ];
        $forOffPlanProperties = $propertyRepository->getProperties($filters, $params);
        $forOffPlanProperties=$forOffPlanProperties['props'];
        if(!$forOffPlanProperties->isEmpty()){
            foreach ( $forOffPlanProperties as $key => $value) {
                $offPlanProperties[] = [
                    'id' => $value->id,
                    'purpose' => $value->purpose,
                    'completion_status' => $value->completion_status,
                    'name' => $value->name,
                    'image' => Theme::asset()->url($value->default_image),
                    'price_unit' => $value->price_unit ? $value->price_unit : 'AED',
                    'price' => $value->price ? $value->price : 0,
                    'type' => $value->category ? $value->category->name : '',
                    'location' => $value->location,
                    'number_bedroom' => $value->number_bedroom,
                    'number_bathroom' => $value->number_bathroom,
                    'square' => $value->square ? $value->square .' sq.ft' : 0  .' sq.ft',
                ];   
            }
            $offPlanProperties[] = [
                'pagination' => [
                    'total' => $forOffPlanProperties->total(),           // Total number of items
                    'per_page' => $forOffPlanProperties->perPage(),      // Items per page
                    'current_page' => $forOffPlanProperties->currentPage(), // Current page number
                    'last_page' => $forOffPlanProperties->lastPage(),    // Last page number
                    'from' => $forOffPlanProperties->firstItem(),        // Index of the first item on this page
                    'to' => $forOffPlanProperties->lastItem(),           // Index of the last item on this page
                    'links' => [
                        'first' => $forOffPlanProperties->url(1),         // URL for the first page
                        'last' => $forOffPlanProperties->url($forOffPlanProperties->lastPage()), // URL for the last page
                        'prev' => $forOffPlanProperties->previousPageUrl(), // URL for the previous page (null if none)
                        'next' => $forOffPlanProperties->nextPageUrl(),     // URL for the next page (null if none)
                    ],
                ],
            ];
        }


        $result_array = array();
        $sale_properties = [
            'forSale' => $saleProperties,
            'forRent' => $rentProperties,
            'forOffPlan' => $offPlanProperties,
        ];
        $result_array = [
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



  
}
