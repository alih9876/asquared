<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class ProjectFloorPlan extends BaseModel
{
    protected $table = 'project_floor_plans';

    protected   $guarded=[];

    protected $fillable = [
        'type',
        'area',
        'project_id',
        'no_of_bedrooms',
        'price',
        'floor_plan_url'
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id')->withDefault();
    }

 

}
