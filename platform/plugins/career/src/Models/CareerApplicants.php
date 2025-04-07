<?php

namespace Botble\Career\Models;

use Botble\Base\Models\BaseModel;
use Botble\Base\Traits\EnumCastable;
use Botble\Base\Enums\BaseStatusEnum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Botble\Slug\Traits\SlugTrait;

class CareerApplicants extends BaseModel
{
    use EnumCastable;
    use SlugTrait;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'careerapplicants';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'career_id',
        'cover',
        'sales_exp',
        'degree',
        'valid_license',
        'cv_file',
    ];
    public function career(): BelongsTo
    {
        return $this->belongsTo(Career::class);
    }
}
