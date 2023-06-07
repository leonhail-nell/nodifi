<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages;

use App\Http\Requests\Concerns\HasPagination;
use App\Http\Requests\Concerns\HasSorting;
use App\Rules\UserAccessible;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class ListRequest extends FormRequest
{
    use HasPagination;
    use HasSorting;

    public function __construct(private UserAccessible $userAccessible)
    {
    }

    public function rules(): array
    {
        return $this->paginationRules() + $this->sortingRules() + [
            'filter' => [
                'sometimes',
                'nullable',
                'string',
                'max:256',
            ],
            'user' => [
                'sometimes',
                'nullable',
                Rule::exists('users', 'id'),
                $this->userAccessible,
            ],
        ];
    }
}
