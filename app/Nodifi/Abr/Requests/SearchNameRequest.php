<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Requests;

use App\Http\Requests\Concerns\Paginatable;
use Illuminate\Foundation\Http\FormRequest;

class SearchNameRequest extends FormRequest
{
    use Paginatable;

    public function rules(): array
    {
        return [
            'searchTerm' => [
                'nullable',
                'string',
            ],
            'status' => [
                'nullable',
                'string',
            ],
            'state' => [
                'nullable',
                'string',
            ],
            'postcode' => [
                'nullable',
                'string',
            ],
            ...$this->paginationRules(),
        ];
    }
}
