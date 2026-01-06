<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Models\Crm\Individual;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddKeyContactRequest extends FormRequest
{
    public function rules()
    {
        return [
            'individuals' => [
                'required',
                'array',
                'min:1',
            ],
            'individuals.*' => [
                'required',
                'string',
                Rule::exists(Individual::class, 'id')
                    ->where('owning_broker_group_id', $this->organisation->owning_broker_group_id),
            ],
        ];
    }
}
