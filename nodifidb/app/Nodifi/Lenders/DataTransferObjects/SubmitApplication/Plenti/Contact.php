<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Models\Application\Person;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;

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
