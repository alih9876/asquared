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

class Category extends BaseModel
{
    use EnumCastable;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 're_categories';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'status',
        'order',
        'short_code',
        'p_type',
        'is_default',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'status' => BaseStatusEnum::class,
        'p_type' => 'array'
    ];

    public function pivotProperties()
    {
        return $this->belongsToMany(Property::class, 're_property_categories', 'category_id', 'property_id');
    }


    public function pivotProjects()
    {
        return $this->belongsToMany(Project::class, 're_project_categories', 'category_id', 'project_id');
    }



    public function property_categories(){
        return $this->hasMany('Botble\RealEstate\Models\PropertyCategory','property_id','id');
    } 
    
    public function project_categories(){
        return $this->hasMany('Botble\RealEstate\Models\ProjectCategory','project_id','id');
    } 


}
