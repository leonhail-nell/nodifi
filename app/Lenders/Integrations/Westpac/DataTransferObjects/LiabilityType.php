<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class LiabilityType extends DataTransferObject
{
    public string $UniqueID;

    public ?YesNo $clearingFromThisLoan;

    public ?string $conduct;

    public ?string $description;

    public ?Money $existingFinancePayout;

    public ?ExpenseType $expense;

    public ?LoanTermType $fixedRateTerm;

    public ?LoanTermType $interestOnlyTerm;

    public ?InterestRateType $interestRate;

    public ?LenderType $lender;

    public ?Enum\Liability\LiabilityStatus $liabilityStatus;

    public ?Enum\Liability\LiabilityType $liabilityType;

    public ?int $monthsLeft;

    public ?Money $originalAmount;

    public ?OwnershipType $ownership;

    public ?Money $refinanceCosts;

    public ?Money $scheduledBalance;

    public ?LoanTermType $totalLoanTerm;

    public ?Money $unpaidBalance;

    public ?Money $value;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
