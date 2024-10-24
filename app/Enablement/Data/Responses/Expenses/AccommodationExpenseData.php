<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses\Expenses;

use App\ApplicationForms\Expenses\Concerns\FiltersExpenses;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AccommodationExpenseData extends Data
{
    use FiltersExpenses;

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
            renterAgent: Money::make($accommodationExpenses?->filter(fn ($expense) => self::isRenterAgentExpense($expense))->first()?->payment_amount),
            renterPrivate: Money::make($accommodationExpenses?->filter(fn ($expense) => self::isRenterPrivateExpense($expense))->first()?->payment_amount),
            boarder: Money::make($accommodationExpenses?->filter(fn ($expense) => self::isBoarderExpense($expense))->first()?->payment_amount),
            employerProvided: Money::make($accommodationExpenses?->filter(fn ($expense) => self::isEmployerProvidedExpense($expense))->first()?->payment_amount),
            livingWithParents: Money::make($accommodationExpenses?->filter(fn ($expense) => self::isLivingWithParentsExpense($expense))->first()?->payment_amount),
        );
    }
}
