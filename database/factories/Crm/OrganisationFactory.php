<?php

declare(strict_types=1);

namespace Database\Factories\Crm;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Enums\TrustType;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Business;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\User;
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

    public function introducesAsGroup(?Group $group = null): self
    {
        return $this->state([
            'introducer_group_id' => $group?->id ?: Group::factory()->introducer()->create(),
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

    public function withExternalId(?string $externalId = null): self
    {
        return $this->state([
            'external_id' => filled($externalId) ? $externalId : $this->faker->uuid(),
        ]);
    }

    public function wineBrothers(?Group $group = null): self
    {
        // This builds out an organisational structure that mimics an example
        // structure from the CRM designs.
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

                $grapesGroup = Organisation::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'legal_name' => 'Grapes Group Pty Ltd',
                        'business_name' => 'Grapes Group',
                        'kind_id' => Business::partnership(),
                        'abn' => '12345678905',
                        'acn' => null,
                    ]);

                $ultimoAccounting = Organisation::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'legal_name' => 'Ultimo Accounting Pty Ltd',
                        'business_name' => 'Ultimo Accounting',
                        'kind_id' => Business::company(),
                        'abn' => '12345678906',
                        'acn' => '345678902',
                    ]);

                $ultimoLaw = Organisation::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'legal_name' => 'Ultimo Law Pty Ltd',
                        'business_name' => 'Ultimo Law',
                        'kind_id' => Business::company(),
                        'abn' => '12345678907',
                        'acn' => '345678903',
                    ]);

                $tonyUltimo = Individual::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'first_name' => 'Tony',
                        'middle_name' => '',
                        'last_name' => 'Ultimo',
                        'phone' => new AustralianPhoneNumber('0400000000'),
                        'email' => 'tony.ultimo@email.test',
                    ]);

                $kellyUltimo = Individual::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'first_name' => 'Kelly',
                        'middle_name' => '',
                        'last_name' => 'Ultimo',
                        'phone' => new AustralianPhoneNumber('0400000000'),
                        'email' => 'kelly.ultimo@email.test',
                    ]);

                $oliviaJohnson = Individual::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'first_name' => 'Olivia',
                        'middle_name' => '',
                        'last_name' => 'Johnson',
                        'phone' => new AustralianPhoneNumber('0400000000'),
                        'email' => 'olivia.johnson@email.test',
                    ]);

                $liamSmith = Individual::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'first_name' => 'Liam',
                        'middle_name' => '',
                        'last_name' => 'Smith',
                        'phone' => new AustralianPhoneNumber('0400000000'),
                        'email' => 'liam.smith@email.test',
                    ]);

                $sarahWine = Individual::factory()
                    ->ownedByBrokerGroup($wineBrothers->owningBrokerGroup)
                    ->create([
                        'first_name' => 'Sarah',
                        'middle_name' => '',
                        'last_name' => 'Wine',
                        'phone' => new AustralianPhoneNumber('0400000000'),
                        'email' => 'sarah.wine@email.test',
                    ]);

                // Key contacts for organisations. A primary contact has a
                // priority of `1`.
                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($kellyUltimo)
                    ->to($ultimoLaw)
                    ->as(Kinds\Part::keyContact())
                    ->withPriority(1)
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($oliviaJohnson)
                    ->to($ultimoLaw)
                    ->as(Kinds\Part::keyContact())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($tonyUltimo)
                    ->to($ultimoAccounting)
                    ->as(Kinds\Part::keyContact())
                    ->withPriority(1)
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($liamSmith)
                    ->to($ultimoAccounting)
                    ->as(Kinds\Part::keyContact())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($sarahWine)
                    ->to($wineBrothers)
                    ->as(Kinds\Part::keyContact())
                    ->save();

                // Entity Structure. This is the application part tree, but
                // attached to an organisation instead of a loan.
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

                // Connected Organisations. These are the organisations that
                // are parents of "Wine Brothers".
                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($wineBrothers)
                    ->to($grapesGroup)
                    ->as(Kinds\Part::partner())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($wineBrothers)
                    ->to($grapesCo)
                    ->as(Kinds\Part::beneficialOwner())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($wineBrothers)
                    ->to($wineBrothersTrust)
                    ->as(Kinds\Part::trustee())
                    ->save();

                // Related entities. These are organisations and individuals
                // that are solicitors and accountants and guarantors that
                // are parents of "Wine Brothers".
                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($wineBrothers)
                    ->to($georgeRiddler)
                    ->as(Kinds\Part::accountant())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($wineBrothers)
                    ->to($sallyRiddler)
                    ->as(Kinds\Part::solicitor())
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($wineBrothers)
                    ->to($ultimoAccounting)
                    ->as(Kinds\Part::guarantor())
                    ->save();

                // Professional contacts. These are the organisations and
                // individuals that are solicitors and accountants and
                // contacts, that are children of "Wine Brothers".
                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($ultimoLaw)
                    ->to($wineBrothers)
                    ->as(Kinds\Part::solicitor())
                    ->withChildKeyIndividuals($oliviaJohnson)
                    ->save();

                AddCrmPart::make($wineBrothers->owningBrokerGroup)
                    ->add($ultimoAccounting)
                    ->to($wineBrothers)
                    ->as(Kinds\Part::accountant())
                    ->withChildKeyIndividuals($liamSmith)
                    ->save();
            });
    }

    protected function withFaker(): Generator
    {
        return \Faker\Factory::create('en_AU');
    }
}
