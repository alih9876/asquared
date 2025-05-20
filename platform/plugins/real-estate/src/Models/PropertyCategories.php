<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class PropertyCategories extends BaseModel
{
    protected $table = 're_property_categories';

    protected   $guarded=[];

    protected $fillable = [
        'property_id',
        'category_id',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'property_id')->withDefault();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Categories::class, 'category_id')->withDefault();
    }


}
