<?php

namespace Botble\RealEstate\Models;


use Html;
use Botble\Base\Models\BaseModel;
// use Illuminate\Database\Eloquent\Model;


class Template extends BaseModel
{
    /**
     * @var string
     */
    protected $table = 're_templates';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'directory',
        'build_directory',
        'created_at',
        'updated_at',
    ];

   

     public function projectSites(): HasMany
    {
        return $this->hasMany(ProjectSite::class, 'template_id');
    }

  
}
