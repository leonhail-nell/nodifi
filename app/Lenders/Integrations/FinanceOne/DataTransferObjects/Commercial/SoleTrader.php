<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\AdditionalInformation;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\SoleTrader as EntitiesSoleTrader;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Financial;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\HouseholdExpenses;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Loan;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;
use App\Models\Application\Application;

final class SoleTrader extends Commercial
{
    public EntitiesSoleTrader $soleTrader;

    public HouseholdExpenses $householdExpenses;

    public static function fromApplication(Application $application): self
    {
        return new self([
            'productTypeId' => $application->loan->lender->financeOne->productType,
            'loan' => Loan::fromLoan($application->loan),
            'financial' => Financial::fromPurchase($application->purchases->first()),
            'security' => Security::fromPurchase($application->purchases->first()),
            'householdExpenses' => HouseholdExpenses::fromApplication($application),
            'additionalInformation' => AdditionalInformation::fromModel(),
            'soleTrader' => EntitiesSoleTrader::fromPerson($application->primaryApplicant()),
        ]);
    }
}
