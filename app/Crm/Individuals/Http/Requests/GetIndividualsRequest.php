<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Crm\Individuals\Enum\IndividualListView;
use App\Http\Requests\Concerns\Paginatable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetIndividualsRequest extends FormRequest
{
    use Paginatable;

    public function rules(): array
    {
        return [
            'view' => [
                'nullable',
                Rule::enum(IndividualListView::class),
            ],
            'search' => [
                'nullable',
                'string',
            ],
            // TODO: add role filter
            //            'role' => [
            //                'nullable',
            //                'array',
            //            ],
            'createdFrom' => [
                'nullable',
                'date',
            ],
            'createdTo' => [
                'nullable',
                'date',
            ],
            'showArchived' => [
                'nullable',
                'boolean',
            ],
            ...$this->paginationRules(),
        ];
    }
}
