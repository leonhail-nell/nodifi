<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Models\Application\Part;
use App\Models\Crm\Individual;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RemoveRelationshipRequest extends FormRequest
{
    public function rules()
    {
        return [
            'partId' => [
                'required',
                'string',
                Rule::exists(Part::class, 'id'),
            ],
            'keyIndividualId' => [
                'nullable',
                'string',
                Rule::exists(Individual::class, 'id')
                    ->where('owning_broker_group_id', $this->organisation->owning_broker_group_id),
            ],
        ];
    }
}
