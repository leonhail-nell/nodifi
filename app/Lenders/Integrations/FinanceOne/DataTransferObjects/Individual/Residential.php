<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential\Current;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential\Postal;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential\Previous;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class Residential extends DataTransferObject
{
    public Current $current;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential\Previous[] */
    public array $previous;

    public Postal $postal;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'current' => Current::fromOccupancy($person->current_occupancy),
            'previous' => self::previousAddresses($person),
            'postal' => Postal::fromModel(),

        ]);
    }

    private static function previousAddresses(Person $person): array
    {
        return $person
            ->occupancies
            ->filter(fn (Occupancy $occupancy) => $occupancy->address && $occupancy->isPrevious())
            ->map(fn (Occupancy $occupancy) => Previous::fromOccupancy($occupancy))
            ->values()
            ->toArray();
    }
}
