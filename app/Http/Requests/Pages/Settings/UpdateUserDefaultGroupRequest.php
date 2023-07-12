<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserDefaultGroupRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'default_group_id' => [
                'required',
                'integer',
                Rule::in($this->user()->groups()->pluck('id')->all()),
            ],
            'with_notification' => [
                'boolean',
                'sometimes',
            ],
        ];
    }
}
