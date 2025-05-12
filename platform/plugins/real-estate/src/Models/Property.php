<?php

namespace Botble\RealEstate\Models;

use Botble\ACL\Models\User;
use Botble\Base\Models\BaseModel;
use Botble\Base\Traits\EnumCastable;
use Botble\RealEstate\Enums\ModerationStatusEnum;
use Botble\Location\Models\City;
use Botble\RealEstate\Enums\PropertyPeriodEnum;
use Botble\RealEstate\Enums\PropertyStatusEnum;
use Botble\RealEstate\Enums\PropertyTypeEnum;
use Botble\Slug\Traits\SlugTrait;
use Exception;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Botble\Slug\Models\Slug;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Models\Testimonial;
use Botble\RealEstate\Models\Investor;
use Botble\Page\Models\Page;
use Botble\Base\Models\MetaBox;
use Botble\RealEstate\Models\PropertyTempImages;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Models\Category;
use Botble\RealEstate\Models\Agent;
use Botble\RealEstate\Models\Feature;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Arr;

class Property extends BaseModel
{
    use SlugTrait;
    use EnumCastable;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 're_properties';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'type',
        'description',
        'content',
        'location',
        'images',
        'project_id',
        'number_bedroom',
        'number_bathroom',
        'number_floor',
        'square',
        'price',
        'status',
        'is_featured',
        'currency_id',
        'city_id',
        'period',
        'author_id',
        'author_type',
        'category_id',
        'expire_date',
        'auto_renew',
        'ad_type',
        'Unit_Type',
        'Unit_Model',
        'Primary_View',
        'Unit_Builtup_Area',
        'Community',
        'Exclusive',
        'Cheques',
        'Property_Name',
        'Property_Ref_No',
        'Unit_Reference_No',
        'unit_number',
        'subcommunity',
        'No_of_Rooms',
        'long',
        'lat',
        'title',
        'purpose',
        'agent_id',
        'viewings',
        'rent_cycle',
        'developer_logo',
        'company',
        'faqs',
        'floor_plan_details',
        'Parking',
        'completion_status',
        'price_on_application',
        'xml_feed',
        'generic_feed',
        'bayut_feed',
        'dubizzle_feed',
        'default_image',
        'permit_number',
        'show_home',
        'service_fee_waiver',
        'video',
'floor_plans',
'payment_plans',
'area_from',
'starting_price',
'brochures',
'milestone_payments',
'milestones_due',
'milestones',
'installment_details',
'installments',
'comletion_date',
'dld_waiver',
'bedroom_option',
'per_sqft',
'qr_code',
'new_launch',
'content_bayut',
'content_property_finder',
'content_dubizzle',
'permit_number',
'dubai_location_id',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'status'            => PropertyStatusEnum::class,
        'moderation_status' => ModerationStatusEnum::class,
        'type'              => PropertyTypeEnum::class,
        'period'            => PropertyPeriodEnum::class,
    ];

    /**
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'expire_date',
    ];

    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }

    public function dubaiLocation()
{
    return $this->belongsTo(DubaiLocations::class);
}


    public function categories()
    {
    return $this->belongsToMany(Category::class, 're_property_categories', 'property_id', 'category_id');
    }


    
    /**
     * @return BelongsTo
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id')->withDefault();
    }


    public function dubai_location(): BelongsTo
    {
        return $this->belongsTo(DubaiLocations::class, 'dubai_location_id')->withDefault();
    }



    public function property_categories(){
        return $this->hasMany('Botble\RealEstate\Models\PropertyCategories','property_id','id');
    } 
    


    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id')->withDefault();
    }

    /**
     * @return BelongsToMany
     */
    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 're_property_features', 'property_id', 'feature_id');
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

    public function getFloorPlansAttribute($value)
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
    public function getBrochuresAttribute($value)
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
     * @return string|null
     */
    public function getImageAttribute(): ?string
    {
        if($this->default_image != null && !empty($this->default_image))
            return $this->default_image;

        return Arr::first($this->images) ?? null; 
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
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id')->withDefault();
    }

    /**
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotExpired($query)
    {
        return $query->where(function ($query) {
            $query->where('expire_date', '>=', now(config('app.timezone'))->toDateTimeString())
                ->orWhere('never_expired', true);
        });
    }


    

    /**
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeExpired($query)
    {
        return $query->where(function ($query) {
            $query->where('expire_date', '<', now(config('app.timezone'))->toDateTimeString())
                ->where('never_expired', false);
        });
    }
}
