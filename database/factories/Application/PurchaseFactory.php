<?php

namespace Database\Factories\Application;

use App\Enablement\Enums\PolicyProvider;
use App\Enums\Purchases\ValuationMethod;
use App\Enums\Purchases\VendorType;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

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
            'transmission' => $this->faker->randomElement(config('values.transmission')),
            'fuel_type' => $this->faker->randomElement(config('values.fuel_type')),
            'body_type' => $this->faker->randomElement(config('values.body_type')),
            'colour' => $this->faker->randomElement(['Titanium Silver', 'green', 'red']),
            'odometer' => $this->faker->randomDigit(),
            'hours' => $this->faker->randomDigit(),
            'vendor_known' => $this->faker->randomElement(config('values.boolean')),
            'vendor_name' => $this->faker->word(),
            'vendor_contact_name' => $this->faker->name(),
            'vendor_phone' => $this->faker->e164PhoneNumber(),
            'build_date' => $this->faker->date(),
            'compliance_date' => $this->faker->date(),
            'vendor_email' => $this->faker->email(),
            'vendor_type' => $this->faker->randomElement(VendorType::cases())->value,
            'vendor_business' => $this->faker->word(),
            'is_financed' => $this->faker->boolean(80),
        ];
    }

    public function motorVehicle()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Purchase::motorVehicle(),
            'purchase_price' => 88296,
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'trade_in_description' => 'Ford Ranger',
            'payout_amount' => 2000,
            'payout_to' => $this->faker->name(),
            'required_loan_amount' => 63296,
            'description' => $this->faker->sentence(),
            'condition' => 'Used',
            'year_of_manufacture' => '2019',
            'make' => 'TESLA',
            'model' => 'MODEL S',
            'variant' => 'TESLA MODEL S PERFORMANCE MY19 UPDATE 5D SEDAN NOT APPLICABLE 0000 ELEC 1 SP AUTOMATIC',
            'nvic' => '06E719',
            'vendor_known' => 'Yes',
            'vendor_type' => VendorType::Dealer->value,
            'vin' => 'LRWYHCEK4MCR00103',
            'engine_number' => '1029384756',
            'registration_number' => 'AA123Z',
            'registration_state' => 'South Australia',
            'compliance_date' => '2022-06-09',
            'build_date' => '2021-06-20',
            'colour' => 'white',
            'odometer' => 5000,
            'body_type' => 'sedan',
            'purchase_known' => null,
            'fuel_type' => FuelType::Electric->value,
        ]);
    }

    public function heavyVehicle()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Purchase::heavyVehicles(),
            'purchase_price' => 88296,
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'trade_in_description' => 'Truck',
            'payout_amount' => 2000,
            'payout_to' => $this->faker->name(),
            'required_loan_amount' => 63296,
            'description' => $this->faker->sentence(),
            'condition' => 'Used',
            'year_of_manufacture' => '2021',
            'make' => 'TESLA',
            'model' => 'MODEL Y',
            'variant' => 'LONG RANGE MY23 5D WAGON NOT APPLICABLE 0000 ELEC 1 SP AUTOMATIC',
            'nvic' => '0DCN23',
            'vendor_known' => 'Yes',
            'vin' => 'LRWYHCEK4MCR00103',
            'engine_number' => '1029384756',
            'registration_number' => 'AA123Z',
            'registration_state' => 'South Australia',
            'compliance_date' => '2022-06-09',
            'build_date' => '2021-06-20',
            'colour' => 'white',
            'odometer' => 5000,
            'purchase_known' => null,
        ]);
    }

    public function boatTrailered()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Purchase::boatTrailered(),
            'purchase_price' => 88296,
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'trade_in_description' => 'Ford Ranger',
            'payout_amount' => 2000,
            'payout_to' => $this->faker->name(),
            'required_loan_amount' => 63296,
            'description' => $this->faker->sentence(),
            'condition' => 'Used',
            'year_of_manufacture' => '2019',
            'make' => 'BOAT MAKER',
            'model' => 'REALLY GOOD BOAT',
            'variant' => 'X3000',
            'nvic' => '06E719',
            'vendor_known' => 'Yes',
            'vendor_type' => (string) Values\SaleType::dealer(),
            'vin' => 'LRWYHCEK4MCR00103',
            'engine_number' => '1029384756',
            'registration_number' => 'AA123Z',
            'registration_state' => 'South Australia',
            'compliance_date' => '2022-06-09',
            'build_date' => '2021-06-20',
            'colour' => 'white',
            'odometer' => 5000,
            'body_type' => 'sedan',
            'purchase_known' => null,
            'fuel_type' => null,
        ]);
    }

    public function withApplication(?Application $application = null)
    {
        return $this->state(fn () => [
            'application_id' => $application ?: Application::factory(),
        ]);
    }

    public function crane()
    {
        return $this->state([
            'kind_id' => Kinds\Purchase::crane(),
        ]);
    }

    public function primeMover()
    {
        return $this->state([
            'kind_id' => Kinds\Purchase::primeMover(),
        ]);
    }

    public function rigidTruck45t()
    {
        return $this->state([
            'kind_id' => Kinds\Purchase::rigidTruck45t(),
        ]);
    }

    public function lightTrailer()
    {
        return $this->state([
            'kind_id' => Kinds\Purchase::lightTrailer(),
        ]);
    }

    public function agriculturalMachinery()
    {
        return $this->state([
            'kind_id' => Kinds\Purchase::agriculturalMachinery(),
        ]);
    }

    public function computerHardware()
    {
        return $this->state([
            'kind_id' => Kinds\Purchase::computerHardware(),
        ]);
    }

    public function industrialPlant()
    {
        return $this->state([
            'kind_id' => Kinds\Purchase::industrialPlantLathesEtc(),
        ]);
    }

    public function medicalEquipment()
    {
        return $this->state([
            'kind_id' => Kinds\Purchase::medicalEquipment(),
        ]);
    }

    public function officeEquipment()
    {
        return $this->state([
            'kind_id' => Kinds\Purchase::officeEquipmentCopiersEtc(),
        ]);
    }

    public function otherNotListed()
    {
        return $this->state([
            'kind_id' => Kinds\Purchase::otherNotListed(),
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Purchase $purchase) {
            foreach (array_keys(Arr::except($purchase->getAttributes(), ['vendor_contact_name', 'is_financed'])) as $attribute) {
                $purchase->setAttribute($attribute, null);
            }
        });
    }

    public function commercialInvestment(): self
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Purchase::commercialInvestment(),
            'purchase_price' => 750_000,
            'cash_deposit' => 150_000,
            'trade_in_amount' => 0,
            'payout_amount' => 0,
            'required_loan_amount' => 600_000,
            'year_of_manufacture' => null,
            'make' => null,
            'model' => null,
            'variant' => null,
            'vin' => null,
            'hin' => null,
            'serial_number' => null,
            'engine_number' => null,
            'registration_number' => null,
            'registration_state' => null,
            'nvic' => null,
            'odometer' => null,
            'hours' => null,
            'gst_on_property' => 25_000,
            'valuer_name' => 'Property Valuer',
            'valuation_method' => ValuationMethod::LicensedValuation,
            'valuation_amount' => 1_200_000,
            'valuation_date' => '2025-06-25',
        ]);
    }

    public function withAddress(): self
    {
        return $this->afterCreating(function (Purchase $purchase) {
            $purchase->address()->associate(Address::factory()->business()->create());
        });
    }

    public function withPropertyAddress(?Address $address = null): self
    {
        return $this->afterCreating(function (Purchase $purchase) use ($address) {
            $purchase->propertyAddress()->associate($address ?? Address::factory()->business()->create());
            $purchase->save();
        });
    }

    public function insurance()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Purchase::insurance(),
            'purchase_price' => 5000,
            'description' => 'This is test insurance',
            'vendor_name' => PolicyProvider::OnePathGenInsANZ->value,
            'payout_amount' => 0,
            'cash_deposit' => 0,
            'trade_in_amount' => 0,
            'is_financed' => true,
        ]);
    }

    public function warranty()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Purchase::warranty(),
            'purchase_price' => 7000,
            'description' => 'This is test warranty',
            'vendor_name' => PolicyProvider::PresidianDealerWarranty->value,
            'payout_amount' => 0,
            'cash_deposit' => 0,
            'trade_in_amount' => 0,
            'is_financed' => true,
        ]);
    }
}
