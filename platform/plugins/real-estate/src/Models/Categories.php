<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class Categories extends BaseModel
{
   
    protected $table = 're_categories';

    protected   $guarded=[];

    public function property_categories(){
        return $this->hasMany('Botble\RealEstate\Models\PropertyCategories','property_id','id');
    } 
    
}
