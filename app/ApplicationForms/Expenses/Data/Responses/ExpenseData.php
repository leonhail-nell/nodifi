<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\ApplicationForms\Data\Responses\PersonData;
use App\Data\Data;
use App\Data\KindData;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ExpenseData extends Data
{
    public function __construct(
        public string $id,
        public KindData $kind,
        public ?AddressData $address,
        #[DataCollectionOf(PersonData::class)]
        public DataCollection $assignedPeople,
        public string $owner,
        public Money $amount,
        public ?Frequency $frequency,
        public Money $monthlyAmount,
    ) {}

    public static function fromExpense(Expense $expense): self
    {
        return new static(
            id: $expense->id,
            kind: KindData::fromKind($expense->kind),
            address: AddressData::tryFrom($expense->address),
            owner: $expense->people->map->display_name->join(' and '),
            assignedPeople: PersonData::collect($expense->people, DataCollection::class),
            amount: Money::make($expense->payment_amount ?: 0),
            frequency: Frequency::whenFilled($expense->payment_frequency),
            monthlyAmount: $expense->monthly_amount
        );
    }
}
