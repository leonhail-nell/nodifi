<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\AdditionalInformation;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Trustee;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Financial;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Loan;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;
use App\Models\Application\Application;
use App\Models\Application\Person;

final class TrustIndividual extends Commercial
{
    public CommercialEntity $trust;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Trustee[] */
    public array $trustees;

    public static function fromApplication(Application $application): self
    {
        return new self([
            'productTypeId' => $application->loan->lender->financeOne->productType,
            'loan' => Loan::fromLoan($application->loan),
            'financial' => Financial::fromPurchase($application->purchases->first()),
            'security' => Security::fromPurchase($application->purchases->first()),
            'additionalInformation' => AdditionalInformation::fromModel(),
            'trust' => CommercialEntity::fromBusiness($application->primaryBusiness()),
            'trustees' => self::mapTrustee($application),
        ]);
    }

    /**
     * @return \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Trustee[]
     */
    private static function mapTrustee(Application $application)
    {
        return $application->people
            ->filter->isTrustee()
            ->map(fn (Person $person) => Trustee::fromPerson($person))
            ->values()
            ->toArray();
    }
}
