<?php

namespace Botble\RealEstate\Http\Requests;

use Botble\RealEstate\Enums\ProjectStatusEnum;
use Botble\Support\Http\Requests\Request;
use Illuminate\Validation\Rule;

class ProjectSiteRequest extends Request
{

    protected function prepareForValidation()
    {
        // Ensure logo_type is cast to int
        if ($this->has('logo_type')) {
            $this->merge([
                'logo_type' => (int) $this->input('logo_type'),
            ]);
        }
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
         \Log::info('logo_type from request:', ['logo_type' => $this->input('logo_type')]);
        return [
            'project_id'         => 'required',
            'template_id'         => 'required',
            'site_url'         => 'required',
            'heading'         => 'required',
            'sub_title'         => 'required',
            'launch_date'         => 'required',
            'email'         => 'required|email',
            'phone_number'         => 'required',
            'whatsapp_number'         => 'required',
            'logo_type'         => 'required|in:1,2',
          
         
            'secondary_title' => 'required',
            'tertiary_title' => 'required',
            'amenities_title' => 'required',
            'community_features_title' => 'required',
            'property_section_title' => 'required',
            'footer_line' => 'required',
        ];
    }


    public function withValidator($validator)
    {
        
    }


}
