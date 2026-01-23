<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Applications;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use Illuminate\Foundation\Http\FormRequest;

final class GetAvailableOwnersRequest extends FormRequest implements HasPagination
{
    use Paginatable;

    public function rules(): array
    {
        return [
            'filter' => [
                'sometimes',
                'string',
            ],
            ...$this->paginationRules(),
        ];
    }
}
