<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Crm\Enums\TaggedRole;
use App\Http\Requests\Concerns\Paginatable;
use App\Nodifi\Enum\Kinds;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetOrganisationsRequest extends FormRequest
{
    use Paginatable;

    public function rules()
    {
        return [
            'filter' => [
                'nullable',
                'string',
            ],
            'showArchived' => [
                'nullable',
                'boolean',
            ],
            'createdFrom' => [
                'nullable',
                'date',
            ],
            'createdTo' => [
                'nullable',
                'date',
            ],
            'entityType' => [
                'nullable',
                'array',
            ],
            'entityType.*' => [
                new AcceptedEnum(Kinds\Business::class),
            ],
            'primaryContact' => [
                'nullable',
                'string',
            ],
            'role' => [
                'nullable',
                'array',
            ],
            'role.*' => [
                'nullable',
                Rule::enum(TaggedRole::class),
            ],
            ...$this->paginationRules(),
        ];
    }
}
