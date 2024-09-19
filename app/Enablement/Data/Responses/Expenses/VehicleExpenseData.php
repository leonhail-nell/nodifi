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
class VehicleExpenseData extends Data
{
    #[Computed]
    public Money $totalExpenses;

    public function __construct(
        public Money $motorVehicleRegistration,
        public Money $motorVehicleMaintenance,
        public Money $motorVehicleFuel,
        public Money $otherVehicleRegistration,
        public Money $otherVehicleMaintenance,
        public Money $otherVehicleFuel,
    ) {
        $this->totalExpenses = $motorVehicleRegistration
            ->add($motorVehicleMaintenance)
            ->add($motorVehicleFuel)
            ->add($otherVehicleRegistration)
            ->add($otherVehicleMaintenance)
            ->add($otherVehicleFuel);
    }

    /**
     * @param  Collection<string, \App\Nodifi\Money\Money>  $livingExpenses
     */
    public static function fromLivingExpenses(?Collection $livingExpenses): self
    {
        $getAmount = fn (LivingExpenseType $type) => $livingExpenses?->get($type->value) ?: Money::make(0);

        return new self(
            motorVehicleRegistration: $getAmount(LivingExpenseType::MotorVehicleRegistration),
            motorVehicleMaintenance: $getAmount(LivingExpenseType::MotorVehicleMaintenance),
            motorVehicleFuel: $getAmount(LivingExpenseType::MotorVehicleFuel),
            otherVehicleRegistration: $getAmount(LivingExpenseType::OtherVehicleRegistration),
            otherVehicleMaintenance: $getAmount(LivingExpenseType::OtherVehicleMaintenance),
            otherVehicleFuel: $getAmount(LivingExpenseType::OtherVehicleFuel),
        );
    }
}
