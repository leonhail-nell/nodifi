<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses\Expenses;

use App\Data\Data;
use App\Nodifi\Enum\Kinds\Expense;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AccommodationExpenseData extends Data
{
    #[Computed]
    public Money $totalExpenses;

    public function __construct(
        public Money $renterAgent,
        public Money $renterPrivate,
        public Money $boarder,
        public Money $employerProvided,
        public Money $livingWithParents,
    ) {
        $this->totalExpenses = $renterAgent
            ->add($renterPrivate)
            ->add($boarder)
            ->add($employerProvided)
            ->add($livingWithParents);
    }

    public static function fromAccommodationExpenses(?Collection $accommodationExpenses): self
    {
        return new self(
            renterAgent: Money::make($accommodationExpenses?->first->hasKind(Expense::renterAgent())?->payment_amount),
            renterPrivate: Money::make($accommodationExpenses?->first->hasKind(Expense::renterPrivate())?->payment_amount),
            boarder: Money::make($accommodationExpenses?->first->hasKind(Expense::boarder())?->payment_amount),
            employerProvided: Money::make($accommodationExpenses?->first->hasKind(Expense::employerProvided())?->payment_amount),
            livingWithParents: Money::make($accommodationExpenses?->first->hasKind(Expense::livingWithParents())?->payment_amount),
        );
    }
}
