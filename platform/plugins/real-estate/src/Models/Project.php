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
        'generic_feed'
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


}
