<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Models\Crm\Individual;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MakeKeyContactPrimaryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'individualId' => [
                'required',
                'string',
                Rule::exists(Individual::class, 'id')
                    ->where('owning_broker_group_id', $this->organisation->owning_broker_group_id),
            ],
        ];
    }
}
