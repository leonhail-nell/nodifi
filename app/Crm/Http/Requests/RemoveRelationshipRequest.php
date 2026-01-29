<?php

declare(strict_types=1);

namespace App\Crm\Http\Requests;

use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RemoveRelationshipRequest extends FormRequest
{
    public function rules()
    {
        /** @var Individual|Organisation $entity */
        $entity = $this->route('individual') ?? $this->route('organisation');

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
                    ->where('owning_broker_group_id', $entity->owning_broker_group_id),
            ],
        ];
    }
}
