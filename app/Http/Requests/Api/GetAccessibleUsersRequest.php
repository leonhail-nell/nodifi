<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use Illuminate\Foundation\Http\FormRequest;

final class GetAccessibleUsersRequest extends FormRequest implements HasPagination
{
    use Paginatable;

    public function rules(): array
    {
        return [
            'filter' => [
                'nullable',
                'sometimes',
                'string',
            ],
            'groupId' => [
                'sometimes',
                'string',
            ],
            'canOwnApplications' => [
                'sometimes',
                'boolean',
            ],
            ...$this->paginationRules(),
        ];
    }
}
