<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Crm\Enum\RelationshipType;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddOrganisationRelationshipRequest extends FormRequest
{
    public function rules()
    {
        return [
            'relationshipType' => [
                'required',
                Rule::enum(RelationshipType::class),
            ],
            'kind' => [
                'required',
                new AcceptedEnum(Kinds\Part::class),
            ],
            'organisationId' => [
                'required',
                'string',
                Rule::exists(Organisation::class, 'id')
                    ->where('owning_broker_group_id', $this->authenticatedUser()->defaultGroupOrFail()->id),
            ],
            'keyIndividualIds' => [
                'nullable',
                'array',
                'prohibited_if:relationshipType,'.RelationshipType::ConnectedOrganisation->value,
            ],
            'keyIndividualIds.*' => [
                'string',
                Rule::exists(Individual::class, 'id')
                    ->where('owning_broker_group_id', $this->authenticatedUser()->defaultGroupOrFail()->id),
            ],
        ];
    }
}
