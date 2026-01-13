<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Crm\Enum\EntityType;
use App\Http\Requests\Concerns\Paginatable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetApplicableRelationshipsRequest extends FormRequest
{
    use Paginatable;

    public function rules()
    {
        return [
            ...$this->paginationRules(),
            'entityType' => [
                'nullable',
                Rule::enum(EntityType::class),
            ],
            'filter' => [
                'nullable',
                'string',
            ],
        ];
    }
}
