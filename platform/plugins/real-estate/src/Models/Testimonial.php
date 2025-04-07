<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class Testimonial extends BaseModel
{
    use EnumCastable;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 're_reviews';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'picture',
        'review_date',
        'rating',
        'review',
    ];

    /**
     * @var array
     */
    /*protected $casts = [
        'status' => BaseStatusEnum::class,
        'p_type' => 'array'
    ];*/
}
