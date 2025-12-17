<?php

declare(strict_types=1);

namespace Database\Factories\Crm;

use App\Crm\Enum\IntroducerAgreementType;
use App\Crm\Enum\IntroducerCategory;
use App\Enums\TrustType;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Business;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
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

    public function wineBrothers(?Group $group = null): self
    {
        return $this
            ->state([
                'owning_broker_group_id' => $group?->id ?: Group::factory()->create(),
                'legal_name' => 'Wine Brothers Pty Ltd',
                'business_name' => 'Wine Brothers',
                'kind_id' => Business::partnership(),
                'abn' => '12345678901',
                'acn' => null,
            ])
            ->afterCreating(function (Organisation $wineBrothers) {
                $wineBrothersTrust = Organisation::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'legal_name' => 'Wine Brothers Trust Pty Ltd',
                        'business_name' => 'Wine Brothers Trust',
                        'kind_id' => Business::trust(),
                        'trust_type' => TrustType::UnitTrust,
                        'abn' => '12345678902',
                        'acn' => null,
                    ]);

                $grapesCo = Organisation::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'legal_name' => 'Grapes Co. Pty Ltd',
                        'business_name' => 'Grapes Co.',
                        'kind_id' => Business::company(),
                        'abn' => '12345678903',
                        'acn' => '345678901',
                    ]);

                $grapesPtyLtd = Organisation::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'legal_name' => 'Grapes Pty Ltd',
                        'business_name' => 'Grapes Pty Ltd',
                        'kind_id' => Business::trust(),
                        'trust_type' => TrustType::DiscretionaryTrust,
                        'abn' => '12345678904',
                        'acn' => null,
                    ]);

                $judyThompson = Individual::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'first_name' => 'Judy',
                        'middle_name' => '',
                        'last_name' => 'Thompson',
                        'phone' => new AustralianPhoneNumber('0400000000'),
                        'email' => 'judy.thompson@email.test',
                    ]);

                $georgeRiddler = Individual::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'first_name' => 'George',
                        'middle_name' => '',
                        'last_name' => 'Riddler',
                        'phone' => new AustralianPhoneNumber('0400000000'),
                        'email' => 'george.riddler@email.test',
                    ]);

                $sallyRiddler = Individual::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'first_name' => 'Sally',
                        'middle_name' => '',
                        'last_name' => 'Riddler',
                        'phone' => new AustralianPhoneNumber('0400000000'),
                        'email' => 'sally.riddler@email.test',
                    ]);

                $jasonThompson = Individual::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'first_name' => 'Jason',
                        'middle_name' => '',
                        'last_name' => 'Thompson',
                        'phone' => new AustralianPhoneNumber('0400000000'),
                        'email' => 'jason.thompson@email.test',
                    ]);

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($jasonThompson)
                    ->to($wineBrothers)
                    ->as(Kinds\Part::director())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($wineBrothersTrust)
                    ->to($wineBrothers)
                    ->as(Kinds\Part::partner())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($grapesPtyLtd)
                    ->to($wineBrothers)
                    ->as(Kinds\Part::partner())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($georgeRiddler)
                    ->to($grapesPtyLtd)
                    ->as(Kinds\Part::director())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($sallyRiddler)
                    ->to($grapesPtyLtd)
                    ->as(Kinds\Part::director())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($grapesCo)
                    ->to($wineBrothersTrust)
                    ->as(Kinds\Part::trustee())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($judyThompson)
                    ->to($grapesCo)
                    ->as(Kinds\Part::director())
                    ->save();
            });
    }

    protected function withFaker(): Generator
    {
        return \Faker\Factory::create('en_AU');
    }
}
