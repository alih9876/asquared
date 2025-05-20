<?php

namespace Botble\RealEstate\Http\Requests;

use Botble\RealEstate\Enums\ConsultStatusEnum;
use Botble\Support\Http\Requests\Request;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Validation\Rule;

class ConsultRequestApi extends Request
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     *
     * @throws FileNotFoundException
     */
    public function rules()
    {
        return [
            'name'    => 'required',
            'email'   => 'required|email',
            'content' => 'required',
            // 'property_id' => 'required',
            'status' => Rule::in(ConsultStatusEnum::values()),
        ];
    }

    public function messages()
    {
        return [
            'name.required'                 => trans('plugins/contact::contact.name.required'),
            'email.required'                => trans('plugins/contact::contact.email.required'),
            'email.email'                   => trans('plugins/contact::contact.email.email'),
            'content.required'              => trans('plugins/contact::contact.content.required'),
            // 'property_id.required'          => 'Property ID is Required',
        ];
    }

}
