<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Botble\Base\Models\BaseModel;

class ProjectCategories extends BaseModel
{
    protected $table = 're_project_categories';

    protected   $guarded=[];

    protected $fillable = [
        'project_id',
        'category_id',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id')->withDefault();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Categories::class, 'category_id')->withDefault();
    }


}
