<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Concerns\Sortable;
use App\Http\Requests\Contracts\HasPagination;
use App\Http\Requests\Contracts\HasSorting;
use Illuminate\Foundation\Http\FormRequest;

class GetIndividualApplicationsRequest extends FormRequest implements HasPagination, HasSorting
{
    use Paginatable;
    use Sortable;

    public function rules(): array
    {
        return [
            'filter' => [
                'sometimes',
                'nullable',
                'string',
            ],
            ...$this->paginationRules(),
            ...$this->sortingRules(),
        ];
    }

    protected function sortFields(): array
    {
        return [
            'description',
            'updated_at',
            'applicant',
            'status',
            'lender',
        ];
    }
}
