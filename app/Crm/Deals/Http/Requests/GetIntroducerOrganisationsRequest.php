<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Requests;

use App\Http\Requests\Concerns\Paginatable;
use Illuminate\Foundation\Http\FormRequest;

final class GetIntroducerOrganisationsRequest extends FormRequest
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
