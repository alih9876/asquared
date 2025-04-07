<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class DubaiLocations extends BaseModel
{
    protected $table = 're_dubai_locations';

    protected   $guarded=[];
}
