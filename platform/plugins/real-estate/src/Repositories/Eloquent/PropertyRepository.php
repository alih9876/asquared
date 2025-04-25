<?php

namespace Botble\RealEstate\Repositories\Eloquent;

use Botble\RealEstate\Enums\ModerationStatusEnum;
use Botble\RealEstate\Enums\PropertyStatusEnum;
use Botble\RealEstate\Enums\PropertyTypeEnum;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Botble\RealEstate\Models\FavouriteProperty;
use Botble\RealEstate\Repositories\Interfaces\CategoryInterface;
use Botble\Support\Repositories\Eloquent\RepositoriesAbstract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Botble\RealEstate\Models\Category;
use DB;
class PropertyRepository extends RepositoriesAbstract implements PropertyInterface
{
    /**
     * {@inheritdoc}
     */
    public function getRelatedProperties(int $propertyId, $limit = 4)
    {
        $this->model = $this->originalModel;
        $this->model = $this->model->where('id', '<>', $propertyId)
        ->notExpired();

        $params = [
            'condition' => [
                ['re_properties.status', 'NOT_IN', [PropertyStatusEnum::NOT_AVAILABLE]],
                're_properties.moderation_status' => ModerationStatusEnum::APPROVED,
            ],
            'order_by'  => [
                're_properties.is_featured' => 'DESC',
                're_properties.created_at' => 'DESC',

            ],
            'take'      => $limit,
            'paginate'  => [
                'per_page'      => 12,
                'current_paged' => 1,
            ],
            'select'    => [
                're_properties.*',
            ],
            'with'      => [],
        ];

        return $this->advancedGet($params);
    }

    /**
     * {@inheritdoc}
     */
    public function getProperties($filters = [], $params = [], $paginate = true)
    {
        $filters = array_merge([
            'keyword'     => null,
            'is_featured'     => 0,
            'show_home'     => null,
            'Exclusive'     => null,
            'type'        => null,
            'bedroom'     => null,
            'bathroom'    => null,
            'city' => null,
            'agent_id' => null,
            'floor'       => null,
            'location'       => null,
            'min_area'  => null,
            'max_area'  => null,
            'min_price'   => null,
            'min_bed'   => null,
            'max_bed'   => null,
            'purpose'   => null,
            'max_price'   => null,
            'viewings'   => null,
            'project'     => null,
            'sort'     => 'price-lh',
            'amenities'     => null,
            'completion_status'     => null,
            'category_id' => null,
        ], $filters);
        
        // print_r($filters);exit;
        $sort = array(
            're_properties.price' => 'DESC',
            're_properties.is_featured' => 'DESC',
            're_properties.created_at' => 'DESC',
        );
        
        if(!empty($filters['sort'])){
            // echo $filters['sort'];
            switch ($filters['sort']) {
                case 'price-lh':
                $sort = array('price' => 'ASC');
                break;
                case 'price-hl':
                $sort = array('price' => 'DESC');
                break;
                case 'beds-lh':
                $sort = array('number_bedroom' => 'ASC');
                break;
                case 'beds-hl':
                $sort = array('number_bedroom' => 'DESC');
                break;
                case 'newest':
                $sort = array('created_at' => 'DESC');
                break;
                case 'featured':
                $sort = array('is_featured' => 'DESC');
                break;
                
                default:
                $sort = array(
                    're_properties.is_featured' => 'DESC',
                    're_properties.price' => 'ASC',
                    're_properties.created_at' => 'DESC',
                );
                break;
            }
        }

        // dd($sort);exit;

        $params = array_merge([
            'condition' => [],
            'order_by'  => $sort,
            'take'      => null,
            'paginate'  => [
                'per_page'      => 20,
                'current_paged' => 1,
            ],
            'select'    => [
                're_properties.*',
            ],
            'with'      => [],
        ], $params);
        if(!$paginate){
            $params['paginate'] = null;
        }
        // dd($params);

        $this->model = $this->originalModel;
        $this->model = $this->model->notExpired();
        $this->model->where('re_properties.moderation_status' ,ModerationStatusEnum::APPROVED);

        if ($filters['keyword'] !== null) {
            $this->model = $this->model
            ->where(function (Builder $query) use ($filters) {
                return $query
                ->where('re_properties.name', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('re_properties.title', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('re_properties.Property_Ref_No', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhereHas('features', function($query) use ($filters){
                    $query->where('name', 'LIKE', "%".$filters['keyword']."%");
                })
                ->orWhere('re_properties.location', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('re_properties.subcommunity', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('re_properties.Community', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhereHas('dubai_location', function($query2) use ($filters){
                    $query2->where('community', 'LIKE', "%".$filters['keyword']."%")
                            ->orwhere('subcommunity', 'LIKE', "%".$filters['keyword']."%");
                });
            });
        }
        if ($filters['viewings'] !== null) {
            $this->model = $this->model
            ->where(function (Builder $query) use ($filters) {
                return $query
                ->where('re_properties.viewings', 'LIKE', '%' . $filters['viewings'] . '%');
            });
        }

        if ($filters['purpose'] !== null) {
            if(strpos($filters['purpose'], '-') !== false){
                $puro = explode("-", $filters['purpose']);
                if(isset($puro[1]) ){
                    if($puro[1] == 'buy')
                        $puro[1] = 'Sale';
                    $this->model = $this->model->where('re_properties.purpose', $puro[1]);
                }

                $this->model = $this->model->where('re_properties.living_type', $puro[0]);

            }else{
                $this->model = $this->model->where('re_properties.purpose', $filters['purpose']);
            }
            
        }
      
        if ($filters['is_featured'] !== 0) {
            $this->model = $this->model->where('re_properties.is_featured', 1);
        }
        if ($filters['show_home'] !== null) {
            $this->model = $this->model->where('re_properties.show_home', 1);
        }
        if ($filters['Exclusive'] !== null) {
            $this->model = $this->model->where('re_properties.Exclusive', 1);
        }
        if (isset($filters['agent_id']) && $filters['agent_id'] !== null) {
            $this->model = $this->model->where('re_properties.agent_id', $filters['agent_id']);
        }
        if ($filters['location'] !== null && !empty($filters['location'])) {
            // print_r($filters['location']);exit;
            if(is_array($filters['location'])){
                $this->model = $this->model
            ->where(function (Builder $query) use ($filters) {
                return $query
                ->whereIn('re_properties.location', $filters['location'])
                ->orWhereIn('re_properties.title', $filters['location'])
                ->orWhereIn('re_properties.name', $filters['location']);
            });
                // $this->model = $this->model
                // ;
            }else{
                $this->model = $this->model->where('re_properties.location', 'LIKE', '%'. $filters['location'].'%');
            }
        }

        /*if ($filters['bedroom']) {
            if ($filters['bedroom'] < 5) {
                $this->model = $this->model->where('re_properties.number_bedroom', $filters['bedroom']);
            } else {
                $this->model = $this->model->where('re_properties.number_bedroom', '>=', $filters['bedroom']);
            }
        }*/

        if ($filters['bathroom']) {
            if ($filters['bathroom'] < 5) {
                $this->model = $this->model->where('re_properties.number_bathroom', $filters['bathroom']);
            } else {
                $this->model = $this->model->where('re_properties.number_bathroom', '>=', $filters['bathroom']);
            }
        }

        if ($filters['floor']) {
            if ($filters['floor'] < 5) {
                $this->model = $this->model->where('re_properties.number_floor', $filters['floor']);
            } else {
                $this->model = $this->model->where('re_properties.number_floor', '>=', $filters['floor']);
            }
        }

        if ($filters['min_area'] !== null || $filters['max_area'] !== null) {
            $this->model = $this->model
            ->where(function ($query) use ($filters) {
                $minSquare = Arr::get($filters, 'min_area');
                $maxSquare = Arr::get($filters, 'max_area');

                    /**
                     * @var \Illuminate\Database\Query\Builder $query
                     */
                    if ($minSquare !== null) {
                        $query = $query->where('re_properties.square', '>=', $minSquare);
                    }

                    if ($maxSquare !== null) {
                        $query = $query->where('re_properties.square', '<=', $maxSquare);
                    }

                    return $query;
                });
        }

        if ($filters['min_price'] !== null || $filters['max_price'] !== null) {
            $minPrice = Arr::get($filters, 'min_price');
            $maxPrice = Arr::get($filters, 'max_price');
            
            if ($minPrice !== null)
                $this->model = $this->model->where('re_properties.price','>=', $filters['min_price']);
            if ($maxPrice !== null)
                $this->model = $this->model->where('re_properties.price','<=', $filters['max_price']);
            // dd($this->model->toSQL());exit;
        }

        if ($filters['min_bed'] !== null || $filters['max_bed'] !== null) {
            $minBed = Arr::get($filters, 'min_bed');
            $maxBed = Arr::get($filters, 'max_bed');
            if($minBed == 'studio' && $maxBed == 'studio'){
                /*$this->model = $this->model->where('re_properties.number_bedroom','=', 'ST');*/
                $this->model = $this->model->whereNested(function($query) use ($filters){
                        return $query->where('re_properties.number_bedroom', 'ST')
                        ->orWhere('re_properties.number_bedroom', '=', 0);
                        /*})   ;*/
                    })   ;
            }elseif($minBed == 'studio' && $maxBed != 'studio' && $maxBed != null){
                /*$this->model = $this->model->where('re_properties.number_bedroom','=', 'ST')
                ->orWhere('re_properties.number_bedroom','<=', $filters['max_bed']);*/
                /*$this->model = $this->model->where(function($query) use ($filters){
                    $query->where('re_properties.number_bedroom', 'ST')
                    ->orWhere('re_properties.number_bedroom','<=', $filters['max_bed']);*/
                    $this->model = $this->model->whereNested(function($query) use ($filters){
                        return $query->where('re_properties.number_bedroom', 'ST')
                        ->orWhere('re_properties.number_bedroom', '<=', $filters['max_bed']);
                        /*})   ;*/
                    })   ;
                }else if ($minBed !== null && $minBed != 'studio'){
                    $this->model = $this->model->where('re_properties.number_bedroom','>=', $filters['min_bed']);
                    if ($maxBed !== null && $maxBed != 'studio'){
                        $this->model = $this->model->where('re_properties.number_bedroom','<=', $filters['max_bed']);
                    }

                }elseif($maxBed == 'studio' && $minBed != null && $minBed != 'studio'){
                    $this->model = $this->model->where('re_properties.number_bedroom','=', 'ST')
                    ->orWhere('re_properties.number_bedroom','<=', $minBed);
                }elseif($minBed == 'studio' && $maxBed == null){
                // exit;
                    $this->model = $this->model->where('re_properties.number_bedroom','=', 'ST');
                // ->orWhere('re_properties.number_bedroom','>=', 0);
                }
                if ($minBed == null && $maxBed !== null && $maxBed != 'studio'){
                    $this->model = $this->model->where('re_properties.number_bedroom','<=', $filters['max_bed']);
                }
            }

            if ($filters['city'] !== null) {
                $this->model = $this->model
                ->join('cities', 'cities.id', '=', 're_properties.city_id')
                ->where('cities.slug', $filters['city']);
            }

            if ($filters['project'] !== null) {
                $this->model = $this->model->where('re_properties.project_id', $filters['project']);
            }
            if ($filters['completion_status'] !== null) {
                if($filters['completion_status'] == 'ready'){
                    /*$this->model = $this->model->where('re_properties.completion_status','=', $filters['completion_status'])*/
                    /*->orWhere('re_properties.completion_status', '')*/
            // ; 
                    $this->model = $this->model->whereNested(function($query) use ($filters){
                        return $query->where('re_properties.completion_status', 'ready')
                        ->orWhere('completion_status', 'completed_property')
                        ->orWhere('completion_status', '');
                    })   ;
                }else{
                    $this->model = $this->model->where(function($query) use ($filters){
                        return $query->where('re_properties.completion_status', 'off_plan')
                        ->orWhere('completion_status', 'off-plan');
                    })   ;
                }


            }

            if ($filters['category_id'] !== null) {
                $this->model = $this->model->where('re_properties.category_id', $filters['category_id']);
            }
            if ($filters['amenities'] !== null) {
            //RE Features
            // $this->model = $this->model->features()->where('re_property_features.feature_id', $filters['amenities']);
               $this->model = $this->model->whereHas('features',function($query) use($filters ){
                $query->where("feature_id",$filters['amenities']);
            });

           }
           DB::enableQueryLog();
           $text = $this->model->toSQL();
           // dd($text);

           foreach ($sort as $srt=>$lh) {
            $this->model = $this->model->orderBy($srt,$lh);
        }

        $amodel = $this->model;
        $props = $this->advancedGet($params, false);
        // dd(DB::getQueryLog());exit;

        $params['paginate'] = 'full';
        // print_r($params);exit;
        // $this->model = $amodel;
        $this->model = $amodel;
        $aprops = $this->advancedGet($params);

        $abc = $aprops->groupBy('category_id');
        /*foreach ($aprops as $prop) {
            print_r($prop);
            echo "\n\n\n\n Nomi";
        }exit;*/


        $categoryRepository = app(CategoryInterface::class);
        $i = 1;
        $cats = array();
        foreach ($abc as $category_id => $properties) {
            $ct = Category::where('id', $category_id);
            // echo $category_id;
            if($ct->count() > 0){
                $category = $ct->first();
                $cats[$category->name] = [$category_id,count($properties)];
            }
            if($i == 8)
                break;
            $i++;

        }
        if(!empty($cats))
            ksort($cats);
        $response = array();
        $response['props'] = $props;
        $response['cats'] = $cats;
        // dd($response);
        foreach ($props as $property) {
            $property->load('agent');
            $property->favourite = false;
            if(auth()->user() != null)
            {
                $pfav = FavouriteProperty::where('user_id',auth()->user()->id)->where('property_id', $property->id)->first();
                if(!empty($pfav)){
                    $property->favourite = true;
                }else{
                    $property->favourite = false;
                }
            }
        }
        return $response; 
        
    }












    public function getPropertiesWithContent($filters = [], $params = [], $paginate = true)
    {
        $filters = array_merge([
            'keyword'     => null,
            'is_featured'     => 0,
            'show_home'     => null,
            'Exclusive'     => null,
            'type'        => null,
            'bedroom'     => null,
            'bathroom'    => null,
            'city' => null,
            'agent_id' => null,
            'investor_id' => null,
            'floor'       => null,
            'location'       => null,
            'min_area'  => null,
            'max_area'  => null,
            'min_price'   => null,
            'min_bed'   => null,
            'max_bed'   => null,
            'purpose'   => null,
            'max_price'   => null,
            'viewings'   => null,
            'project'     => null,
            'sort'     => 'price-lh',
            'amenities'     => null,
            'completion_status'     => null,
            'category_id' => null,
        ], $filters);
        
        // print_r($filters);exit;
        $sort = array(
            // 're_properties.price' => 'DESC',
            // 're_properties.is_featured' => 'DESC',
            're_properties.new_launch' => 'DESC',
            're_properties.created_at' => 'DESC',
        );
  
        if(!empty($filters['sort'])){
        
            // echo $filters['sort'];
            switch ($filters['sort']) {
                case 'price-lh':
                $sort = array('price' => 'ASC');
                
                break;
                case 'price-hl':
                $sort = array('price' => 'DESC');
                break;
                case 'beds-lh':
                $sort = array('number_bedroom' => 'ASC');
                break;
                case 'beds-hl':
                $sort = array('number_bedroom' => 'DESC');
                break;
                case 'newest':
                $sort = array('created_at' => 'DESC');
                break;
                case 'new_launch':
                $sort = array('new_launch' => 'DESC');
                break;
                case 'featured':
                $sort = array('is_featured' => 'DESC');
                break;
                
                default:
                $sort = array(
                    // 're_properties.is_featured' => 'DESC',
                    // 're_properties.price' => 'ASC',
                    're_properties.created_at' => 'DESC',
                    're_properties.new_launch' => 'DESC',
                );
                break;
            }
          
        }


        $params = array_merge([
            'condition' => [],
            'order_by'  => $sort,
            'take'      => null,
            'paginate'  => [
                'per_page'      => 20,
                'current_paged' => 1,
            ],
            'select'    => [
                're_properties.*',
            ],
            'with'      => [],
        ], $params);
        if(!$paginate){
            $params['paginate'] = null;
        }
        // dd($params);

        $this->model = $this->originalModel;
        $this->model = $this->model->notExpired();
        $this->model->where('re_properties.moderation_status' ,ModerationStatusEnum::APPROVED);
        $this->model = $this->model->whereNotNull('re_properties.content'); // <- Add this line

        if ($filters['keyword'] !== null) {
            $this->model = $this->model
            ->where(function (Builder $query) use ($filters) {
                return $query
                ->where('re_properties.name', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('re_properties.title', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('re_properties.Property_Ref_No', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhereHas('features', function($query) use ($filters){
                    $query->where('name', 'LIKE', "%".$filters['keyword']."%");
                })
                ->orWhere('re_properties.location', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('re_properties.subcommunity', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('re_properties.Community', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhereHas('dubai_location', function($query2) use ($filters){
                    $query2->where('community', 'LIKE', "%".$filters['keyword']."%")
                            ->orwhere('subcommunity', 'LIKE', "%".$filters['keyword']."%");
                });
            });
        }
        if ($filters['viewings'] !== null) {
            $this->model = $this->model
            ->where(function (Builder $query) use ($filters) {
                return $query
                ->where('re_properties.viewings', 'LIKE', '%' . $filters['viewings'] . '%');
            });
        }

        if ($filters['purpose'] !== null) {
            if(strpos($filters['purpose'], '-') !== false){
                $puro = explode("-", $filters['purpose']);
                if(isset($puro[1]) ){
                    if($puro[1] == 'buy')
                        $puro[1] = 'Sale';
                    $this->model = $this->model->where('re_properties.purpose', $puro[1]);
                }

                $this->model = $this->model->where('re_properties.living_type', $puro[0]);

            }else{
                $this->model = $this->model->where('re_properties.purpose', $filters['purpose']);
            }
            
        }
      
        if ($filters['is_featured'] !== 0) {
            $this->model = $this->model->where('re_properties.is_featured', 1);
        }
        if ($filters['show_home'] !== null) {
            $this->model = $this->model->where('re_properties.show_home', 1);
        }
        if ($filters['Exclusive'] !== null) {
            $this->model = $this->model->where('re_properties.Exclusive', 1);
        }
        if (isset($filters['agent_id']) && $filters['agent_id'] !== null) {
            $this->model = $this->model->where('re_properties.agent_id', $filters['agent_id']);
        }
        if ($filters['location'] !== null && !empty($filters['location'])) {
            // print_r($filters['location']);exit;
            if(is_array($filters['location'])){
                $this->model = $this->model
            ->where(function (Builder $query) use ($filters) {
                return $query
                ->whereIn('re_properties.location', $filters['location'])
                ->orWhereIn('re_properties.title', $filters['location'])
                ->orWhereIn('re_properties.name', $filters['location']);
            });
                // $this->model = $this->model
                // ;
            }else{
                $this->model = $this->model->where('re_properties.location', 'LIKE', '%'. $filters['location'].'%');
            }
        }

        /*if ($filters['bedroom']) {
            if ($filters['bedroom'] < 5) {
                $this->model = $this->model->where('re_properties.number_bedroom', $filters['bedroom']);
            } else {
                $this->model = $this->model->where('re_properties.number_bedroom', '>=', $filters['bedroom']);
            }
        }*/

        if ($filters['bathroom']) {
            if ($filters['bathroom'] < 5) {
                $this->model = $this->model->where('re_properties.number_bathroom', $filters['bathroom']);
            } else {
                $this->model = $this->model->where('re_properties.number_bathroom', '>=', $filters['bathroom']);
            }
        }

        if ($filters['floor']) {
            if ($filters['floor'] < 5) {
                $this->model = $this->model->where('re_properties.number_floor', $filters['floor']);
            } else {
                $this->model = $this->model->where('re_properties.number_floor', '>=', $filters['floor']);
            }
        }

        if ($filters['min_area'] !== null || $filters['max_area'] !== null) {
            $this->model = $this->model
            ->where(function ($query) use ($filters) {
                $minSquare = Arr::get($filters, 'min_area');
                $maxSquare = Arr::get($filters, 'max_area');

                    /**
                     * @var \Illuminate\Database\Query\Builder $query
                     */
                    if ($minSquare !== null) {
                        $query = $query->where('re_properties.square', '>=', $minSquare);
                    }

                    if ($maxSquare !== null) {
                        $query = $query->where('re_properties.square', '<=', $maxSquare);
                    }

                    return $query;
                });
        }

        if ($filters['min_price'] !== null || $filters['max_price'] !== null) {
            $minPrice = Arr::get($filters, 'min_price');
            $maxPrice = Arr::get($filters, 'max_price');
            
            if ($minPrice !== null)
                $this->model = $this->model->where('re_properties.price','>=', $filters['min_price']);
            if ($maxPrice !== null)
                $this->model = $this->model->where('re_properties.price','<=', $filters['max_price']);
            // dd($this->model->toSQL());exit;
        }

        if ($filters['min_bed'] !== null || $filters['max_bed'] !== null) {
            $minBed = Arr::get($filters, 'min_bed');
            $maxBed = Arr::get($filters, 'max_bed');
            if($minBed == 'studio' && $maxBed == 'studio'){
                /*$this->model = $this->model->where('re_properties.number_bedroom','=', 'ST');*/
                $this->model = $this->model->whereNested(function($query) use ($filters){
                        return $query->where('re_properties.number_bedroom', 'ST')
                        ->orWhere('re_properties.number_bedroom', '=', 0);
                        /*})   ;*/
                    })   ;
            }elseif($minBed == 'studio' && $maxBed != 'studio' && $maxBed != null){
                /*$this->model = $this->model->where('re_properties.number_bedroom','=', 'ST')
                ->orWhere('re_properties.number_bedroom','<=', $filters['max_bed']);*/
                /*$this->model = $this->model->where(function($query) use ($filters){
                    $query->where('re_properties.number_bedroom', 'ST')
                    ->orWhere('re_properties.number_bedroom','<=', $filters['max_bed']);*/
                    $this->model = $this->model->whereNested(function($query) use ($filters){
                        return $query->where('re_properties.number_bedroom', 'ST')
                        ->orWhere('re_properties.number_bedroom', '<=', $filters['max_bed']);
                        /*})   ;*/
                    })   ;
                }else if ($minBed !== null && $minBed != 'studio'){
                    $this->model = $this->model->where('re_properties.number_bedroom','>=', $filters['min_bed']);
                    if ($maxBed !== null && $maxBed != 'studio'){
                        $this->model = $this->model->where('re_properties.number_bedroom','<=', $filters['max_bed']);
                    }

                }elseif($maxBed == 'studio' && $minBed != null && $minBed != 'studio'){
                    $this->model = $this->model->where('re_properties.number_bedroom','=', 'ST')
                    ->orWhere('re_properties.number_bedroom','<=', $minBed);
                }elseif($minBed == 'studio' && $maxBed == null){
                // exit;
                    $this->model = $this->model->where('re_properties.number_bedroom','=', 'ST');
                // ->orWhere('re_properties.number_bedroom','>=', 0);
                }
                if ($minBed == null && $maxBed !== null && $maxBed != 'studio'){
                    $this->model = $this->model->where('re_properties.number_bedroom','<=', $filters['max_bed']);
                }
            }

            if ($filters['city'] !== null) {
                $this->model = $this->model
                ->join('cities', 'cities.id', '=', 're_properties.city_id')
                ->where('cities.slug', $filters['city']);
            }

            if ($filters['project'] !== null) {
                $this->model = $this->model->where('re_properties.project_id', $filters['project']);
            }
            if ($filters['completion_status'] !== null) {
                if($filters['completion_status'] == 'ready'){
                    /*$this->model = $this->model->where('re_properties.completion_status','=', $filters['completion_status'])*/
                    /*->orWhere('re_properties.completion_status', '')*/
            // ; 
                    $this->model = $this->model->whereNested(function($query) use ($filters){
                        return $query->where('re_properties.completion_status', 'ready')
                        ->orWhere('completion_status', 'completed_property')
                        ->orWhere('completion_status', '');
                    })   ;
                }else{
                    $this->model = $this->model->where(function($query) use ($filters){
                        return $query->where('re_properties.completion_status', 'off_plan')
                        ->orWhere('completion_status', 'off-plan');
                    })   ;
                }


            }

            if ($filters['category_id'] !== null) {
                $this->model = $this->model->where('re_properties.category_id', $filters['category_id']);
            }
            if ($filters['investor_id'] !== null) {
                $this->model = $this->model->where('re_properties.investor_id', $filters['investor_id']);
            }
            if ($filters['amenities'] !== null) {
            //RE Features
            // $this->model = $this->model->features()->where('re_property_features.feature_id', $filters['amenities']);
               $this->model = $this->model->whereHas('features',function($query) use($filters ){
                $query->where("feature_id",$filters['amenities']);
            });

           }
           DB::enableQueryLog();
           $text = $this->model->toSQL();
           // dd($text);

           foreach ($sort as $srt=>$lh) {
            $this->model = $this->model->orderBy($srt,$lh);
        }

        $amodel = $this->model;
        $props = $this->advancedGet($params, false);
        // dd(DB::getQueryLog());exit;

        $params['paginate'] = 'full';
        // print_r($params);exit;
        // $this->model = $amodel;
        $this->model = $amodel;
        $aprops = $this->advancedGet($params);

        $abc = $aprops->groupBy('category_id');
        /*foreach ($aprops as $prop) {
            print_r($prop);
            echo "\n\n\n\n Nomi";
        }exit;*/


        $categoryRepository = app(CategoryInterface::class);
        $i = 1;
        $cats = array();
        foreach ($abc as $category_id => $properties) {
            $ct = Category::where('id', $category_id);
            // echo $category_id;
            if($ct->count() > 0){
                $category = $ct->first();
                $cats[$category->name] = [$category_id,count($properties)];
            }
            if($i == 8)
                break;
            $i++;

        }
        if(!empty($cats))
            ksort($cats);
        $response = array();
        $response['props'] = $props;
        $response['cats'] = $cats;
        // dd($response);
        foreach ($props as $property) {
            $property->load('agent');
            $property->favourite = false;
            if(auth()->user() != null)
            {
                $pfav = FavouriteProperty::where('user_id',auth()->user()->id)->where('property_id', $property->id)->first();
                if(!empty($pfav)){
                    $property->favourite = true;
                }else{
                    $property->favourite = false;
                }
            }
        }
        return $response; 
        
    }



    /**
     * {@inheritDoc}
     */
    public function getProperty(int $propertyId, array $with = [])
    {
        $params = [
            'condition' => [
                're_properties.id'                => $propertyId,
                're_properties.moderation_status' => ModerationStatusEnum::APPROVED,
            ],
            'with'      => $with,
            'take'      => 1,
        ];

        $this->model = $this->originalModel;

        $this->model = $this->model->notExpired();

        return $this->advancedGet($params);
    }

    /**
     * {@inheritDoc}
     */
    public function getPropertiesByConditions(array $condition, $limit, array $with = [])
    {
        $this->model = $this->originalModel;

        $this->model = $this->model->notExpired();

        $params = [
            'condition' => $condition,
            'with'      => $with,
            'take'      => $limit,
            'order_by'  => ['re_properties.created_at' => 'DESC'],
        ];

        return $this->advancedGet($params);
    }
}
