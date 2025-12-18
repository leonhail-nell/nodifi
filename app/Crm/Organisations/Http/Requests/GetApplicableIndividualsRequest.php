<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Http\Requests\Concerns\Paginatable;
use Illuminate\Foundation\Http\FormRequest;

class GetApplicableIndividualsRequest extends FormRequest
{
    use Paginatable;

    public function rules()
    {
        return [
            'firstName' => [
                'nullable',
                'string',
            ],
            'lastName' => [
                'nullable',
                'string',
            ],
            'phone' => [
                'nullable',
                'string',
            ],
            'email' => [
                'nullable',
                'string',
            ],
            ...$this->paginationRules(),
        ];
    }
}
