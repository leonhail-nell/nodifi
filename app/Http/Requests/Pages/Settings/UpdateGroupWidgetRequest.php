<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Settings;

use Illuminate\Foundation\Http\FormRequest;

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
        ];
    }
}
