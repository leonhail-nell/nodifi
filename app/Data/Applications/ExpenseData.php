<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Data\MoneyData;
use App\Enums\YesNo;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class ExpenseData extends Data
{
    public function __construct(
        public int $id,
        public ?KindData $kind,
        public ?MoneyData $amount,
        public ?Frequency $frequency,
        public ?FinancialInstitution $financialInstitution,
        public string $otherInstitution,
        public bool $toBePaidOut,
        public MoneyData $amountFinanced,
        public MoneyData $amountOwing,
        #[DataCollectionOf(PersonData::class)]
        public DataCollection $owners,
    ) {
    }

    public static function fromExpense(Expense $expense): ExpenseData
    {
        /** @var \Spatie\LaravelData\DataCollection<\App\Data\Applications\PersonData> */
        $people = PersonData::collection($expense->people);

        return new self(
            $expense->id,
            $expense->kind ? KindData::from($expense->kind) : null,
            MoneyData::from($expense->payment_amount),
            Frequency::tryFrom($expense->payment_frequency),
            FinancialInstitution::tryFrom($expense->financial_institution),
            $expense->other_institution ?: '',
            YesNo::from($expense->to_be_paid_out ?: YesNo::Yes->value)->toBoolean(),
            MoneyData::from($expense->liabilities->sum('amount_financed')),
            MoneyData::from($expense->liabilities->sum('amount_owing')),
            $people,
        );
    }
}
