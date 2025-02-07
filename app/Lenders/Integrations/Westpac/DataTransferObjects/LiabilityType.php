<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;

final class LiabilityType extends DataTransferObject
{
    public ?YesNo $clearingFromThisLoan;

    public ?string $conduct;

    public ?string $description;

    public ?Money $existingFinancePayout;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\ExpenseType[]|null */
    public ?array $expense;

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

    public static function fromLiability(Liability $liability): static
    {
        return new self([
            'UniqueID' => ModelStore::remember($liability),
            'clearingFromThisLoan' => YesNo::fromBooleanValue($liability->to_be_paid_out),
            'description' => $liability->liability_description,
            'lender' => LenderType::fromLiability($liability),
            'liabilityType' => Enum\Liability\LiabilityType::fromNodifi($liability->kind_id),
            'liabilityStatus' => Enum\Liability\LiabilityStatus::Ongoing,
            'unpaidBalance' => Money::make($liability->amount_owing),
            'value' => Money::make(
                $liability->isCreditCard() ? $liability->credit_limit : $liability->amount_financed,
            ),
            'expense' => $liability
                ->expenses
                ->reject(self::isExpenseEmpty(...))
                ->map(fn (Expense $expense) => ExpenseType::fromExpense($expense))
                ->values()
                ->all(),
            'ownership' => OwnershipType::fromLiability($liability),
        ]);
    }

    private static function isExpenseEmpty(Expense $expense): bool
    {
        return is_null($expense->expense_kind)
            || is_null($expense->payment_frequency)
            || is_null($expense->payment_amount);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
