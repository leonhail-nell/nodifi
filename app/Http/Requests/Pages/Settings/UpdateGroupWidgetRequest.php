<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Settings;

use App\Enums\Widget\Target;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateGroupWidgetRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasPermission('create', 'applications', ['group', 'all']) ||
            $this->user()->groups()->where('id', $this->group)->exists();
    }

    public function rules()
    {
        return [
            'origination_fee' => [
                'numeric',
                'sometimes',
                'between:0,8000',
            ],
            'customer_discount_rate' => [
                'numeric',
                'sometimes',
                'between:0,2.00',
            ],
            'target' => [
                new Enum(Target::class),
                'required',
            ],
        ];
    }
}
