<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Requests;

use App\Http\Requests\Concerns\Paginatable;
use Illuminate\Foundation\Http\FormRequest;

class SearchIndividualsRequest extends FormRequest
{
    use Paginatable;

    public function rules(): array
    {
        return [
            'filter' => [
                'nullable',
                'string',
            ],
            ...$this->paginationRules(),
        ];
    }
}
