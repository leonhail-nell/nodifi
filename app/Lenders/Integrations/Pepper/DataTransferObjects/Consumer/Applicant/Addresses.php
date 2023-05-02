<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Addresses\PreviousAddress;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

abstract class Addresses extends DataTransferObject
{
    /**
     * @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Addresses\PreviousAddress[]
     */
    public array $previousAddress;

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Addresses\PreviousAddress[]
     */
    protected static function previousAddresses(Person $person): array
    {
        return $person
            ->occupancies
            ->filter(fn (Occupancy $occupancy) => $occupancy->address && $occupancy->isPrevious())
            ->map(fn (Occupancy $occupancy) => PreviousAddress::fromModel($occupancy))
            ->values()
            ->toArray();
    }
}
