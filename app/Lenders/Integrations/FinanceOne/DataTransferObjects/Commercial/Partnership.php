<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\AdditionalInformation;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Partner;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Financial;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Loan;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;
use App\Models\Application\Application;
use App\Models\Application\Person;

final class Partnership extends Commercial
{
    public CommercialEntity $commercialEntity;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Partner[] */
    public array $partners;

    public AdditionalInformation $additionalInformation;

    public static function fromApplication(Application $application): self
    {
        return new self([
            'productTypeId' => $application->loan->lender->financeOne->productType,
            'loan' => Loan::fromLoan($application->loan),
            'financial' => Financial::fromPurchase($application->purchases->first()),
            'security' => Security::fromPurchase($application->purchases->first()),
            'commercialEntity' => CommercialEntity::fromBusiness($application->primaryBusiness()),
            'partners' => self::mapPartners($application),
            'additionalInformation' => AdditionalInformation::fromModel(),
        ]);
    }

    /**
     * @return \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Partner[]
     */
    private static function mapPartners(Application $application)
    {
        return $application->people
            ->filter->isPartnership()
            ->map(fn (Person $person) => Partner::fromPerson($person))
            ->values()
            ->toArray();
    }
}
