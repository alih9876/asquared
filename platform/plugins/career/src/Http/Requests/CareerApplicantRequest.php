<?php

namespace Botble\Career\Http\Requests;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Support\Http\Requests\Request;
use Illuminate\Validation\Rule;

class CareerApplicantRequest extends Request
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'        => 'required',
            'phone'    => 'required',
            'email'      => 'required',
            'career_id' => 'required',
            'cv_file' => 'required|mimes:pdf,doc,docx|max:10000'
        ];
    }
}
