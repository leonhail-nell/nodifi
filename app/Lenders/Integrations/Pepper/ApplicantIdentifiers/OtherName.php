<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\ApplicantIdentifiers;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Models\Application\Person;

final class OtherName extends DataTransferObject
{
    public string $firstName;

    public string $middleName;

    public string $lastName;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'firstName' => $person->other_first_name ?: '',
            'middleName' => $person->other_middle_name ?: '',
            'lastName' => $person->other_last_name ?: '',
        ]);
    }
}
