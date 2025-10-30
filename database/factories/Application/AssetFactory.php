<?php

namespace Database\Factories\Application;

use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Asset as AssetKind;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

class AssetFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'asset_description' => $this->faker->text(100),
            'asset_value' => $this->faker->randomFloat(),
            'bank_account_name' => $this->faker->name(),
            'bank_account_number' => $this->faker->bankAccountNumber(),
            'bsb_number' => $this->faker->bankAccountNumber(),
            'being_refinanced' => $this->faker->randomElement(config('values.boolean')),
            'being_sold_traded' => $this->faker->randomElement(config('values.boolean')),
            'covered_by_insurance' => $this->faker->randomElement(config('values.boolean')),
            'description_other' => $this->faker->text(100),
            'financial_institution' => 'Westpac',
            'make' => $this->faker->monthName(),
            'model' => $this->faker->year(),
            'other_institution' => $this->faker->name(),
            'year_of_manufacture' => $this->faker->year(),
        ];
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function withPerson(?Person $person = null)
    {
        return $this->afterCreating(fn ($model) => $model->people()->save($person ?: Person::factory()->create()));
    }

    public function investmentProperty()
    {
        return $this->state(fn () => [
            'kind_id' => (string) AssetKind::investmentProperty(),
            'asset_value' => 123456,
        ]);
    }

    public function personalAccount()
    {
        return $this->state(fn () => [
            'kind_id' => (string) AssetKind::personalAccount(),
            'asset_value' => 54321,
        ]);
    }

    public function businessAccount()
    {
        return $this->state(fn () => [
            'kind_id' => (string) AssetKind::businessAccount(),
            'asset_value' => 54321,
        ]);
    }

    public function ownerOccupied()
    {
        return $this->state(fn () => [
            'kind_id' => (string) AssetKind::ownerOccupied(),
            'asset_value' => 4321,
        ]);
    }

    public function bus()
    {
        return $this->state(fn () => [
            'kind_id' => (string) AssetKind::bus(),
            'asset_value' => 50000,
        ]);
    }

    public function vehicleMotor()
    {
        return $this->state(fn () => [
            'kind_id' => (string) AssetKind::motorVehicle(),
            'asset_value' => 45000,
            'year_of_manufacture' => 2020,
            'make' => 'Toyota',
            'model' => 'G Type',
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Asset $asset) {
            foreach (array_keys($asset->getAttributes()) as $attribute) {
                $asset->setAttribute($attribute, null);
            }
        });
    }

    public function ownerOccupiedPropertyWithFinancials()
    {
        return $this
            ->state([
                'kind_id' => (string) Kinds\Asset::ownerOccupied(),
                'asset_value' => 450_000,
            ])
            ->afterCreating(function (Asset $asset) {
                FinancialObject::from($asset)
                    ->addLiability(
                        liability: Liability::factory()->create([
                            'kind_id' => (string) Kinds\Liability::mortgageOwnerOccupied(),
                            'amount_owing' => 400_000,
                            'amount_financed' => 420_000,
                            'financial_institution' => (string) FinancialInstitution::other(),
                            'other_institution' => 'Bank of Haydn',
                            'to_be_paid_out' => YesNo::No->value,
                        ]),
                        attachedExpense: Expense::factory()->create([
                            'kind_id' => (string) Kinds\Expense::mortgageOwnerOccupied(),
                            'payment_amount' => 2_412,
                            'payment_frequency' => (string) Frequency::monthly(),
                        ]),
                    )
                    ->addLiability(
                        liability: Liability::factory()->create([
                            'kind_id' => (string) Kinds\Liability::mortgageOwnerOccupied(),
                            'amount_owing' => 47_456,
                            'amount_financed' => 50_000,
                            'financial_institution' => (string) FinancialInstitution::CBA(),
                            'other_institution' => null,
                            'to_be_paid_out' => YesNo::Yes->value,
                        ]),
                        attachedExpense: Expense::factory()->create([
                            'kind_id' => (string) Kinds\Expense::mortgageOwnerOccupied(),
                            'payment_amount' => 230,
                            'payment_frequency' => (string) Frequency::monthly(),
                        ]),
                    )
                    ->attachAddress(Address::factory()->business()->create())
                    ->attachParties([
                        Person::factory()->create([
                            'first_name' => 'John',
                            'last_name' => 'Smith',
                        ]),
                        Person::factory()->create([
                            'first_name' => 'Jane',
                            'last_name' => 'Smith',
                        ]),
                    ]);
            });
    }

    public function investmentPropertyWithFinancials(Application $application)
    {
        return $this
            ->state([
                'kind_id' => (string) Kinds\Asset::investmentProperty(),
                'asset_value' => 450_000,
            ])
            ->afterCreating(function (Asset $asset) use ($application) {
                FinancialObject::from($asset)
                    ->addIncome(
                        Income::factory()->rental()->create([
                            'start_date' => Date::parse('2020-06-1'),
                            'investment_income' => 400,
                            'income_period' => (string) Frequency::weekly(),
                            'primary_income_split' => 40,
                        ])
                    )
                    ->addLiability(
                        liability: Liability::factory()->create([
                            'kind_id' => (string) Kinds\Liability::mortgageInvestment(),
                            'amount_owing' => 400_000,
                            'amount_financed' => 420_000,
                            'financial_institution' => (string) FinancialInstitution::other(),
                            'other_institution' => 'Bank of Haydn',
                            'to_be_paid_out' => YesNo::No->value,
                        ]),
                        attachedExpense: Expense::factory()->create([
                            'kind_id' => (string) Kinds\Expense::mortgageInvestment(),
                            'payment_amount' => 2_412,
                            'payment_frequency' => (string) Frequency::monthly(),
                        ]),
                    )
                    ->addLiability(
                        liability: Liability::factory()->create([
                            'kind_id' => (string) Kinds\Liability::lineOfCreditSecured(),
                            'amount_owing' => 47_456,
                            'amount_financed' => 50_000,
                            'financial_institution' => (string) FinancialInstitution::CBA(),
                            'other_institution' => null,
                            'to_be_paid_out' => YesNo::Yes->value,
                        ]),
                        attachedExpense: Expense::factory()->create([
                            'kind_id' => (string) Kinds\Expense::lineOfCreditSecured(),
                            'payment_amount' => 230,
                            'payment_frequency' => (string) Frequency::monthly(),
                        ]),
                    )
                    ->attachAddress(Address::factory()
                        ->for($application)
                        ->business()
                        ->create()
                    )
                    ->attachParties([
                        Person::factory()->for($application)->primaryPerson()->create([
                            'first_name' => 'John',
                            'last_name' => 'Smith',
                        ]),
                        Person::factory()->for($application)->nonPrimaryApplicant()->create([
                            'first_name' => 'Jane',
                            'last_name' => 'Smith',
                        ]),
                    ])
                    ->attachApplication($application);
            });
    }
}
