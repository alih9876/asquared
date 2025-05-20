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
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Arr;

class Agent extends BaseModel
{
    use SlugTrait;
    use EnumCastable;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'agents';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'title',
        'status',
        'company',
        'profile_image',
        'facebook',
        'youtube',
        'twitter',
        'linkedin',
        'instagram',
        'about_me',
        'sort_order',
        'group',
        'featured_video1',
        'featured_video2',
        'id',
        'username',
        'rera_permit',
        'abdullah_team',
        'password'
    ];

    
    /**
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at'
    ];


public function properties(){
        return $this->hasMany('Botble\RealEstate\Models\Property','agent_id','id');
    } 
    
}
