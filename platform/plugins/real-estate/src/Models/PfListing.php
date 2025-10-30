<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Botble\Slug\Models\Slug;
use Botble\Base\Models\BaseModel;

class PfListing extends BaseModel
{
    protected $table = 'pf_listings';

    protected   $guarded=[];

     protected $fillable = [
        'project_id',
        'status',
        'request',
        'response',
        'created_on_pf',
        'published_on_pf',
        'created_at',
        'published_at'
    ];

    //   protected $casts = [
    //     'status' => 'boolean',
    // ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id')->withDefault();
    }



}
