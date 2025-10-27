<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Slug\Models\Slug;
use Botble\Base\Models\BaseModel;

class DubaiLocations extends BaseModel
{
    protected $table = 're_dubai_locations';

    protected   $guarded=[];

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'dubai_location_id');
    }


   public function projects()
{
    return $this->hasMany(Project::class, 'dubai_location_id');
}



  public function projectSites(): HasMany
    {
        return $this->hasMany(ProjectSite::class, 'project_id');
    }

    


    public function developers()
{
    return $this->hasManyThrough(
        Investor::class,
        Project::class,
        'dubai_location_id', // FK on projects
        'id',                // PK on investors
        'id',                // PK on locations
        'investor_id'        // FK on projects
    )->distinct(); // Only unique investors
}




    public function slug()
    {
        return $this->morphOne(Slug::class, 'reference', 'reference_type', 'reference_id');
    }



}
