<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Crm\Individuals\Enum\IndividualListView;
use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Concerns\Sortable;
use App\Http\Requests\Contracts\HasPagination;
use App\Http\Requests\Contracts\HasSorting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetIndividualsRequest extends FormRequest implements HasPagination, HasSorting
{
    use Paginatable;
    use Sortable;

    public function rules(): array
    {
        return [
            'view' => [
                'nullable',
                Rule::enum(IndividualListView::class),
            ],
            'filter' => [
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
            ...$this->sortingRules(),
        ];
    }

    protected function sortFields(): array
    {
        return [
            'name',
            'email',
            'phone',
            'created_at',
            'updated_at',
            'archived_at',
        ];
    }
}
