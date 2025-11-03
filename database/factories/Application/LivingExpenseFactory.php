<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Enums\LivingExpenseType;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Database\Eloquent\Factories\Factory;

class LivingExpenseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(LivingExpenseType::cases()),
            'amount' => $this->faker->randomFloat(2, 0, 10000),
            'frequency' => Frequency::from(
                $this->faker->randomElement(Frequency::toValues())
            ),
        ];
    }

    public function withExpense($attributes = [])
    {
        return $this->state([
            'expense_id' => Expense::factory()->create($attributes)->id,
        ]);
    }

    public function quarterlyElectricity(): self
    {
        return $this->state([
            'type' => LivingExpenseType::Electricity,
            'amount' => 356.82,
            'frequency' => Frequency::quarterly(),
        ]);
    }

    public function electricity(): self
    {
        return $this->state([
            'type' => LivingExpenseType::Electricity,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function water(): self
    {
        return $this->state([
            'type' => LivingExpenseType::Water,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function gas(): self
    {
        return $this->state([
            'type' => LivingExpenseType::Gas,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function gambling(): self
    {
        return $this->state([
            'type' => LivingExpenseType::Gambling,
            'amount' => 500.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function groceriesFoodAndAlcohol(): self
    {
        return $this->state([
            'type' => LivingExpenseType::GroceriesFoodAndAlcohol,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function motorVehicleMaintenance(): self
    {
        return $this->state([
            'type' => LivingExpenseType::MotorVehicleMaintenance,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function recreationAndEntertainment(): self
    {
        return $this->state([
            'type' => LivingExpenseType::RecreationAndEntertainment,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function phoneAndInternet(): self
    {
        return $this->state([
            'type' => LivingExpenseType::PhoneAndInternet,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function earlyChildhoodEducation(): self
    {
        return $this->state([
            'type' => LivingExpenseType::EarlyChildhoodEducation,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function familyMaintenance(): self
    {
        return $this->state([
            'type' => LivingExpenseType::FamilyMaintenance,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function homeAndContentsInsurance(): self
    {
        return $this->state([
            'type' => LivingExpenseType::HomeAndContentsInsurance,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function publicSchooling(): self
    {
        return $this->state([
            'type' => LivingExpenseType::PublicSchooling,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function otherGeneralLiving(): self
    {
        return $this->state([
            'type' => LivingExpenseType::OtherGeneralLiving,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function ownerOccupiedPropertyMaintenance(): self
    {
        return $this->state([
            'type' => LivingExpenseType::OwnerOccupiedPropertyMaintenance,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function investmentPropertyMaintenance(): self
    {
        return $this->state([
            'type' => LivingExpenseType::InvestmentPropertyMaintenance,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }

    public function otherVehicleInsurance(): self
    {
        return $this->state([
            'type' => LivingExpenseType::OtherVehicleInsurance,
            'amount' => 100.00,
            'frequency' => Frequency::monthly(),
        ]);
    }
}
