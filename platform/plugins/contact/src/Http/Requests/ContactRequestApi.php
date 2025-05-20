<?php

namespace Botble\Contact\Http\Requests;

use Botble\Support\Http\Requests\Request;

class ContactRequestApi extends Request
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function rules()
    {
        return [
            'name'    => 'required',
            'email'   => 'required|email',
            'content' => 'required',
        ];
    }

    /**
     * @return array
     */
    public function messages()
    {
        return [
            'name.required'                 => trans('plugins/contact::contact.name.required'),
            'email.required'                => trans('plugins/contact::contact.email.required'),
            'email.email'                   => trans('plugins/contact::contact.email.email'),
            'content.required'              => trans('plugins/contact::contact.content.required'),
        ];
    }
}
