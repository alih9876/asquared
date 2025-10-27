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
        'dubai_location_id',
        'template_id',
        'site_url',
        'site_type',
        'launch_date',
        'end_date',
        'heading',
        'sub_title',
        'created_at',
        'updated_at',
            'whatsapp_number',
            'email',
            'phone_number',
            'logo_type',
            'logo_text',
            'logo_image',
            'secondary_title',
            'secondary_description',
            'secondary_image_one',
            'secondary_image_two',
            'secondary_image_three',
            'secondary_image_four',
            'secondary_bullet_points',
            'amenities_title',
            'amenities_description',
            'amenities',
            'community_features_title',
            'community_features_description',
            'community_features',
            'tertiary_title',
            'tertiary_description',
            'tertiary_bullet_points',
            'tertiary_banner_image',
            'quarternary_title',
            'quarternary_description',
            'quarternary_bullet_points',
            'images',
            'faqs',
            'footer_description',
            'facebook',
            'twitter',
            'instagram',
            'linkedin',
            'address',
            'footer_line',
            'header_banner_image',
            'community_feature_banner_image',
            'properties_section_title',
            'properties_section_description',
            'quarternary_banner_image',
            'video',
            'location_section_title',
            'location_section_description',
            'location_section_bullets',
    ];



      public function template()
    {
        return $this->belongsTo(Template::class);
    }


     public function dubaiLocation()
    {
        return $this->belongsTo(DubaiLocations::class);
    }
    

       public function project()
    {
        return $this->belongsTo(Project::class);
    }


}