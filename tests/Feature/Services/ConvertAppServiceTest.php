<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Kind;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use App\Models\Flex\StepStatus;
use App\Nodifi\Enum\FlowStepValue;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Person as PersonKind;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use Tests\TenantedTestCase;

class ConvertAppServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutEvents();
    }

    /**
     * @test
     *
     * @dataProvider consumerIndividualProvider
     */
    public function it_can_convert_consumer_individual(
        string $applicationType,
        string $convertTo,
        string $loanType
    ): void {
        $application = Application::factory()->{$applicationType}()->create();

        /** @var \App\Models\Application\Person $person1 */
        $person1 = $application->people()->save(
            Person::factory()->make()
        );

        $part2 = $application->parts()->save(
            Part::factory()->director()->make()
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
    ): void {
        $application = Application::factory()->{$applicationType}()->create();

        /** @var \App\Models\Application\Business $company */
        $company = $application->businesses()->save(
            Business::factory()->make()
        );

        $company->kind()->associate(Kind::make()->forceFill([
            'id' => (string) BusinessKind::company(),
        ]))->save();

        $part1 = $application->parts()->save(
            Part::factory()->individualPriority1()->make()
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
    ): void {
        $application = Application::factory()->{$applicationType}()->create();

        /** @var \App\Models\Application\Business $company */
        $company = $application->businesses()->save(
            Business::factory()->make()
        );

        $company->kind()->associate(Kind::make()->forceFill([
            'id' => (string) BusinessKind::company(),
        ]))->save();

        $part1 = $application->parts()->save(
            Part::factory()->individualPriority1()->make()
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
    ): void {
        $application = Application::factory()->{$applicationType}()->create();

        /** @var \App\Models\Application\Business $company */
        $company = $application->businesses()->save(
            Business::factory()->make()
        );

        $company->kind()->associate(Kind::make()->forceFill([
            'id' => (string) BusinessKind::company(),
        ]))->save();

        $part1 = $application->parts()->save(
            Part::factory()->individualPriority1()->make()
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
    ): void {
        $application = Application::factory()->{$applicationType}()->create();

        /** @var \App\Models\Application\Person $person1 */
        $person1 = $application->people()->save(
            Person::factory()->make()
        );

        $part2 = $application->parts()->save(
            Part::factory()->director()->make()
        );

        $part2->parent()->associate($application->loan);
        $part2->child()->associate($person1);
        $part2->save();

        /** @var \App\Models\Application\Person $person2 */
        $person2 = $application->people()->save(
            Person::factory()->make()
        );

        $part3 = $application->parts()->save(
            Part::factory()->director()->make()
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
    ): void {
        $application = Application::factory()->{$applicationType}()->create();

        /** @var \App\Models\Application\Person $person1 */
        $person1 = $application->people()->save(
            Person::factory()->make()
        );

        $part2 = $application->parts()->save(
            Part::factory()->director()->make()
        );

        $part2->parent()->associate($application->loan);
        $part2->child()->associate($person1);
        $part2->save();

        /** @var \App\Models\Application\Person $person2 */
        $person2 = $application->people()->save(
            Person::factory()->make()
        );

        $part3 = $application->parts()->save(
            Part::factory()->director()->make()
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
    ): void {
        $application = Application::factory()->{$applicationType}()->create();

        /** @var \App\Models\Application\Business $company */
        $company = $application->businesses()->save(
            Business::factory()->make()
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
    ): void {
        $application = Application::factory()->{$applicationType}()->create();

        /** @var \App\Models\Application\Business $company */
        $company = $application->businesses()->save(
            Business::factory()->make()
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

    /** @test */
    public function it_reset_the_valid_step_status(): void
    {
        $application = Application::factory()
            ->commercialEntity()
            ->withFlowStatuses()
            ->create();

        $flow = Flow::factory()->create();
        $flowStatus = $application->flowStatuses->first();
        $flowStatus->flow()->associate($flow);

        $step = Step::factory()->create();
        $flow->steps()->save($step);

        $stepStatuses = StepStatus::factory()->create([
            'flow_status_id' => $flowStatus->id,
            'value' => (string) FlowStepValue::valid(),
        ]);

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => [
                    'application-id' => $application->id,
                    'applicant-1-id' => $application->businesses->first()->id,
                    'application-type' => (string) ApplicationType::commercialCompany(),
                    'loan-type' => (string) LoanType::unsecured(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'message' => 'Successful Service call.',
            ]);

        tap($stepStatuses->first(), function (StepStatus $step) use ($application) {
            $this->assertSame(FlowStepValue::pristine()->value, $step->value);
            $this->assertSame(LoanType::unsecured()->value, $application->loan->loan_type);
        });
    }

    public function consumerIndividualProvider(): array
    {
        return [
            // commercial-entity
            'Commercial - Company converted to Consumer - Individual' => ['commercialEntity', 'Consumer - Individual', 'Unsecured'],
            'Commercial - Company converted to Chattel Mortgage' => ['commercialEntity', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
            'Commercial - Company converted to Consumer - Sole Trader' => ['commercialEntity', 'Commercial - Sole Trader', 'Asset Finance'],

            // Consumer Individual - Secured
            'Consumer - Individual converted to Commercial - PAYG Chattel Mortgage' => ['consumerIndividual', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
            'Consumer - Individual converted to Consumer - Sole Trader' => ['consumerIndividual', 'Commercial - Sole Trader', 'Asset Finance'],

            // Consumer Joint - Secured
            'Consumer - Joint converted to Consumer - Individual' => ['consumerJoint', 'Consumer - Individual', 'Asset Finance'],
            'Consumer - Joint converted to Commercial - PAYG Chattel Mortgage' => ['consumerJoint', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
            'Consumer - Joint converted to Consumer - Sole Trader' => ['consumerJoint', 'Commercial - Sole Trader', 'Asset Finance'],

            // Consumer - Individual - Non Borrowing Spouse - Secured
            'Consumer - Individual - Non Borrowing Spouse converted to Consumer - Individual' => ['consumerIndividualNbs', 'Consumer - Individual', 'Asset Finance'],
            'Consumer - Individual - Non Borrowing Spouse converted to Commercial - PAYG Chattel Mortgage' => ['consumerIndividualNbs', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
            'Consumer - Individual - Non Borrowing Spouse converted to Consumer - Sole Trader' => ['consumerIndividualNbs', 'Commercial - Sole Trader', 'Asset Finance'],

            // Commercial Partnership - Secured
            'Commercial - Partnership converted to Consumer - Individual' => ['commercialPartnership', 'Consumer - Individual', 'Asset Finance'],
            'Commercial - Partnership converted to Commercial - PAYG Chattel Mortgage' => ['commercialPartnership', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
            'Commercial - Partnership converted to Consumer - Sole Trader' => ['commercialPartnership', 'Commercial - Sole Trader', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Consumer - Individual' => ['commercialPaygChattelMortgage', 'Consumer - Individual', 'Asset Finance'],
            'Commercial - PAYG Chattel Mortgage converted to Consumer - Sole Trader' => ['commercialPaygChattelMortgage', 'Commercial - Sole Trader', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Consumer - Individual' => ['commercialSoleTrader', 'Consumer - Individual', 'Asset Finance'],
            'Consumer - Sole Trader converted to Commercial - PAYG Chattel Mortgage' => ['commercialSoleTrader', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],

            // Consumer - Trust - Individual Trustee - Secured
            'Commercial - Trust - Individual Trustee converted to Consumer - Individual' => ['commercialTrustIndividualTrustee', 'Consumer - Individual', 'Asset Finance'],
            'Commercial - Trust - Individual Trustee converted to Consumer - Sole Trader' => ['commercialTrustIndividualTrustee', 'Commercial - Sole Trader', 'Asset Finance'],
            'Commercial - Trust - Individual Trustee converted to Commercial - PAYG Chattel Mortgage' => ['commercialTrustIndividualTrustee', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],

            // Commercial - Trust - Company Trustee - Secured
            'Commercial - Trust - Company Trustee converted to Consumer - Individual' => ['commercialTrustCompanyTrustee', 'Consumer - Individual', 'Asset Finance'],
            'Commercial - Trust - Company Trustee converted to Consumer - Sole Trader' => ['commercialTrustCompanyTrustee', 'Commercial - Sole Trader', 'Asset Finance'],
            'Commercial - Trust - Company Trustee converted to Commercial - PAYG Chattel Mortgage' => ['commercialTrustCompanyTrustee', 'Commercial - PAYG Chattel Mortgage', 'Asset Finance'],
        ];
    }

    public function commercialEntityPartnershipProvider(): array
    {
        return [

            // Consumer Individual - Secured
            'Consumer - Individual converted to Commercial - Company' => ['consumerIndividual', 'Commercial - Company', 'Asset Finance'],
            'Consumer - Individual converted to Commercial - Partnership' => ['consumerIndividual', 'Commercial - Partnership', 'Asset Finance'],

            // Consumer Joint - Secured
            'Consumer - Joint converted to Commercial - Company' => ['consumerJoint', 'Commercial - Company', 'Asset Finance'],
            'Consumer - Joint converted to Commercial - Partnership' => ['consumerJoint', 'Commercial - Partnership', 'Asset Finance'],

            // Consumer - Individual - Non Borrowing Spouse
            'Consumer - Individual - Non Borrowing Spouse converted to Commercial - Company' => ['consumerIndividualNbs', 'Commercial - Company', 'Asset Finance'],
            'Consumer - Individual - Non Borrowing Spouse converted to Commercial - Partnership' => ['consumerIndividualNbs', 'Commercial - Partnership', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Commercial - Company' => ['commercialPaygChattelMortgage', 'Commercial - Company', 'Asset Finance'],
            'Commercial - PAYG Chattel Mortgage converted to Commercial - Partnership' => ['commercialPaygChattelMortgage', 'Commercial - Partnership', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Commercial - Company' => ['commercialSoleTrader', 'Commercial - Company', 'Asset Finance'],
            'Consumer - Sole Trader converted to Commercial - Partnership' => ['commercialSoleTrader', 'Commercial - Partnership', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Commercial - Trust - Individual Trustee to Commercial - Company' => ['commercialTrustIndividualTrustee', 'Commercial - Company', 'Asset Finance'],
            'Commercial - Trust - Individual Trustee to Commercial - Partnership' => ['commercialTrustIndividualTrustee', 'Commercial - Partnership', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Commercial - Trust - Company Trustee to Commercial - Company' => ['commercialTrustCompanyTrustee', 'Commercial - Company', 'Asset Finance'],
            'Commercial - Trust - Company Trustee to Commercial - Partnership' => ['commercialTrustCompanyTrustee', 'Commercial - Partnership', 'Asset Finance'],
        ];
    }

    public function commercialIndividualTrusteeProvider(): array
    {
        return [

            // Consumer Individual - Secured
            'Consumer - Individual converted to Commercial - Trust - Individual Trustee' => ['consumerIndividual', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Consumer Joint - Secured
            'Consumer - Joint converted to Commercial - Trust - Individual Trustee' => ['consumerJoint', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Consumer - Individual - Non Borrowing Spouse
            'Consumer - Individual - Non Borrowing Spouse converted to Commercial - Trust - Individual Trustee' => ['consumerIndividualNbs', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Commercial - Trust - Individual Trustee' => ['commercialPaygChattelMortgage', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Commercial - Trust - Individual Trustee' => ['commercialSoleTrader', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Commercial - Company - Secured
            'Commercial - Company to Commercial - Trust - Individual Trustee' => ['commercialEntity', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Commercial - Partnership - Secured
            'Commercial - Partnership to Commercial - Trust - Individual Trustee' => ['commercialPartnership', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],

            // Commercial - Trust - Company Trustee - Secured
            'Commercial - Trust - Company Trustee to Commercial - Trust - Individual Trustee' => ['commercialTrustCompanyTrustee', 'Commercial - Trust - Individual Trustee', 'Asset Finance'],
        ];
    }

    public function commercialCompanyTrusteeProvider(): array
    {
        return [

            // Consumer Individual - Secured
            'Consumer - Individual converted to Commercial - Trust - Company Trustee' => ['consumerIndividual', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Consumer Joint - Secured
            'Consumer - Joint converted to Commercial - Trust - Company Trustee' => ['consumerJoint', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Consumer - Individual - Non Borrowing Spouse
            'Consumer - Individual - Non Borrowing Spouse converted to Commercial - Trust - Company Trustee' => ['consumerIndividualNbs', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Commercial - Trust - Company Trustee' => ['commercialPaygChattelMortgage', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Commercial - Trust - Company Trustee' => ['commercialSoleTrader', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Commercial - Company - Secured
            'Commercial - Company to Commercial - Trust - Company Trustee' => ['commercialEntity', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Commercial - Partnership - Secured
            'Commercial - Partnership to Commercial - Trust - Company Trustee' => ['commercialPartnership', 'Commercial - Trust - Company Trustee', 'Asset Finance'],

            // Commercial - Trust - Individual Trustee - Secured
            'Commercial - Trust - Individual Trustee to Commercial - Trust - Company Trustee' => ['commercialTrustIndividualTrustee', 'Commercial - Trust - Company Trustee', 'Asset Finance'],
        ];
    }

    public function consumerIndividualNbsProvider(): array
    {
        return [

            // Consumer Individual - Secured
            'Consumer - Individual converted to Consumer - Individual - Non Borrowing Spouse' => ['consumerIndividual', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Consumer Joint - Secured
            'Consumer - Joint converted to Consumer - Individual - Non Borrowing Spouse' => ['consumerJoint', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Consumer - Individual - Non Borrowing Spouse' => ['commercialPaygChattelMortgage', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Consumer - Individual - Non Borrowing Spouse' => ['commercialSoleTrader', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Commercial - Company - Secured
            'Commercial - Company to Consumer - Individual - Non Borrowing Spouse' => ['commercialEntity', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Commercial - Partnership - Secured
            'Commercial - Partnership to Consumer - Individual - Non Borrowing Spouse' => ['commercialPartnership', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Commercial - Trust - Individual Trustee - Secured
            'Commercial - Trust - Individual Trustee to Consumer - Individual - Non Borrowing Spouse' => ['commercialTrustIndividualTrustee', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],

            // Commercial - Trust - Company Trustee - Secured
            'Commercial - Trust - Company Trustee to Consumer - Individual - Non Borrowing Spouse' => ['commercialTrustCompanyTrustee', 'Consumer - Individual - Non Borrowing Spouse', 'Asset Finance'],
        ];
    }

    public function consumerJointAppProvider(): array
    {
        return [

            // Consumer Individual - Secured
            'Consumer - Individual converted to Consumer - Joint' => ['consumerIndividual', 'Consumer - Joint', 'Asset Finance'],

            // Commercial - PAYG Chattel Mortgage - Secured
            'Commercial - PAYG Chattel Mortgage converted to Consumer - Joint' => ['commercialPaygChattelMortgage', 'Consumer - Joint', 'Asset Finance'],

            // Consumer - Sole Trader - Secured
            'Consumer - Sole Trader converted to Consumer - Joint' => ['commercialSoleTrader', 'Consumer - Joint', 'Asset Finance'],

            // Commercial - Company - Secured
            'Commercial - Company to Consumer - Joint' => ['commercialEntity', 'Consumer - Joint', 'Asset Finance'],

            // Commercial - Partnership - Secured
            'Commercial - Partnership to Consumer - Joint' => ['commercialPartnership', 'Consumer - Joint', 'Asset Finance'],

            // Commercial - Trust - Individual Trustee - Secured
            'Commercial - Trust - Individual Trustee to Consumer - Joint' => ['commercialTrustIndividualTrustee', 'Consumer - Joint', 'Asset Finance'],

            // Commercial - Trust - Company Trustee - Secured
            'Commercial - Trust - Company Trustee to Consumer - Joint' => ['commercialTrustCompanyTrustee', 'Consumer - Joint', 'Asset Finance'],

            // Consumer - Individual - Non Borrowing Spouse - Secured
            'Consumer - Individual - Non Borrowing Spouse to Consumer - Joint' => ['consumerIndividualNbs', 'Consumer - Joint', 'Asset Finance'],
        ];
    }
}
