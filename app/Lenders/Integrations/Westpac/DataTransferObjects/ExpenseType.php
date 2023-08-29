<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;

final class ExpenseType extends DataTransferObject
{
    public ?string $description;

    public ?string $expenseType;

    public ?LenderType $lender;

    public ?OwnershipType $ownership;

    public ?Enum\PaymentPeriod\PeriodUnit $periodUnit;

    public ?Money $value;

    public static function fromExpense(Expense $expense): static
    {
        return new self([
            'UniqueID' => ModelStore::remember($expense),
            'expenseType' => $expense->expense_kind?->label,
            'lender' => LenderType::fromExpense($expense),
            'ownership' => OwnershipType::fromOwnership(
                $expense->people->merge($expense->businesses)
            ),
            'periodUnit' => Enum\PaymentPeriod\PeriodUnit::Monthly,
            'value' => Money::make(NormalisePaymentFrequency::make(
                Frequency::from($expense->payment_frequency),
                $expense->payment_amount
            )->toMonthly()),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
