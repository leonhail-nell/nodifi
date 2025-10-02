<?php

declare(strict_types=1);

namespace App\Insights\Http\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use Illuminate\Foundation\Http\FormRequest;

final class GetInteractionsRequest extends FormRequest implements HasPagination
{
    use Paginatable;

    public function rules(): array
    {
        return [
            ...$this->paginationRules(),
            'filter' => [
                'sometimes',
                'string',
            ],
        ];
    }
}
