<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Requests;

use App\Models\Crm\Individual;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddCollectionMembersRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'individualIds' => [
                'present',
                'array',
            ],
            'individualIds.*' => [
                Rule::exists(Individual::class, 'id')->where('owning_broker_group_id', $this->authenticatedUser()->defaultGroupOrFail()->id),
            ],
        ];
    }
}
