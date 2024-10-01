<?php

declare(strict_types=1);

use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Kind;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use App\Models\Flex\StepStatus;
use App\Nodifi\Enum\FlowStepValue;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Person as PersonKind;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

beforeEach(function () {
    $this->withoutEvents();
});

it('can convert consumer individual', function (
    string $applicationType,
    string $convertTo,
    string $loanType,
) {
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
        expect($application->calculation->application_type)->not->toBeNull();
        expect($loanType)->toEqual($application->loan->loan_type);
        expect($convertTo)->toEqual($application->calculation->application_type);
        expect($data['applicant-1-id'])->toEqual($application->calculation->primary_applicant_id);

        $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
        $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
    });
})->with('consumerIndividualProvider');

it('can convert application commercial entity and commercial partnership', function (
    string $applicationType,
    string $convertTo,
    string $loanType,
) {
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
        expect($application->calculation->application_type)->not->toBeNull();
        expect($loanType)->toEqual($application->loan->loan_type);
        expect($convertTo)->toEqual($application->calculation->application_type);
        expect($data['applicant-1-id'])->toEqual($application->calculation->primary_applicant_id);

        $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
        $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
    });
})->with('commercialEntityPartnershipProvider');

it('can convert commercial individual trustee', function (
    string $applicationType,
    string $convertTo,
    string $loanType,
) {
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
        expect($application->calculation->application_type)->not->toBeNull();
        expect($loanType)->toEqual($application->loan->loan_type);
        expect($convertTo)->toEqual($application->calculation->application_type);
        expect($data['applicant-1-id'])->toEqual($application->calculation->primary_applicant_id);

        $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
        $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
    });
})->with('commercialIndividualTrusteeProvider');

it('can convert commercial company trustee', function (
    string $applicationType,
    string $convertTo,
    string $loanType,
) {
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
        expect($application->calculation->application_type)->not->toBeNull();
        expect($loanType)->toEqual($application->loan->loan_type);
        expect($convertTo)->toEqual($application->calculation->application_type);
        expect($data['applicant-1-id'])->toEqual($application->calculation->primary_applicant_id);

        $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
        $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
    });
})->with('commercialCompanyTrusteeProvider');

it('can convert commercial consumer individual nbs', function (
    string $applicationType,
    string $convertTo,
    string $loanType,
) {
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
        expect($application->calculation->application_type)->not->toBeNull();
        expect($loanType)->toEqual($application->loan->loan_type);
        expect($convertTo)->toEqual($application->calculation->application_type);
        expect($data['applicant-1-id'])->toEqual($application->calculation->primary_applicant_id);

        $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
        $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
    });
})->with('consumerIndividualNbsProvider');

it('can convert commercial consumer joint', function (
    string $applicationType,
    string $convertTo,
    string $loanType,
) {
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
        expect($application->calculation->application_type)->not->toBeNull();
        expect($loanType)->toEqual($application->loan->loan_type);
        expect($convertTo)->toEqual($application->calculation->application_type);
        expect($data['applicant-1-id'])->toEqual($application->calculation->primary_applicant_id);

        $nominatedPartNewId = $application->parts()->where('child_partable_id', $data['applicant-1-id'])->select('id')->first();
        $this->assertNotEquals($nominatedPartNewId->id, $nominatedPartOldId->id);
    });
})->with('consumerJointAppProvider');

it('will throw error if individual trustee id is invalid', function (
    string $applicationType,
    string $convertTo,
    string $loanType,
) {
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
})->with('commercialIndividualTrusteeProvider');

it('will throw error if company trustee id is invalid', function (
    string $applicationType,
    string $convertTo,
    string $loanType,
) {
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
})->with('commercialCompanyTrusteeProvider');

it('reset the valid step status', function () {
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
        expect($step->value)->toBe(FlowStepValue::pristine()->value);
        expect($application->loan->loan_type)->toBe(LoanType::unsecured()->value);
    });
});

it('will void current privacy disclosure', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        $privacyDisclosure = PrivacyDisclosure::factory()->current()->create()
    );

    $application->privacyDisclosures()->save($privacyDisclosure);

    $this
        ->postJson(route('run-service', 'convert'), [
            'data' => [
                'application-id' => $application->id,
                'applicant-1-id' => $application->people->first()->id,
                'application-type' => (string) ApplicationType::consumerIndividual(),
                'loan-type' => (string) LoanType::unsecured(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonFragment([
            'message' => 'Successful Service call.',
        ]);

    tap($privacyDisclosure->refresh(), function (PrivacyDisclosure $privacyDisclosure) use ($application) {
        expect($privacyDisclosure->status)->toBe(PrivacyDisclosureStatus::Void);
        expect($application->primaryApplicant()->privacyDisclosure)->toBeEmpty();
    });
});

it('will void multiple current privacy disclosure', function () {
    $application = Application::factory()
        ->consumerJoint()
        ->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        $pdPrimaryPerson = PrivacyDisclosure::factory()->current()->create()
    );

    $application->secondaryPerson()->privacyDisclosures()->save(
        $pdSecondaryPerson = PrivacyDisclosure::factory()->current()->create()
    );

    $application->privacyDisclosures()->saveMany([
        $pdPrimaryPerson, $pdSecondaryPerson,
    ]);

    $this
        ->postJson(route('run-service', 'convert'), [
            'data' => [
                'application-id' => $application->id,
                'applicant-1-id' => $application->people->first()->id,
                'applicant-2-id' => $application->people->last()->id,
                'application-type' => (string) ApplicationType::consumerJoint(),
                'loan-type' => (string) LoanType::unsecured(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonFragment([
            'message' => 'Successful Service call.',
        ]);

    tap($pdPrimaryPerson->refresh(), function (PrivacyDisclosure $privacyDisclosure) use ($application) {
        expect($privacyDisclosure->status)->toBe(PrivacyDisclosureStatus::Void);
        expect($application->primaryApplicant()->privacyDisclosure)->toBeEmpty();
    });

    tap($pdSecondaryPerson->refresh(), function (PrivacyDisclosure $privacyDisclosure) use ($application) {
        expect($privacyDisclosure->status)->toBe(PrivacyDisclosureStatus::Void);
        expect($application->secondaryPerson()->privacyDisclosure)->toBeEmpty();
    });
});

it('will still void primary applicant current privacy disclosure when other people dont have one', function () {
    $application = Application::factory()
        ->consumerJoint()
        ->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        $pdPrimaryPerson = PrivacyDisclosure::factory()->current()->create()
    );

    $application->privacyDisclosures()->save($pdPrimaryPerson);

    $this
        ->postJson(route('run-service', 'convert'), [
            'data' => [
                'application-id' => $application->id,
                'applicant-1-id' => $application->people->first()->id,
                'applicant-2-id' => $application->people->last()->id,
                'application-type' => (string) ApplicationType::consumerJoint(),
                'loan-type' => (string) LoanType::unsecured(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonFragment([
            'message' => 'Successful Service call.',
        ]);

    tap($pdPrimaryPerson->refresh(), function (PrivacyDisclosure $privacyDisclosure) use ($application) {
        expect($privacyDisclosure->status)->toBe(PrivacyDisclosureStatus::Void);
        expect($application->primaryApplicant()->privacyDisclosure)->toBeEmpty();
    });

    expect($application->secondaryPerson()->privacyDisclosure)->toBeEmpty();
});

dataset('consumerIndividualProvider', function () {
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
});

dataset('commercialEntityPartnershipProvider', function () {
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
});

dataset('commercialIndividualTrusteeProvider', function () {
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
});

dataset('commercialCompanyTrusteeProvider', function () {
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
});

dataset('consumerIndividualNbsProvider', function () {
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
});

dataset('consumerJointAppProvider', function () {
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
});
