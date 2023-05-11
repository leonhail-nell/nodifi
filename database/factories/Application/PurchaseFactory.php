<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

class PurchaseFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'purchase_known' => $this->faker->randomElement(['Yes', 'No']),
            'purchase_price' => $this->faker->randomFloat(),
            'cash_deposit' => $this->faker->randomFloat(),
            'trade_in_amount' => $this->faker->randomFloat(),
            'trade_in_description' => $this->faker->sentence(),
            'payout_amount' => $this->faker->randomFloat(),
            'payout_to' => 'some',
            'required_loan_amount' => $this->faker->randomFloat(),
            'description' => $this->faker->sentence(),
            'condition' => $this->faker->randomElement(config('values.conditions')),
            'year_of_manufacture' => $this->faker->year(),
            'make' => $this->faker->word(),
            'make_code' => $this->faker->word(),
            'model' => $this->faker->word(),
            'model_code' => $this->faker->word(),
            'variant' => $this->faker->word(),
            'variant_code' => $this->faker->word(),
            'vin' => 'LRWYHCEK4MCR00103',
            'hin' => $this->faker->word(),
            'serial_number' => $this->faker->ean13(),
            'engine_number' => $this->faker->ean8(),
            'registration_number' => $this->faker->ean13(),
            'registration_state' => $this->faker->randomElement(config('values.states')),
            'nvic' => $this->faker->ean8(),
            'transmission' => $this->faker->word(),
            'fuel_type' => $this->faker->word(),
            'body_type' => $this->faker->word(),
            'colour' => $this->faker->randomElement(['green', 'red']),
            'odometer' => $this->faker->randomDigit(),
            'hours' => $this->faker->randomDigit(),
            'vendor_known' => $this->faker->randomElement(config('values.boolean')),
            'vendor_name' => $this->faker->word(),
            'vendor_phone' => $this->faker->e164PhoneNumber(),
            'build_date' => $this->faker->date(),
            'compliance_date' => $this->faker->date(),
        ];
    }

    public function motorVehicle()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PurchaseKind::motorVehicle(),
            'purchase_price' => 55000,
            'cash_deposit' => 10000,
            'trade_in_amount' => 5000,
            'trade_in_description' => 'Ford Ranger',
            'payout_amount' => 2000,
            'payout_to' => $this->faker->name(),
            'required_loan_amount' => 42000,
            'description' => $this->faker->sentence(),
            'condition' => 'New',
            'year_of_manufacture' => Date::today()->year,
            'make' => 'HONDA',
            'model' => 'CR-V',
            'variant' => 'VTi (2WD) 5 SEATS',
            'nvic' => '07T421',
            'vendor_known' => 'No',
            'vin' => 'LRWYHCEK4MCR00103',
            'engine_number' => 19192376,
            'registration_number' => 25679724,
            'registration_state' => 'South Australia',
            'compliance_date' => '2022-02-20',
            'colour' => 'red',
            'odometer' => 45000,
        ]);
    }

    public function withApplication(Application $application = null)
    {
        return $this->state(fn () => [
            'application_id' => $application ?: Application::factory(),
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Purchase $purchase) {
            foreach (array_keys($purchase->getAttributes()) as $attribute) {
                $purchase->setAttribute($attribute, null);
            }
        });
    }
}
