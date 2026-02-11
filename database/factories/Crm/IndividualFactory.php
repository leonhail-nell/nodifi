<?php

declare(strict_types=1);

namespace Database\Factories\Crm;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Models\Application\Address;
use App\Models\Application\Group;
use App\User;
use App\Values\AustralianPhoneNumber;
use Faker\Generator;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Crm\Individual>
 */
class IndividualFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'middle_name' => $this->faker->optional()->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->email(),
            'phone' => AustralianPhoneNumber::make($this->faker->numerify('04########')),
            'date_of_birth' => $this->faker->date(),
            'residential_address_id' => Address::factory(),
            'marketing_consent' => false,
            'staying_in_touch' => false,
        ];
    }

    public function ownedBy(?User $owner = null): self
    {
        return $this->state([
            'owning_user_id' => $owner?->id ?: User::factory()->create(),
        ]);
    }

    public function ownedByBrokerGroup(?Group $group = null): self
    {
        return $this->state([
            'owning_broker_group_id' => $group?->id ?: Group::factory()->create(),
        ]);
    }

    public function asSoleTrader(): self
    {
        $company = $this->faker->company();

        return $this->state([
            'is_sole_trader' => true,
            'abn' => $this->faker->numerify('###########'),
            'legal_entity_name' => $company.' Pty Ltd',
            'business_name' => $company,
            'primary_business_location_id' => Address::factory(),
            'website' => $this->faker->url(),
            'abn_registration_date' => $this->faker->date(),
            'gst_registration_date' => $this->faker->date(),
            'business_background' => $this->faker->text(),
        ]);
    }

    public function asIntroducer(): self
    {
        return $this->state([
            'introducer_agreement_type' => $this->faker->randomElement(IntroducerAgreementType::class),
            'introducer_category' => $this->faker->randomElement(IntroducerCategory::class),
            'introducer_primary_email' => $this->faker->email(),
            'introducer_secondary_email' => $this->faker->optional()->email(),
            'introducer_bank_account_name' => $this->faker->name(),
            'introducer_bank_account_bsb' => $this->faker->numerify('###-###'),
            'introducer_bank_account_number' => $this->faker->numerify('#########'),
        ]);
    }

    public function archived(): self
    {
        return $this->state([
            'archived_at' => Date::now(),
        ]);
    }

    public function box(?string $folderId = null): self
    {
        return $this->state([
            'box_folder_id' => filled($folderId) ? $folderId : $this->faker->randomNumber(4, true),
        ]);
    }

    public function withExternalId(?string $externalId = null): self
    {
        return $this->state([
            'external_id' => filled($externalId) ? $externalId : $this->faker->uuid(),
        ]);
    }

    protected function withFaker(): Generator
    {
        return \Faker\Factory::create('en_AU');
    }
}
