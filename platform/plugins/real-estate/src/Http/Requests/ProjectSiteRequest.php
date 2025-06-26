<?php

namespace Botble\RealEstate\Http\Requests;

use Botble\RealEstate\Enums\ProjectStatusEnum;
use Botble\Support\Http\Requests\Request;
use Illuminate\Validation\Rule;

class ProjectSiteRequest extends Request
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'project_id'         => 'required',
            'template_id'         => 'required',
            'site_url'         => 'required',
            'heading'         => 'required',
            'sub_title'         => 'required',
            'launch_date'         => 'required',
        ];
    }
}
