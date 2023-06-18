<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\CreditFacilities;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\General;
use App\Models\Application\Liability as NodifiLiability;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class Liability extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\General[] */
    public array $general;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\CreditFacilities[] */
    public array $creditFacilities;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'general' => self::mapGeneral($person),
            'creditFacilities' => self::mapCreditFacilities($person),
        ]);
    }

    private static function mapGeneral(Person $person): array
    {
        return $person
            ->liabilities
            ->reject->isCardsCredit()
            ->map(fn (NodifiLiability $liability) => General::fromLiability($liability))
            ->values()
            ->toArray();
    }

    private static function mapCreditFacilities(Person $person): array
    {
        return $person
            ->liabilities
            ->filter->isCardsCredit()
            ->map(fn (NodifiLiability $liability) => CreditFacilities::fromLiability($liability))
            ->values()
            ->toArray();
    }
}
