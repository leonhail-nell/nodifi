<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;

final class OtherName extends DataTransferObject
{
    public ?string $firstName;

    public ?string $middleName;

    public ?string $lastName;

    public function toArray(): array
    {
        return array_of_strings(parent::toArray());
    }
}
