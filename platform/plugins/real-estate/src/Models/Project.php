<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Models\BaseModel;
use Botble\Base\Traits\EnumCastable;
use Botble\Location\Models\City;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Enums\ProjectStatusEnum;
use Botble\Slug\Traits\SlugTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;

class Project extends BaseModel
{
    use SlugTrait;
    use EnumCastable;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 're_projects';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'content',
        'location',
        'images',
        'status',
        'is_featured',
        'investor_id',
        'number_block',
        'number_floor',
        'number_flat',
        'date_finish',
        'amenities',
        'date_sell',
        'price_from',
        'price_to',
        'currency_id',
        'city_id',
        'author_id',
        'author_type',
        'category_id',
        'brochure',
        'payment_plan',
        'video',
        'main_image',
        'amenity_text',
        'dld_waiver',
        'agent_id',
        'number_bedroom',
        'number_bathroom',
        'floor_plan',
        'permit_number',
        'living_type',
        'Community',
        'subcommunity',
        'payment_plans',
        'banner_image',
        'banner_image_updated',
        'completion_status',
        'project_ref_number',
        'area_from',
        'area_to',
        'dubai_location_id',
        'is_dubai',
        'lat',
        'long',
        'faqs',
        'floor_plan_details',
        'qr_code',
        'new_launch',
        'content_bayut',
        'content_property_finder',
        'content_dubizzle',
        'bedroom_option',
        'installments',
        'installment_details',
        'xml_feed',
        'bayut_feed',
        'dubizzle_feed',
        'generic_feed',
        'listing_id',
        'listing_state',
        'listing_state_type',
        'listing_state_reasons',
    ];

  
    /**
     * @var array
     */
    protected $casts = [
        'status' => ProjectStatusEnum::class,
    ];

    public function project_categories(){
        return $this->hasMany('Botble\RealEstate\Models\ProjectCategories','project_id','id');
    } 
    


    public function amenitiesList()
    {
        return $this->belongsToMany(Feature::class, 're_project_features', 'project_id', 'feature_id')
                    ->where('status', 'published'); // optional: only active
    }

 


       public function pfApiLogs(): HasMany
    {
        return $this->hasMany(PfApiLog::class, 'project_id');
    }

    

    /**
     * @return HasMany
     */
    public function property(): HasMany
    {
        return $this->hasMany(Property::class, 'project_id');
    }


     public function projectSites(): HasMany
    {
        return $this->hasMany(ProjectSite::class, 'project_id');
    }

    

        public function projectFloorPlans(): HasMany
    {
        return $this->hasMany(ProjectFloorPlan::class, 'project_id');
    }


    public function dubaiLocation()
    {
        return $this->belongsTo(DubaiLocations::class);
    }




    /**
     * @param string $value
     * @return array
     */
    public function getImagesAttribute($value)
    {
        // try {
        //     if ($value === '[null]' || $value === '[]' || $value === null) {
        //         return [];
        //     }

        //     return json_decode($value) ?: [];
        // } catch (Exception $exception) {
        //     return [];
        // }


        try {
            if (empty($value) || $value === '[null]' || $value === '[]') {
                return [];
            }
            // Case 2: already an array
            if (is_array($value)) {
                return $value;
            }

           
             // Case 3: string → clean slashes then decode
            if (is_string($value)) {
                $cleaned = $value;
             
                if (
                    strlen($cleaned) > 2 &&
                    str_starts_with($cleaned, '"') &&
                    str_ends_with($cleaned, '"') &&
                    (strpos($cleaned, '[', 1) !== false || strpos($cleaned, '{', 1) !== false)
                ) 
                {
                    $cleaned = trim($cleaned, '"');
                }
                
                // 🔹 Remove escape slashes
                $cleaned = stripslashes($cleaned);
                 
                // Decode JSON
                $decoded = json_decode($cleaned, true);
                // If decoding still gives a string (double-encoded JSON), decode again
                if (is_string($decoded)) {
                    $decoded = json_decode($decoded, true);
                }

                return is_array($decoded) ? $decoded : [];
            }
            return json_decode($value) ?: [];
        } catch (Exception $exception) {
            return [];
        }

    }


      /**
     * @return MorphTo
     */
    public function author(): MorphTo
    {
        if (!is_plugin_active('vendor')) {
            return $this->morphTo(null, User::class)->withDefault();
        }

        return $this->morphTo()->withDefault();
    }

    
    /**
     * @param string $value
     * @return array
     */
    public function getBannerImageAttribute($value)
    {
        try {
            if ($value === '[null]') {
                return [];
            }

            return json_decode($value) ?: [];
        } catch (Exception $exception) {
            return [];
        }
    }

    //  /**
    //  * @return string|null
    //  */
    // public function getMainImageAttribute(): ?string
    // {
    //     if($this->main_image != null && !empty($this->main_image))
    //         return $this->main_image;

    //     return Arr::first($this->images) ?? null; 
    // }


    /**
     * @return string|null
     */
    public function getImageAttribute(): ?string
    {
        return Arr::first($this->images) ?? null;
    }

    /**
     * @return string|null
     */
    public function getBannerAttribute(): ?string
    {
        return Arr::first($this->banner_image) ?? null;
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id')->withDefault();
    }

    /**
     * @param string $value
     */
    /*public function setDateFinishAttribute(?string $value): void
    {
        $this->attributes['date_finish'] = Carbon::parse($value)->toDateString();
    }*/

    /**
     * @param string $value
     */
    public function setDateSellAttribute(?string $value): void
    {
        $this->attributes['date_sell'] = Carbon::parse($value)->toDateString();
    }

    /**
     * @return BelongsTo
     */
    public function investor(): BelongsTo
    {
        return $this->belongsTo(Investor::class)->withDefault();
    }

    /**
     * @return BelongsToMany
     */
    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 're_project_features', 'project_id', 'feature_id');
    }

    /**
     * @return BelongsTo
     */
    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class)->withDefault();
    }

    /**
     * @return BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class)->withDefault();
    }

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id')->withDefault();
    }


    /**
     * @param string $value
     * @return array
     */
    public function getFloorPlanAttribute($value)
    {
        try {
            if ($value === '[null]') {
                return [];
            }

            return json_decode($value) ?: [];
        } catch (Exception $exception) {
            return [];
        }
    }

    /**
     * @param string $value
     * @return array
     */
    public function getBrochureAttribute($value)
    {
        try {
            if ($value === '[null]') {
                return [];
            }

            return json_decode($value) ?: [];
        } catch (Exception $exception) {
            return [];
        }
    }

    /**
     * @param string $value
     * @return array
     */
    public function getSingleBrochureAttribute($value)
    {
        return Arr::first($this->brochure) ?? null;
    }

    

    /**
     * @param string $value
     * @return array
     */
    public function getPaymentPlanAttribute($value)
    {
        try {
            if ($value === '[null]') {
                return [];
            }

            return json_decode($value) ?: [];
        } catch (Exception $exception) {
            return [];
        }
    }

    /**
     * @param string $value
     * @return array
     */
    public function getPaymentPlansAttribute($value)
    {
        try {
            if ($value === '[null]') {
                return [];
            }

            return json_decode($value) ?: [];
        } catch (Exception $exception) {
            return [];
        }
    }

    public function getPdfFloorPlanAttribute()
    {
        try {
            /*if ($value === '[null]') {
                return [];
            }*/
            $fps = json_decode($this->floor_plan);
            // print_r($fps);exit;
            if(is_array($fps) &&!empty($fps)){
                foreach ($fps as $fp) {
                    if(strpos($fp, ".pdf") === true){
                        return $fp;
                    }
                }
            }

            // return json_decode($value) ?: [];
        } catch (Exception $exception) {
            return [];
        }

        // return Arr::first($this->images) ?? null;
    }



    public function getNewContentAttribute(): string
        {
             // 1) grab the raw HTML
            $html = $this->content ?? '';
             // 2) callback to replace each {tag}
            $html = preg_replace_callback('/\{([a-z_]+)\}/', function ($matches) {
                // $matches[1] is the tag name without braces
                $tag = $matches[1];
            
                switch ($tag) {
                    case 'location':
                        // assuming $this->location is a plain string
                        return $this->location ?: '';
                    
                    case 'area_from':
                        return $this->area_from !== null
                            ? number_format($this->area_from)
                            : '';
                    
                    case 'area_to':
                        return $this->area_to !== null
                            ? number_format($this->area_to)
                            : '';

                    case 'video':
                        // if you want to render an <a> or embed code, adjust here
                        return $this->video ? '<a href="' . e($this->video) . '" target="_blank">' .e($this->video). '</a>' : '';

                    case 'starting_price':
                        return $this->price_from
                            ? number_format($this->price_from) . ' ' . optional($this->currency)->title
                            : '';

                            
                    case 'bedrooms':
                        return $this->number_bedroom ?: '';
                    
                    case 'bathrooms':
                        return $this->number_bathroom ?: '';

                    case 'title':
                        return $this->name ?: '';

                    case 'developer_name':
                        return $this->investor->name ?: '';

                    case 'category':
                        return $this->category->name ?: '';
                            
                    case 'categories':
                        $categories = $this->project_categories()->with('category')->get()
                            ->pluck('category.name')
                            ->filter()
                            ->implode(',');
                        return $categories ?: '';
        
                    case 'completion_date':
                        return $this->date_finish ?: '';

                    case 'currency':
                        return optional($this->currency)->title ?: '';

                     case 'amenities':
                        $amenities = $this->amenitiesList; // Relationship
                   

                        if ($amenities->isEmpty()) {
                            return '<p>No amenities listed</p>';
                        }

                        $list = '<ul>';
                        foreach ($amenities as $amenity) {
                            $list .= '<li>' . e($amenity->name) . '</li>';
                        }
                        $list .= '</ul>';

                        return $list;
                    
                 
                
                    
                    case 'floor_plan':
                        $plans = $this->projectFloorPlans;
                        if ($plans->isEmpty()) {
                            return '<p>No floor plans available.</p>';
                        }
                    
                        $table = '<table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
                        $table .= '<thead>
                                    <tr>
                                        <th>Sr. No</th>
                                        <th>Type</th>
                                        <th>Area</th>
                                        <th>Price</th>
                                        <th>No. of Bedrooms</th>
                                        <th>Floor Plan URL</th>
                                    </tr>
                                </thead><tbody>';
                    
                        foreach ($plans as $index => $plan) {
                            $table .= '<tr>
                                        <td>' . ($index + 1) . '</td>
                                        <td>' . e($plan->type) . '</td>
                                        <td>' . e($plan->area) . '</td>
                                        <td>' . e($plan->price) . '</td>
                                        <td>' . e($plan->no_of_bedrooms) . '</td>
                                        <td><a href="' . e($plan->floor_plan_url) . '" target="_blank">View</a></td>
                                    </tr>';
                        }
                    
                        $table .= '</tbody></table>';
                        return $table;
                    

                        case 'banner_image':
                           
                            $images = $this->banner_image;
                           
                            if (is_array($images) && count($images) > 0) {
                                // $imageUrl = asset('storage/' . $images[0]);
                                 $imageUrl = get_image_url($images[0]);
                                return '<img src="' . $imageUrl . '" alt="Banner Image" style="max-width:100%; height:auto;">';
                            }
                        
                            return '<p>No banner image available.</p>';


                        case 'images':
                            $images = $this->images;
                        
                            if (empty($images)) {
                                return '<p>No images available.</p>';
                            }
                            $carouselId = 'carousel-project-' . $this->id;
                            $html = '<div id="' . $carouselId . '" class="carousel slide" data-ride="carousel">';
                            $html .= '<div class="carousel-inner">';
                            foreach ($images as $i => $path) {
                                 
                                $active = $i === 0 ? ' active' : '';
                                $url = get_image_url($path);
                                $html .= '<div class="carousel-item' . $active . '">';
                                $html .= '<img src="' . e($url) . '" class="d-block w-100" alt="Image ' . ($i+1) . '">';
                                $html .= '</div>';
                            }
                            $html .= '</div>';
                            $html .= '
                                <a class="carousel-control-prev" href="#' . $carouselId . '" role="button" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#' . $carouselId . '" role="button" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            ';
                            $html .= '</div>';
                         
                            return $html;



                    default:
                        // unknown tag → remove it
                        return '';
                }
            }, $html);

            return $html;
          
        }

}
