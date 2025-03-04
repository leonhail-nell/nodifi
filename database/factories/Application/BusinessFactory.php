<?php

namespace Database\Factories\Application;

use App\Enums\TrustType;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use Illuminate\Database\Eloquent\Factories\Factory;

class BusinessFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'business_legal_name' => $this->faker->name(),
            'abn_number' => '85661663681',
            'acn_number' => $this->faker->randomElement([
                '000000019',
                '000250000',
                '000500005',
                '000750005',
                '001000004',
                '001250004',
                '001500009',
                '001749999',
                '001999999',
                '002249998',
            ]),
            'business_phone_number' => $this->faker->phoneNumber(),
            'registered_business_name' => $this->faker->name(),
            'nature_of_business' => $this->faker->name(),
            'date_registered_abn' => $this->faker->date(),
            'date_registered_gst' => $this->faker->date(),
            'gst_registered' => $this->faker->randomElement(config('values.boolean')),
            'deposit_available' => $this->faker->randomElement(config('values.boolean')),
            'last_tax_return_available' => $this->faker->randomElement(config('values.boolean')),
            'cash_flow_forecast_available' => $this->faker->randomElement(config('values.boolean')),
        ];
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function primaryCompanyBusiness()
    {
        return $this->state(fn () => [
            'kind_id' => (string) BusinessKind::company(),
            'business_legal_name' => $this->faker->company(),
        ])->afterCreating(function (Business $business) {
            $business->parentParts()->save(
                Part::factory()->create([
                    'priority' => 1,
                    'kind_id' => (string) PartKind::applicant(),
                ])
            );
        });
    }

    public function companyTrustee()
    {
        return $this->state(fn () => [
            'kind_id' => (string) BusinessKind::company(),
            'business_legal_name' => 'Vandelay Industries',
        ]);
    }

    public function companyPartner()
    {
        return $this->state(fn () => [
            'kind_id' => (string) BusinessKind::partnership(),
            'business_legal_name' => 'Partner Industries',
        ]);
    }

    public function commercialCompany()
    {
        return $this->state(fn () => [
            'kind_id' => (string) BusinessKind::company(),
        ]);
    }

    public function withAddress()
    {
        return $this->afterCreating(
            fn (Business $business) => $business->addresses()->save(Address::factory()->create())
        );
    }

    public function trust()
    {
        return $this->state(fn () => [
            'kind_id' => (string) BusinessKind::trust(),
        ]);
    }

    public function lmgaf()
    {
        return $this->state(fn () => [
            'abn_number' => '89105230019',
            'acn_number' => '105230019',
            'nature_of_business' => 'Financial aggregation services',
            'lender' => [
                'pepper' => [
                    'industry' => (string) IndustryType::financialAndInsuranceServices(),
                ],
            ],
        ]);
    }

    public function withTrustType(?TrustType $trustType = TrustType::TrustOther)
    {
        return $this->state(fn () => [
            'trust_type' => $trustType,
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Business $business) {
            foreach (array_keys($business->getAttributes()) as $attribute) {
                $business->setAttribute($attribute, null);
            }
        });
    }
}
