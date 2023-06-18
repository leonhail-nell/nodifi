<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\CreditFacilities;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\General;
use App\Models\Application\Business;
use App\Models\Application\Liability as NodifiLiability;
use Spatie\DataTransferObject\DataTransferObject;

final class Liability extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\General[] */
    public array $general;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\CreditFacilities[] */
    public array $creditFacilities;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'general' => self::mapGeneral($business),
            'creditFacilities' => self::mapCreditFacilities($business),
        ]);
    }

    private static function mapGeneral(Business $business): array
    {
        return $business
            ->liabilities
            ->reject->isCardsCredit()
            ->map(fn (NodifiLiability $liability) => General::fromLiability($liability))
            ->values()
            ->toArray();
    }

    private static function mapCreditFacilities(Business $business): array
    {
        return $business
            ->liabilities
            ->filter->isCardsCredit()
            ->map(fn (NodifiLiability $liability) => CreditFacilities::fromLiability($liability))
            ->values()
            ->toArray();
    }
}
