<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Requests;

use App\Http\Requests\Concerns\Paginatable;
use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    use Paginatable;

    public function rules(): array
    {
        return [
            'search' => [
                'nullable',
                'string',
            ],
            ...$this->paginationRules(),
        ];
    }
}
