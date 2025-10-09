<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Botble\Slug\Models\Slug;
use Botble\Base\Models\BaseModel;

class PfApiLog extends BaseModel
{
    protected $table = 'pf_api_logs';

    protected   $guarded=[];

     protected $fillable = [
        'project_id',
        'status',
        'request',
        'response',
        'endpoint',
        'method'
    ];

      protected $casts = [
        'status' => 'boolean',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id')->withDefault();
    }



}
