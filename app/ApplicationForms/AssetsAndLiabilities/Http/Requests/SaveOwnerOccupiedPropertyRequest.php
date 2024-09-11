<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class SaveOwnerOccupiedPropertyRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'value' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'ownedOutright' => [
                'nullable',
                'boolean',
            ],
            'liabilities' => [
                'present',
                'array',
                'max:50',
            ],
            ...Ruleset::assignedTo(
                application: $this->route('application'),
                kind: $this->input('assignedToKind')
            ),
            ...Ruleset::address('address.'),
            ...Ruleset::liability(
                prefix: 'liabilities.*.',
                application: $this->route('application')
            ),
        ];
    }
}
