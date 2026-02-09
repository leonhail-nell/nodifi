<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Requests;

use App\Crm\Collections\Enum\CollectionListView;
use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Concerns\Sortable;
use App\Http\Requests\Contracts\HasSorting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetCollectionsRequest extends FormRequest implements HasSorting
{
    use Paginatable;
    use Sortable;

    public function rules(): array
    {
        return [
            'view' => [
                'nullable',
                Rule::enum(CollectionListView::class),
            ],
            'filter' => [
                'nullable',
                'string',
            ],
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
            'created_at',
            'updated_at',
        ];
    }
}
