<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\AdditionalInformation;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Director;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Financial;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Loan;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;
use App\Models\Application\Application;
use App\Models\Application\Person;

final class Company extends Commercial
{
    public CommercialEntity $company;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Director[] */
    public array $directors;

    public static function fromApplication(Application $application): self
    {
        return new self([
            'productTypeId' => $application->loan->lender->financeOne->productType,
            'loan' => Loan::fromLoan($application->loan),
            'financial' => Financial::fromPurchase($application->purchases->first()),
            'security' => Security::fromPurchase($application->purchases->first()),
            'additionalInformation' => AdditionalInformation::fromModel(),
            'company' => CommercialEntity::fromBusiness($application->primaryBusiness()),
            'directors' => self::mapDirectors($application),
        ]);
    }

    /**
     * @return \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Director[]
     */
    private static function mapDirectors(Application $application)
    {
        return $application->people
            ->filter->isDirector()
            ->map(fn (Person $person) => Director::fromPerson($person))
            ->values()
            ->toArray();
    }
}
