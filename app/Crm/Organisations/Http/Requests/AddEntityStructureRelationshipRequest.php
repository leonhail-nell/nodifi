<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\PartTree\PartGroup;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddEntityStructureRelationshipRequest extends FormRequest
{
    public function rules()
    {
        return [
            'organisationId' => [
                'nullable',
                'required_without:individualId',
                'missing_with:individualId',
                'string',
                Rule::exists('organisations', 'id')
                    ->where('owning_broker_group_id', $this->organisation->owning_broker_group_id),
            ],
            'individualId' => [
                'nullable',
                'required_without:organisationId',
                'missing_with:organisationId',
                'string',
                Rule::exists('individuals', 'id')
                    ->where('owning_broker_group_id', $this->organisation->owning_broker_group_id),
            ],
            'partId' => [
                'required',
                'string',
                Rule::exists(Part::class, 'id'),
            ],
            'kind' => [
                'required',
                new AcceptedEnum(Kinds\Part::class),
                Rule::in(PartGroup::entityStructure()),
            ],
        ];
    }
}
