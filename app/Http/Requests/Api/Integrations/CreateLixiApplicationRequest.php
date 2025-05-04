<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Integrations;

use App\Rules\ValidLixiPackage;

class CreateLixiApplicationRequest extends ClientGroupFormRequest
{
    public function rules(): array
    {
        return [
            /**
             * A valid Lixi package. Supported versions >= 2.6.35 and <= 2.6.74.
             *
             * @var object
             */
            'data' => [
                'required',
                'array',
                new ValidLixiPackage(),
            ],
        ];
    }
}
