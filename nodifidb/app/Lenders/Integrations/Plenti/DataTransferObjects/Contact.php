<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Person;

class Contact extends PlentiSubmitApplicationRequest
{
    public string $email;

    public string $mobileNumber;

    public static function fromModel(Person $person): self
    {
        return new static([
            'mobileNumber' => $person->mobile_phone,
            'email' => $person->email,
        ]);
    }

    protected static function rules(): array
    {
        return [
            'email' => [
                'email',
            ],
        ];
    }
}
