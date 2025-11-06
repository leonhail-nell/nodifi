<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\PrimaryIndividualApplicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Addresses as BaseAddresses;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Addresses\CurrentAddress;
use App\Models\Application\Person;

final class Addresses extends BaseAddresses
{
    public ?CurrentAddress $currentAddress;

    public static function fromModel(Person $person): self
    {
        return new self([
            'currentAddress' => filled($person->current_occupancy)
                ? CurrentAddress::fromModel($person->current_occupancy)
                : null,
            'previousAddress' => self::previousAddresses($person),
        ]);
    }
}
