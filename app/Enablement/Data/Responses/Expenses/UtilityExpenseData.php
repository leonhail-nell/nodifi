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
class UtilityExpenseData extends Data
{
    #[Computed]
    public Money $totalExpenses;

    public function __construct(
        public Money $electricity,
        public Money $gas,
        public Money $water,
        public Money $phoneAndInternet,
        public Money $payTvAndStreamingServices,
    ) {
        $this->totalExpenses = $electricity
            ->add($gas)
            ->add($water)
            ->add($phoneAndInternet)
            ->add($payTvAndStreamingServices);
    }

    /**
     * @param  Collection<string, \App\Nodifi\Money\Money>  $livingExpenses
     */
    public static function fromLivingExpenses(?Collection $livingExpenses): self
    {
        $getAmount = fn (LivingExpenseType $type) => $livingExpenses?->get($type->value) ?: Money::make(0);

        return new self(
            electricity: $getAmount(LivingExpenseType::Electricity),
            gas: $getAmount(LivingExpenseType::Gas),
            water: $getAmount(LivingExpenseType::Water),
            phoneAndInternet: $getAmount(LivingExpenseType::PhoneAndInternet),
            payTvAndStreamingServices: $getAmount(LivingExpenseType::PayTvAndStreamingServices),
        );
    }
}
