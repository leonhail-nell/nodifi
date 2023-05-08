<?php

namespace App\Http\Requests\Api\TransferApplication;

use Illuminate\Validation\Rule;

class ApplicableGroupsRequest extends ApplicabilityRequest
{
    public function rules(): array
    {
        return [
            'owner-id' => [
                'required',
                'integer',
                Rule::exists('users', 'id'),
            ],
        ];
    }
}
