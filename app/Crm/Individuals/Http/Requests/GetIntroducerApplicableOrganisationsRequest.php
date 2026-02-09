<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Http\Requests\Concerns\Paginatable;
use Illuminate\Foundation\Http\FormRequest;

class GetIntroducerApplicableOrganisationsRequest extends FormRequest
{
    use Paginatable;

    public function rules()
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
