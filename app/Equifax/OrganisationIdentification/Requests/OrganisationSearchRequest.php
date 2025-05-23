<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Requests;

use App\Equifax\Enums\OrganisationSearchMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class OrganisationSearchRequest extends FormRequest
{
    public function rules()
    {
        $validationRule = match ($this->enum('searchMethod', OrganisationSearchMethod::class)) {
            OrganisationSearchMethod::Abn => 'abn',
            OrganisationSearchMethod::Acn => 'acn',
            default => 'max:72',
        };

        return [
            'searchMethod' => [
                'required',
                Rule::enum(OrganisationSearchMethod::class),
            ],
            'searchValue' => [
                'required',
                'string',
                $validationRule,
            ],
        ];
    }
}
