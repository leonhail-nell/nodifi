<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Data\MoneyData;
use App\Enums\YesNo;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ExpenseData extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        public string $id,
        public ?KindData $kind,
        public ?MoneyData $amount,
        public ?Frequency $frequency,
        public ?FinancialInstitution $financialInstitution,
        public string $otherInstitution,
        public bool $toBePaidOut,
        public MoneyData $amountFinanced,
        public MoneyData $amountOwing,
    ) {}

    public static function fromExpense(Expense $expense): ExpenseData
    {
        $liabilities = $expense->liabilities()->get();

        return new self(
            $expense->id,
            KindData::tryFrom($expense->kind),
            MoneyData::from($expense->payment_amount),
            Frequency::tryFrom($expense->payment_frequency),
            FinancialInstitution::tryFrom($expense->financial_institution),
            $expense->other_institution ?: '',
            YesNo::from($expense->to_be_paid_out ?: YesNo::Yes->value)->toBoolean(),
            MoneyData::from($liabilities->sum('amount_financed')),
            MoneyData::from($liabilities->sum('amount_owing')),
        );
    }
}
