<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Crm\Enums\ListViewOption;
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
                'sometimes',
                'nullable',
                Rule::enum(ListViewOption::class),
            ],
            'filter' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'createdFrom' => [
                'sometimes',
                'nullable',
                'date',
            ],
            'createdTo' => [
                'sometimes',
                'nullable',
                'date',
            ],
            'showArchived' => [
                'sometimes',
                'nullable',
                'boolean',
            ],
            'showOnlySoleTraders' => [
                'sometimes',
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
