<?php

namespace Botble\RealEstate\Models;


use Html;
use Botble\Base\Models\BaseModel;
// use Illuminate\Database\Eloquent\Model;


class ProjectSite extends BaseModel
{
     /**
     * @var string
     */
    protected $table = 're_project_sites';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'project_id',
        'template_id',
        'site_url',
        'launch_date',
        'end_date',
        'heading',
        'sub_title',
        'created_at',
        'updated_at',
    ];



      public function template()
    {
        return $this->belongsTo(Template::class);
    }



       public function project()
    {
        return $this->belongsTo(Project::class);
    }


}