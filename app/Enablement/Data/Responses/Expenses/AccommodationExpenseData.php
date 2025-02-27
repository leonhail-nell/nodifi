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
            renterAgent: Money::make(0)->add(
                ...$accommodationExpenses?->filter->hasKind(Expense::renterAgent())?->pluck('monthly_amount') ?: []
            ),
            renterPrivate: Money::make(0)->add(
                ...$accommodationExpenses?->filter->hasKind(Expense::renterPrivate())?->pluck('monthly_amount') ?: []
            ),
            boarder: Money::make(0)->add(
                ...$accommodationExpenses?->filter->hasKind(Expense::boarder())?->pluck('monthly_amount') ?: []
            ),
            employerProvided: Money::make(0)->add(
                ...$accommodationExpenses?->filter->hasKind(Expense::employerProvided())?->pluck('monthly_amount') ?: []
            ),
            livingWithParents: Money::make(0)->add(
                ...$accommodationExpenses?->filter->hasKind(Expense::livingWithParents())?->pluck('monthly_amount') ?: []
            ),
        );
    }
}
