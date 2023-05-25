<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class ExistLoanType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\FinancedGoodType $financedGoodType;

    public ?Enum\Agricultural\SubFinancedGoodType $subFinancedGoodType;

    public ?string $otherSubFinancedGood;

    public ?Money $totalAmountFinanced;

    public ?LoanTermType $totalLoanTerm;

    public ?Money $periodPayment;

    public ?LenderType $lender;

    public ?CarbonInterface $startDate;

    public ?Money $residualPayment;

    public ?Enum\ExistLoan\RepaidStatus $repaidStatus;

    public ?CarbonInterface $repaidDate;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
