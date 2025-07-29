<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;
use Botble\Slug\Models\Slug;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\Testimonial;
use Botble\RealEstate\Models\Investor;
use Botble\Page\Models\Page;
use Botble\Base\Models\MetaBox;
use Botble\RealEstate\Models\PropertyTempImages;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Models\Category;
use Botble\RealEstate\Models\Agent;
use Botble\RealEstate\Models\Feature;

class Investor extends BaseModel
{
    use EnumCastable;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 're_investors';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'status',
        'description',
        'is_featured',
        'developer_logo',
        'banner_image',
        'seo_title',
        'seo_description',
        'banner_image_updated',
            ];

    /**
     * @var array
     */
    protected $casts = [
        'status' => BaseStatusEnum::class,
    ];

    public function properties()
    {
        return $this->hasMany(Property::class);
    }

     public function projects()
    {
        return $this->hasMany(Project::class);
    }



    // Define hasManyThrough if you want direct access to communities via projects
    public function communities()
    {
        return $this->hasManyThrough(
            DubaiLocations::class,
            Project::class,
            'investor_id',    // Foreign key on the projects table
            'id',             // Foreign key on the communities table
            'id',             // Local key on the investors table
            'dubai_location_id'    // Local key on the projects table
        )->distinct();
    }



    public function categories()
    {
        return Category::whereHas('properties', function ($query) {
            $query->whereIn('properties.id', $this->properties->pluck('id'));
        })->whereHas('pivotProperties', function ($query) {
            $query->whereIn('properties.id', $this->properties->pluck('id'));
        });
    }


    public function slug()
    {
        return $this->morphOne(Slug::class, 'reference', 'reference_type', 'reference_id');
    }


}
