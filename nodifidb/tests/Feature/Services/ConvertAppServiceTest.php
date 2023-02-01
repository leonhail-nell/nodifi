<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Kind;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Person as PersonKind;
use Tests\TenantedTestCase;

class ConvertAppServiceTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider consumerIndividualProvider
     */
    public function it_can_convert_consumer_individual(
        string $applicationType,
        string $convertTo,
        string $loanType
    ) {
        $application = factory(Application::class)->state($applicationType)->create();

        /** @var \App\Models\Application\Person $person1 */
        $person1 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part2 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part2->parent()->associate($application->loan);
        $part2->child()->associate($person1);
        $part2->save();

        $child1 = $application->parts()->whereIn('priority', [0, null])->skip(0)->first();

        $data = [
            'application-type' => $convertTo,
            'loan-type' => $loanType,
            'application-id' => $application->id,
            'applicant-1-id' => $child1->child_partable_id,
        ];

        $nominatedPartOldId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => $data,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'message' => 'Successful Service call.',
            ]);

        tap($application->fresh(), function (Application $application) use ($loanType, $convertTo, $data, $nominatedPartOldId) {
            $this->assertNotNull($application->calculation->application_type);
            $this->assertEquals($application->loan->loan_type, $loanType);
            $this->assertEquals($application->calculation->application_type, $convertTo);
            $this->assertEquals($application->calculation->primary_applicant_id, $data['applicant-1-id']);

            $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
            $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
        });
    }

    /**
     * @test
     *
     * @dataProvider commercialEntityPartnershipProvider
     */
    public function it_can_convert_application_commercial_entity_and_commercial_partnership(
        string $applicationType,
        string $convertTo,
        string $loanType
    ) {
        $application = factory(Application::class)->state($applicationType)->create();

        /** @var \App\Models\Application\Business $company */
        $company = $application->businesses()->save(
            factory(Business::class)->make()
        );

        $company->kind()->associate(Kind::make()->forceFill([
            'id' => (string) BusinessKind::company(),
        ]))->save();

        $part1 = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $part1->parent()->associate($application->loan);
        $part1->child()->associate($company);
        $part1->save();

        $business = $application->businesses()->first();

        $data = [
            'application-type' => $convertTo,
            'loan-type' => $loanType,
            'application-id' => $application->id,
            'applicant-1-id' => $business->id,
        ];

        $nominatedPartOldId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => $data,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'message' => 'Successful Service call.',
            ]);

        tap($application->fresh(), function (Application $application) use ($loanType, $convertTo, $data, $nominatedPartOldId) {
            $this->assertNotNull($application->calculation->application_type);
            $this->assertEquals($application->loan->loan_type, $loanType);
            $this->assertEquals($application->calculation->application_type, $convertTo);
            $this->assertEquals($application->calculation->primary_applicant_id, $data['applicant-1-id']);

            $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
            $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
        });
    }

    /**
     * @test
     *
     * @dataProvider commercialIndividualTrusteeProvider
     */
    public function it_can_convert_commercial_individual_trustee(
        string $applicationType,
        string $convertTo,
        string $loanType
    ) {
        $application = factory(Application::class)->state($applicationType)->create();

        /** @var \App\Models\Application\Business $company */
        $company = $application->businesses()->save(
            factory(Business::class)->make()
        );

        $company->kind()->associate(Kind::make()->forceFill([
            'id' => (string) BusinessKind::company(),
        ]))->save();

        $part1 = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $part1->parent()->associate($application->loan);
        $part1->child()->associate($company);
        $part1->save();

        $trustee = $application->people()->first();
        $trustee->kind()->associate(Kind::make()->forceFill([
            'id' => (string) PersonKind::individual(),
        ]))->save();

        $business = $application->businesses()->first();

        $data = [
            'application-type' => $convertTo,
            'loan-type' => $loanType,
            'application-id' => $application->id,
            'applicant-1-id' => $business->id,
            'trustee-1-id' => $trustee->id,
        ];

        $nominatedPartOldId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => $data,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'message' => 'Successful Service call.',
            ]);

        tap($application->fresh(), function (Application $application) use ($loanType, $convertTo, $data, $nominatedPartOldId) {
            $this->assertNotNull($application->calculation->application_type);
            $this->assertEquals($application->loan->loan_type, $loanType);
            $this->assertEquals($application->calculation->application_type, $convertTo);
            $this->assertEquals($application->calculation->primary_applicant_id, $data['applicant-1-id']);

            $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
            $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
        });
    }

    /**
     * @test
     *
     * @dataProvider commercialCompanyTrusteeProvider
     */
    public function it_can_convert_commercial_company_trustee(
        string $applicationType,
        string $convertTo,
        string $loanType
    ) {
        $application = factory(Application::class)->state($applicationType)->create();

        /** @var \App\Models\Application\Business $company */
        $company = $application->businesses()->save(
            factory(Business::class)->make()
        );

        $company->kind()->associate(Kind::make()->forceFill([
            'id' => (string) BusinessKind::company(),
        ]))->save();

        $part1 = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $part1->parent()->associate($application->loan);
        $part1->child()->associate($company);
        $part1->save();

        $data = [
            'application-type' => $convertTo,
            'loan-type' => $loanType,
            'application-id' => $application->id,
            'applicant-1-id' => $company->id,
            'trustee-1-id' => $company->id,
        ];

        $nominatedPartOldId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => $data,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'message' => 'Successful Service call.',
            ]);

        tap($application->fresh(), function (Application $application) use ($loanType, $convertTo, $data, $nominatedPartOldId) {
            $this->assertNotNull($application->calculation->application_type);
            $this->assertEquals($application->loan->loan_type, $loanType);
            $this->assertEquals($application->calculation->application_type, $convertTo);
            $this->assertEquals($application->calculation->primary_applicant_id, $data['applicant-1-id']);

            $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
            $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
        });
    }

    /**
     * @test
     *
     * @dataProvider consumerIndividualNbsProvider
     */
    public function it_can_convert_commercial_consumer_individual_nbs(
        string $applicationType,
        string $convertTo,
        string $loanType
    ) {
        $application = factory(Application::class)->state($applicationType)->create();

        /** @var \App\Models\Application\Person $person1 */
        $person1 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part2 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part2->parent()->associate($application->loan);
        $part2->child()->associate($person1);
        $part2->save();

        /** @var \App\Models\Application\Person $person2 */
        $person2 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part3 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part3->parent()->associate($application->loan);
        $part3->child()->associate($person2);
        $part3->save();

        $child1 = $application->parts()->whereIn('priority', [0, null])->skip(0)->first();
        $child2 = $application->parts()->whereIn('priority', [0, null])->skip(1)->first();

        $data = [
            'application-type' => $convertTo,
            'loan-type' => $loanType,
            'application-id' => $application->id,
            'applicant-1-id' => $child1->child_partable_id,
            'non-borrowing-spouse-1-id' => $child2->child_partable_id,
        ];

        $nominatedPartOldId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => $data,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'message' => 'Successful Service call.',
            ]);

        tap($application->fresh(), function (Application $application) use ($loanType, $convertTo, $data, $nominatedPartOldId) {
            $this->assertNotNull($application->calculation->application_type);
            $this->assertEquals($application->loan->loan_type, $loanType);
            $this->assertEquals($application->calculation->application_type, $convertTo);
            $this->assertEquals($application->calculation->primary_applicant_id, $data['applicant-1-id']);

            $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
            $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
        });
    }

    /**
     * @test
     *
     * @dataProvider consumerJointAppProvider
     */
    public function it_can_convert_commercial_consumer_joint(
        string $applicationType,
        string $convertTo,
        string $loanType
    ) {
        $application = factory(Application::class)->state($applicationType)->create();

        /** @var \App\Models\Application\Person $person1 */
        $person1 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part2 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part2->parent()->associate($application->loan);
        $part2->child()->associate($person1);
        $part2->save();

        /** @var \App\Models\Application\Person $person2 */
        $person2 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part3 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part3->parent()->associate($application->loan);
        $part3->child()->associate($person2);
        $part3->save();

        $child1 = $application->parts()->whereIn('priority', [0, null])->skip(0)->first();
        $child2 = $application->parts()->whereIn('priority', [0, null])->skip(1)->first();

        $data = [
            'application-type' => $convertTo,
            'loan-type' => $loanType,
            'application-id' => $application->id,
            'applicant-1-id' => $child1->child_partable_id,
            'applicant-2-id' => $child2->child_partable_id,
        ];

        $nominatedPartOldId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => $data,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'message' => 'Successful Service call.',
            ]);

        tap($application->fresh(), function (Application $application) use ($loanType, $convertTo, $data, $nominatedPartOldId) {
            $this->assertNotNull($application->calculation->application_type);
            $this->assertEquals($application->loan->loan_type, $loanType);
            $this->assertEquals($application->calculation->application_type, $convertTo);
            $this->assertEquals($application->calculation->primary_applicant_id, $data['applicant-1-id']);

            $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
            $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
        });
    }

    /**
     * @test
     *
     * @dataProvider commercialIndividualTrusteeProvider
     */
    public function it_will_throw_error_if_individual_trustee_id_is_invalid(
        string $applicationType,
        string $convertTo,
        string $loanType
    ) {
        $application = factory(Application::class)->state($applicationType)->create();

        /** @var \App\Models\Application\Business $company */
        $company = $application->businesses()->save(
            factory(Business::class)->make()
        );

        $company->kind()->associate(Kind::make()->forceFill([
            'id' => (string) BusinessKind::company(),
        ]))->save();

        $data = [
            'application-type' => $convertTo,
            'loan-type' => $loanType,
            'application-id' => $application->id,
            'applicant-1-id' => $company->id,
            'trustee-1-id' => $company->id,
        ];

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => $data,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422)
            ->assertJsonFragment([
                'errors' => [
                    'trustee-1-id' => [
                        'The selected trustee-1-id is invalid.',
                    ],
                ],
            ]);
    }

    /**
     * @test
     *
     * @dataProvider commercialCompanyTrusteeProvider
     */
    public function it_will_throw_error_if_company_trustee_id_is_invalid(
        string $applicationType,
        string $convertTo,
        string $loanType
    ) {
        $application = factory(Application::class)->state($applicationType)->create();

        /** @var \App\Models\Application\Business $company */
        $company = $application->businesses()->save(
            factory(Business::class)->make()
        );

        $company->kind()->associate(Kind::make()->forceFill([
            'id' => (string) BusinessKind::company(),
        ]))->save();

        $trustee = $application->people()->first();
        $trustee->kind()->associate(Kind::make()->forceFill([
            'id' => (string) PersonKind::individual(),
        ]))->save();

        $data = [
            'application-type' => $convertTo,
            'loan-type' => $loanType,
            'application-id' => $application->id,
            'applicant-1-id' => $company->id,
            'trustee-1-id' => $trustee->id,
        ];

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => $data,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422)
            ->assertJsonFragment([
                'errors' => [
                    'trustee-1-id' => [
                        'The selected trustee-1-id is invalid.',
                    ],
                ],
            ]);
    }

    public function consumerIndividualProvider(): array
    {
        return [
            // commercial-entity
            'Commercial - Company converted to Consumer - Individual' => ['commercial-entity', 'Consumer - Individual', 'Unsecured'],
            'Commercial - Company converted to Chattel Mortgage' => ['commercial-entity', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
            'Commercial - Company converted to Consumer - Sole Trader' => ['commercial-entity', 'Commercial - Sole Trader', 'Asset Finance'],

            // Consumer Individual - Secured
            'Consumer - Individual converted to Commercial - PAYG Chattel Mortgage' => ['consumer-individual', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
            'Consumer - Individual converted to Consumer - Sole Trader' => ['consumer-individual', 'Commercial - Sole Trader', 'Asset Finance'],

            // Consumer Joint - Secured
            'Consumer - Joint converted to Consumer - Individual' => ['consumer-joint', 'Consumer - Individual', 'Asset Finance'],
            'Consumer - Joint converted to Commercial - PAYG Chattel Mortgage' => ['consumer-joint', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
            'Consumer - Joint converted to Consumer - Sole Trader' => ['consumer-joint', 'Commercial - Sole Trader', 'Asset Finance'],

            // Consumer - Individual - Non Borrowing Spouse - Secured
            'Consumer - Individual - Non Borrowing Spouse converted to Consumer - Individual' => ['consumer-individual-nbs', 'Consumer - Individual', 'Asset Finance'],
            'Consumer - Individual - Non Borrowing Spouse converted to Commercial - PAYG Chattel Mortgage' => ['consumer-individual-nbs', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
            'Consumer - Individual - Non Borrowing Spouse converted to Consumer - Sole Trader' => ['consumer-individual-nbs', 'Commercial - Sole Trader', 'Asset Finance'],

            // Commercial Partnership - Secured
            'Commercial - Partnership converted to Consumer - Individual' => ['commercial-partnership', 'Consumer - Individual', 'Asset Finance'],
            'Commercial - Partnership converted to Commercial - PAYG Chattel Mortgage' => ['commercial-partnership', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
            'Commercial - Partnership converted to Consumer - Sole Trader' => ['commercial-partnership', 'Commercial - Sole Trader', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Consumer - Individual' => ['commercial-payg-chattel-mortgage', 'Consumer - Individual', 'Asset Finance'],
            'Commercial - PAYG Chattel Mortgage converted to Consumer - Sole Trader' => ['commercial-payg-chattel-mortgage', 'Commercial - Sole Trader', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Consumer - Individual' => ['commercial-sole-trader', 'Consumer - Individual', 'Asset Finance'],
            'Consumer - Sole Trader converted to Commercial - PAYG Chattel Mortgage' => ['commercial-sole-trader', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],

            // Consumer - Trust - Individual Trustee - Secured
            'Commercial - Trust - Individual Trustee converted to Consumer - Individual' => ['commercial-trust-individual-trustee', 'Consumer - Individual', 'Asset Finance'],
            'Commercial - Trust - Individual Trustee converted to Consumer - Sole Trader' => ['commercial-trust-individual-trustee', 'Commercial - Sole Trader', 'Asset Finance'],
            'Commercial - Trust - Individual Trustee converted to Commercial - PAYG Chattel Mortgage' => ['commercial-trust-individual-trustee', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],

            // Commercial - Trust - Company Trustee - Secured
            'Commercial - Trust - Company Trustee converted to Consumer - Individual' => ['commercial-trust-company-trustee', 'Consumer - Individual', 'Asset Finance'],
            'Commercial - Trust - Company Trustee converted to Consumer - Sole Trader' => ['commercial-trust-company-trustee', 'Commercial - Sole Trader', 'Asset Finance'],
            'Commercial - Trust - Company Trustee converted to Commercial - PAYG Chattel Mortgage' => ['commercial-trust-company-trustee', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
        ];
    }

    public function commercialEntityPartnershipProvider(): array
    {
        return [

            // Consumer Individual - Secured
            'Consumer - Individual converted to Commercial - Company' => ['consumer-individual', 'Commercial - Company', 'Asset Finance'],
            'Consumer - Individual converted to Commercial - Partnership' => ['consumer-individual', 'Commercial - Partnership', 'Asset Finance'],

            // Consumer Joint - Secured
            'Consumer - Joint converted to Commercial - Company' => ['consumer-joint', 'Commercial - Company', 'Asset Finance'],
            'Consumer - Joint converted to Commercial - Partnership' => ['consumer-joint', 'Commercial - Partnership', 'Asset Finance'],

            // Consumer - Individual - Non Borrowing Spouse
            'Consumer - Individual - Non Borrowing Spouse converted to Commercial - Company' => ['consumer-individual-nbs', 'Commercial - Company', 'Asset Finance'],
            'Consumer - Individual - Non Borrowing Spouse converted to Commercial - Partnership' => ['consumer-individual-nbs', 'Commercial - Partnership', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Commercial - Company' => ['commercial-payg-chattel-mortgage', 'Commercial - Company', 'Asset Finance'],
            'Commercial - PAYG Chattel Mortgage converted to Commercial - Partnership' => ['commercial-payg-chattel-mortgage', 'Commercial - Partnership', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Commercial - Company' => ['commercial-sole-trader', 'Commercial - Company', 'Asset Finance'],
            'Consumer - Sole Trader converted to Commercial - Partnership' => ['commercial-sole-trader', 'Commercial - Partnership', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Commercial - Trust - Individual Trustee to Commercial - Company' => ['commercial-trust-individual-trustee', 'Commercial - Company', 'Asset Finance'],
            'Commercial - Trust - Individual Trustee to Commercial - Partnership' => ['commercial-trust-individual-trustee', 'Commercial - Partnership', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Commercial - Trust - Company Trustee to Commercial - Company' => ['commercial-trust-company-trustee', 'Commercial - Company', 'Asset Finance'],
            'Commercial - Trust - Company Trustee to Commercial - Partnership' => ['commercial-trust-company-trustee', 'Commercial - Partnership', 'Asset Finance'],
        ];
    }

    public function commercialIndividualTrusteeProvider(): array
    {
        return [

            // Consumer Individual - Secured
            'Consumer - Individual converted to Commercial - Trust - Individual Trustee' => ['consumer-individual', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Consumer Joint - Secured
            'Consumer - Joint converted to Commercial - Trust - Individual Trustee' => ['consumer-joint', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Consumer - Individual - Non Borrowing Spouse
            'Consumer - Individual - Non Borrowing Spouse converted to Commercial - Trust - Individual Trustee' => ['consumer-individual-nbs', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Commercial - Trust - Individual Trustee' => ['commercial-payg-chattel-mortgage', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Commercial - Trust - Individual Trustee' => ['commercial-sole-trader', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Commercial - Company - Secured
            'Commercial - Company to Commercial - Trust - Individual Trustee' => ['commercial-entity', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Commercial - Partnership - Secured
            'Commercial - Partnership to Commercial - Trust - Individual Trustee' => ['commercial-partnership', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Commercial - Trust - Company Trustee - Secured
            'Commercial - Trust - Company Trustee to Commercial - Trust - Individual Trustee' => ['commercial-trust-company-trustee', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],
        ];
    }

    public function commercialCompanyTrusteeProvider(): array
    {
        return [

            // Consumer Individual - Secured
            'Consumer - Individual converted to Commercial - Trust - Company Trustee' => ['consumer-individual', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Consumer Joint - Secured
            'Consumer - Joint converted to Commercial - Trust - Company Trustee' => ['consumer-joint', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Consumer - Individual - Non Borrowing Spouse
            'Consumer - Individual - Non Borrowing Spouse converted to Commercial - Trust - Company Trustee' => ['consumer-individual-nbs', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Commercial - Trust - Company Trustee' => ['commercial-payg-chattel-mortgage', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Commercial - Trust - Company Trustee' => ['commercial-sole-trader', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Commercial - Company - Secured
            'Commercial - Company to Commercial - Trust - Company Trustee' => ['commercial-entity', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Commercial - Partnership - Secured
            'Commercial - Partnership to Commercial - Trust - Company Trustee' => ['commercial-partnership', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Commercial - Trust - Individual Trustee - Secured
            'Commercial - Trust - Individual Trustee to Commercial - Trust - Company Trustee' => ['commercial-trust-individual-trustee', 'Commercial - Trust - Company Trustee', 'Asset Finance'],
        ];
    }

    public function consumerIndividualNbsProvider(): array
    {
        return [

            // Consumer Individual - Secured
            'Consumer - Individual converted to Consumer - Individual - Non Borrowing Spouse' => ['consumer-individual', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Consumer Joint - Secured
            'Consumer - Joint converted to Consumer - Individual - Non Borrowing Spouse' => ['consumer-joint', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Consumer - Individual - Non Borrowing Spouse' => ['commercial-payg-chattel-mortgage', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Consumer - Individual - Non Borrowing Spouse' => ['commercial-sole-trader', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Commercial - Company - Secured
            'Commercial - Company to Consumer - Individual - Non Borrowing Spouse' => ['commercial-entity', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Commercial - Partnership - Secured
            'Commercial - Partnership to Consumer - Individual - Non Borrowing Spouse' => ['commercial-partnership', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Commercial - Trust - Individual Trustee - Secured
            'Commercial - Trust - Individual Trustee to Consumer - Individual - Non Borrowing Spouse' => ['commercial-trust-individual-trustee', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Commercial - Trust - Company Trustee - Secured
            'Commercial - Trust - Company Trustee to Consumer - Individual - Non Borrowing Spouse' => ['commercial-trust-company-trustee', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],
        ];
    }

    public function consumerJointAppProvider(): array
    {
        return [

            // Consumer Individual - Secured
            'Consumer - Individual converted to Consumer - Joint' => ['consumer-individual', 'Consumer - Joint', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Consumer - Joint' => ['commercial-payg-chattel-mortgage', 'Consumer - Joint', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Consumer - Joint' => ['commercial-sole-trader', 'Consumer - Joint', 'Asset Finance'],

            // Commercial - Company - Secured
            'Commercial - Company to Consumer - Joint' => ['commercial-entity', 'Consumer - Joint', 'Asset Finance'],

            // Commercial - Partnership - Secured
            'Commercial - Partnership to Consumer - Joint' => ['commercial-partnership', 'Consumer - Joint', 'Asset Finance'],

            // Commercial - Trust - Individual Trustee - Secured
            'Commercial - Trust - Individual Trustee to Consumer - Joint' => ['commercial-trust-individual-trustee', 'Consumer - Joint', 'Asset Finance'],

            // Commercial - Trust - Company Trustee - Secured
            'Commercial - Trust - Company Trustee to Consumer - Joint' => ['commercial-trust-company-trustee', 'Consumer - Joint', 'Asset Finance'],

            // Consumer - Individual - Non Borrowing Spouse - Secured
            'Consumer - Individual - Non Borrowing Spouse to Consumer - Joint' => ['consumer-individual-nbs', 'Consumer - Joint', 'Asset Finance'],
        ];
    }
}
