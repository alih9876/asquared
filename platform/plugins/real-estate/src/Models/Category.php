<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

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

    public function property_categories(){
        return $this->hasMany('Botble\RealEstate\Models\PropertyCategory','property_id','id');
    } 
    
    public function project_categories(){
        return $this->hasMany('Botble\RealEstate\Models\ProjectCategory','project_id','id');
    } 


}
