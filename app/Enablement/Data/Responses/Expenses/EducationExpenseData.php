<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses\Expenses;

use App\Data\Data;
use App\Enums\LivingExpenseType;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class EducationExpenseData extends Data
{
    #[Computed]
    public Money $totalExpenses;

    public function __construct(
        public Money $earlyChildhoodEducation,
        public Money $publicSchooling,
        public Money $privateSchooling,
        public Money $higherEducationAndCourses,
    ) {
        $this->totalExpenses = $earlyChildhoodEducation
            ->add($publicSchooling)
            ->add($privateSchooling)
            ->add($higherEducationAndCourses);
    }

    /**
     * @param  Collection<string, \App\Nodifi\Money\Money>  $livingExpenses
     */
    public static function fromLivingExpenses(?Collection $livingExpenses): self
    {
        $getAmount = fn (LivingExpenseType $type) => $livingExpenses?->get($type->value) ?: Money::make(0);

        return new self(
            earlyChildhoodEducation: $getAmount(LivingExpenseType::EarlyChildhoodEducation),
            publicSchooling: $getAmount(LivingExpenseType::PublicSchooling),
            privateSchooling: $getAmount(LivingExpenseType::PrivateSchooling),
            higherEducationAndCourses: $getAmount(LivingExpenseType::HigherEducationAndCourses),
        );
    }
}
