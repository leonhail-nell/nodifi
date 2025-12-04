<?php

declare(strict_types=1);

namespace Database\Factories\Crm;

use App\Crm\Enum\IntroducerAgreementType;
use App\Crm\Enum\IntroducerCategory;
use App\Enums\TrustType;
use App\Models\Application\Group;
use App\Nodifi\Enum\Kinds\Business;
use App\Values\AustralianPhoneNumber;
use Faker\Generator;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Crm\Organisation>
 */
class OrganisationFactory extends Factory
{
    public function definition(): array
    {
        $company = $this->faker->company();

        return [
            'kind_id' => $this->faker->randomElement([
                Business::company(),
                Business::partnership(),
                Business::trust(),
            ]),
            'trust_type' => $this->faker->randomElement(TrustType::cases()),
            'legal_name' => $company.' '.$this->faker->companySuffix(),
            'business_name' => $company,
            'abn_registration_date' => $this->faker->date(),
            'gst_registration_date' => $this->faker->date(),
            'business_background' => $this->faker->sentence(),
            'phone' => AustralianPhoneNumber::make($this->faker->numerify('04########')),
            'website' => $this->faker->url(),
            'abn' => $this->faker->numerify('###########'),
            'acn' => $this->faker->optional()->numerify('#########'),
            'introducer_bank_account_name' => $this->faker->name(),
            'introducer_bank_account_number' => $this->faker->numerify('#########'),
            'introducer_bank_account_bsb' => $this->faker->numerify('######'),
            'introducer_primary_email' => $this->faker->email(),
            'introducer_secondary_email' => $this->faker->email(),
            'introducer_agreement_type' => $this->faker->randomElement(IntroducerAgreementType::class),
            'introducer_category' => $this->faker->randomElement(IntroducerCategory::class),
            'introducer_other_category' => $this->faker->sentence(),
        ];
    }

    public function ownedByBrokerGroup(?Group $group = null): self
    {
        return $this->state([
            'owning_broker_group_id' => $group?->id ?: Group::factory()->create(),
        ]);
    }

    public function company(): self
    {
        return $this->state([
            'kind_id' => Business::company(),
        ]);
    }

    public function partnership(): self
    {
        return $this->state([
            'kind_id' => Business::partnership(),
        ]);
    }

    public function trust(): self
    {
        return $this->state([
            'kind_id' => Business::trust(),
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

    protected function withFaker(): Generator
    {
        return \Faker\Factory::create('en_AU');
    }
}
