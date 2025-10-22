<?php

namespace Botble\RealEstate\Repositories\Eloquent;

use Botble\RealEstate\Enums\ProjectStatusEnum;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\Support\Repositories\Eloquent\RepositoriesAbstract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

class ProjectRepository extends RepositoriesAbstract implements ProjectInterface
{
    /**
     * {@inheritdoc}
     */
    public function getProjects($filters = [], $params = [])
{
        $filters = array_merge([
            'keyword'   => null,
            'category_id' => null,
            'investor_id' => null,
            'dubai_location_id' => null,
            'is_featured'     => 0,
            'property_type'      => null,
            'bedrooms'  => null,
            'bedroom'     => null,
            'bathroom'    => null,
            'status'   => null,
            'location'  => null,
            'posession' => null,
            'min_price' => null,
            'max_price' => null,
            'min_area'  => null,
            'max_area'  => null,
            'completion_status'    => null,
            'sort_by'   => null,
        ], $filters);

        // dd($filters);



          if ($filters['sort_by'] !== null) {
            // dd($params);
            switch($filters['sort_by']){
                case "price-lh":
                $params['order_by'] = ['re_projects.price_from' => 'ASC'];
                break;
                case "featured":
                $params['order_by'] = ['re_projects.is_featured' => 'DESC'];
                break;
                case "newest":
                $params['order_by'] = ['re_projects.created_at' => 'DESC'];
                break;
                case "price-hl":
                $params['order_by'] = ['re_projects.price_from' => 'DESC'];
                break;
            }
            
            unset($filters['sort_by']);
        }



        $sort = array(
            're_projects.new_launch' => 'DESC',
            're_projects.created_at' => 'DESC',
        );
  
        if(!empty($filters['sort'])){
        
            // echo $filters['sort'];
            switch ($filters['sort']) {
                case 'price-lh':
                $sort = array('price_from' => 'ASC');
                
                break;
                case 'price-hl':
                $sort = array('price_from' => 'DESC');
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
                    're_projects.created_at' => 'DESC',
                    're_projects.new_launch' => 'DESC',
                );
                break;
            }
          
        }



        $params = array_merge([
            'condition' => [],
            // 'order_by'  => [
            //     're_projects.created_at' => 'DESC',
            //     're_projects.is_featured' => 'DESC',
            // ],
            'order_by'  => $sort,
            'take'      => null,
            'paginate'  => [
                'per_page'      => 8,
                'current_paged' => 1,
            ],
            'select'    => [
                're_projects.*',
            ],
            'with'      => [],
        ], $params);

      


        $this->model = $this->originalModel;

        if ($filters['keyword'] !== null) {
            // dd($filters);
            $this->model = $this->model
            ->join('re_investors', 're_investors.id', '=', 're_projects.investor_id')
            ->where(function (Builder $query) use ($filters) {
                return $query
                 ->where('re_projects.name', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('re_projects.location', 'LIKE', '%' . $filters['keyword'] . '%')
                ->orWhere('re_investors.name', 'LIKE', '%' . $filters['keyword'] . '%')
                /*->orWhere(function (Builder $query) use ($filters) {
                    return $query
                    ->Where('re_investors.name', 'LIKE', '%' . $filters['keyword'] . '%');
                });*/
                         /*->join('re_investors', 're_investors.id', '=', ' re_projects.investor_id')
                         ->orWhere('re_investors.name', $filters['keyword'])*/
                         ;
                     });
           /* $this->model = $this->model
                ->join('re_investors', 're_investors.id', '=', 're_projects.investor_id')
                ->where('re_investors.aname', 'LIKE', '%' . $filters['keyword'] . '%');*/
            }
            if ($filters['posession'] !== null) {
                $this->model = $this->model
                ->where(function (Builder $query) use ($filters) {
                    return $query
                    ->where('re_projects.date_finish', 'LIKE', '%' . $filters['posession'] . '%');
                });
            }
            if ($filters['bedrooms'] !== null) {
                $this->model = $this->model
                ->where(function (Builder $query) use ($filters) {
                    return $query
                    ->where('re_projects.number_bedroom', 'LIKE', '%' . $filters['bedrooms'] . '%');
                });
            }


            if ($filters['bedroom']) {
                    $this->model = $this->model->where('re_projects.number_bedroom', '>=', $filters['bedroom']);
            }

            if ($filters['bathroom']) {
                    $this->model = $this->model->where('re_projects.number_bathroom', '>=', $filters['bathroom']);
            }

        
                if ($filters['is_featured'] !== 0) {
                    $this->model = $this->model->where('re_projects.is_featured', 1);
                }



                if ($filters['isArea'] !== 0) {
                    $this->model = $this->model->where('re_projects.area_from','>', 0);


                    // $this->model = $this->model->where('re_projects.content','<>', null);
                }



            if ($filters['category_id'] !== null) {
                $this->model = $this->model->where('re_projects.category_id', $filters['category_id']);
            }

            if ($filters['investor_id'] !== null) {
                $this->model = $this->model->where('re_projects.investor_id', $filters['investor_id']);
            }

            if ($filters['dubai_location_id'] !== null) {
                $this->model = $this->model->where('re_projects.dubai_location_id', $filters['dubai_location_id']);
            }


             if ($filters['completion_status'] !== null) {
                if($filters['completion_status'] == 'ready' || $filters['completion_status'] == 'Ready'){
         
                    $this->model = $this->model->whereNested(function($query) use ($filters){
                        return $query->where('re_projects.completion_status', 'ready')
                        ->orWhere('re_projects.completion_status', 'Ready')
                        ->orWhere('completion_status', 'completed_property')
                        ->orWhere('completion_status', '');
                    })   ;
                }
                elseif($filters['completion_status'] == 'off_plan' || $filters['completion_status'] == 'off-plan' || $filters['completion_status'] == 'Offplan'){
         
                   $this->model = $this->model->where(function($query) use ($filters){
                        return $query->where('re_projects.completion_status', 'off_plan')
                        ->orWhere('completion_status', 'off-plan')
                        ->orWhere('completion_status', 'Offplan');
                    });
                }
                else{
                     $this->model = $this->model->where(function($query) use ($filters){
                        return $query->where('re_projects.completion_status', 'off_plan')
                        ->orWhere('completion_status', 'off-plan')
                        ->orWhere('completion_status', 'Offplan');
                    });
                }
            }



              if ($filters['status'] !== null) {
                if($filters['status'] == 'selling'){
                    $this->model = $this->model->whereNested(function($query) use ($filters){
                        return $query->where('re_projects.status', 'selling');
                    });
                }
                else{
                    $this->model = $this->model->where(function($query) use ($filters){
                        return $query->where('re_projects.status', 'selling');
                    });
                }
            }



            if ($filters['location'] !== null && !empty($filters['location'])) {
            // print_r($filters['location']);exit;
                if(is_array($filters['location'])){
                    $this->model = $this->model
                    ->join('re_investors', 're_investors.id', '=', 're_projects.investor_id')
                    ->where(function (Builder $query) use ($filters) {
                        return $query
                        ->whereIn('re_projects.location', $filters['location'])
                        ->orWhereIn('re_investors.name', $filters['location'])
                        ->orWhereIn('re_projects.name', $filters['location']);
                    });
                // $this->model = $this->model
                // ;
                }else{
                    $this->model = $this->model->where('re_projects.location', 'LIKE', '%'. $filters['location'].'%');
                }
            }
/*
        if ($filters['city'] !== null) {
            $this->model = $this->model
                ->join('cities', 'cities.id', '=', 're_projects.city_id')
                ->where('cities.slug', $filters['city']);
            }*/
/*
        if ($filters['type']) {
            if ($filters['blocks'] < 5) {
                $this->model = $this->model->where('re_projects.number_block', $filters['blocks']);
            } else {
                $this->model = $this->model->where('re_projects.number_block', '>=', $filters['blocks']);
            }
        }*/

        /*if ($filters['min_floor'] !== null || $filters['max_floor'] !== null) {
            $this->model = $this->model
                ->where(function ($query) use ($filters) {
                    $minFloor = Arr::get($filters, 'min_floor');
                    $maxFloor = Arr::get($filters, 'max_floor');

                    *
                     * @var \Illuminate\Database\Query\Builder $query
                     
                    if ($minFloor !== null) {
                        $query = $query->where('re_projects.number_floor', '>=', $minFloor);
                    }

                    if ($maxFloor !== null) {
                        $query = $query->where('re_projects.number_floor', '<=', $maxFloor);
                    }

                    return $query;
                });
            }*/


            if ($filters['min_area'] !== null || $filters['max_area'] !== null) {
                $this->model = $this->model
                ->where(function ($query) use ($filters) {
                    $minSquare = Arr::get($filters, 'min_area');
                    $maxSquare = Arr::get($filters, 'max_area');

                        /**
                         * @var \Illuminate\Database\Query\Builder $query
                         */
                        if ($minSquare !== null) {
                            $query = $query->where('re_projects.area_from', '>=', $minSquare);
                        }

                        if ($maxSquare !== null) {
                            $query = $query->where('re_projects.area_to', '<=', $maxSquare);
                        }

                        return $query;
                    });
            }

            if ($filters['min_price'] !== null || $filters['max_price'] !== null) {
                $this->model = $this->model
                ->where(function ($query) use ($filters) {
                    $minPrice = Arr::get($filters, 'min_price');
                    $maxPrice = Arr::get($filters, 'max_price');

                    /**
                     * @var \Illuminate\Database\Query\Builder $query
                     */
                    if ($minPrice !== null) {
                        $query = $query->where('re_projects.price_from', '<=', $minPrice);
                    }

                    if ($maxPrice !== null) {
                        $query = $query->where('re_projects.price_from', '>=', $maxPrice);
                    }

                    return $query;
                });
            }

            if ($filters['property_type'] !== null) {
                $this->model = $this->model->where('re_projects.category_id', $filters['property_type']);
            }

            $this->model->where('re_projects.status', ProjectStatusEnum::SELLING);
        // dd($this->model);

            return $this->advancedGet($params);
}

    /**
     * {@inheritdoc}
     */
    public function getRelatedProjects(int $projectId, $limit = 4)
    {
        $this->model = $this->originalModel;
        $this->model = $this->model
        ->where('id', '<>', $projectId);

        $params = [
            'condition' => [],
            'order_by'  => [
                'created_at' => 'DESC',
            ],
            'take'      => $limit,
            'paginate'  => [
                'per_page'      => 12,
                'current_paged' => 1,
            ],
            'select'    => [
                're_projects.*',
            ],
            'with'      => [],
        ];

        return $this->advancedGet($params);
    }
}
