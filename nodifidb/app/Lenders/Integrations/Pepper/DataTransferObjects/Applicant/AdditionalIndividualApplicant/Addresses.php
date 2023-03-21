<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Applicant\AdditionalIndividualApplicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Applicant\Addresses as BaseAddresses;
use App\Models\Application\Person;

final class Addresses extends BaseAddresses
{
    public CurrentAddress $currentAddress;

    public static function fromModel(Person $person): self
    {
        return new static([
            'currentAddress' => CurrentAddress::fromModel($person->current_occupancy),
            'previousAddress' => static::previousAddresses($person),
        ]);
    }
}
