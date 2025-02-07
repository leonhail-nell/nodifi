<?php

declare(strict_types=1);

use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use Laravel\Passport\Passport;

use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;
use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertTrue;

uses(TenantedTestCase::class);

it('changes the application type', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual->value,
            'isForBusinessUse' => true,
            'loanType' => LoanType::unsecured(),
        ],
    )->assertNoContent();

    assertEquals(ApplicationType::commercialSoleTrader(), $application->refresh()->type);
});

it('only requires the business use and loan type parameter when needed', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Business,
            'loanType' => LoanType::unsecured(),
        ],
    )->assertNoContent();

    assertEquals(ApplicationType::commercialCompany(), $application->refresh()->type);
});

it('requires a valid applicant type', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => 'Beep Boop',
            'loanType' => LoanType::unsecured(),
        ],
    )
        ->assertUnprocessable()
        ->assertValidationFields('type');
});

it('requires for business use for individual applications', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'loanType' => LoanType::unsecured(),
        ],
    )
        ->assertUnprocessable()
        ->assertValidationFields('isForBusinessUse');
});

it('forbids changing application type when application is closed', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    $application->update([
        'status' => ApplicationStatus::closedWon(),
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'loanType' => LoanType::unsecured(),
            'isForBusinessUse' => true,
        ],
    )
        ->assertForbidden();
});

it('can change secondary applicant into primary applicant', function () {
    $application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    $primary = $application->primaryApplicant();
    $secondary = $application->secondaryPerson();

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'loanType' => LoanType::unsecured(),
            'isForBusinessUse' => false,
            'primaryPerson' => $secondary->id,
            'secondaryPerson' => $primary->id,
            'secondaryPersonRole' => Part::applicant()->value,
        ],
    )
        ->assertNoContent();

    assertEquals($secondary->id, $application->refresh()->primaryApplicant()->id);
});

it('can change secondary applicant into non-borrowing spouse', function () {
    $application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    $primary = $application->primaryApplicant();
    $secondary = $application->secondaryPerson();

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'loanType' => LoanType::unsecured(),
            'isForBusinessUse' => false,
            'primaryPerson' => $primary->id,
            'secondaryPerson' => $secondary->id,
            'secondaryPersonRole' => Part::nonBorrowingSpouse()->value,
        ],
    )
        ->assertNoContent();

    assertTrue($secondary->refresh()->isNonBorrower());
});

it('requires loan type', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'isForBusinessUse' => true,
        ],
    )
        ->assertUnprocessable()
        ->assertValidationFields('loanType');
});

it('requires a valid loan type', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'isForBusinessUse' => true,
            'loanType' => null,
        ],
    )
        ->assertUnprocessable()
        ->assertValidationFields('loanType');
});

it('creates a new primary applicant', function () {
    $application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    $secondary = $application->secondaryPerson();

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'isForBusinessUse' => true,
            'loanType' => LoanType::assetFinance(),
            'primaryPerson' => null,
            'secondaryPerson' => $secondary->id,
            'secondaryPersonRole' => Part::applicant()->value,
        ],
    )->assertNoContent();

    assertEquals($application->refresh()->people->count(), 3);
});

it('requires secondary applicant role', function () {
    $application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    $primary = $application->primaryApplicant();
    $secondary = $application->secondaryPerson();

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'isForBusinessUse' => true,
            'loanType' => LoanType::assetFinance(),
            'primaryPerson' => $primary->id,
            'secondaryPerson' => $secondary->id,
        ],
    )
        ->assertUnprocessable()
        ->assertValidationFields('secondaryPersonRole');
});

it('removes primary and secondary applicants for business application', function () {
    $application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    $primary = $application->primaryApplicant();
    $secondary = $application->secondaryPerson();

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Business,
            'isForBusinessUse' => true,
            'loanType' => LoanType::assetFinance(),
            'primaryPerson' => $primary->id,
            'secondaryPerson' => $secondary->id,
            'secondaryPersonRole' => Part::applicant()->value,
        ],
    );

    assertEquals($application->refresh()->primaryApplicant(), null);
    assertEquals($application->refresh()->secondaryPerson(), null);
});

it('can create new people for application', function () {
    $application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    $primary = $application->primaryApplicant();
    $secondary = $application->secondaryPerson();

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'isForBusinessUse' => false,
            'loanType' => LoanType::assetFinance(),
            'primaryPerson' => null,
            'secondaryPerson' => null,
            'secondaryPersonRole' => Part::applicant()->value,
        ],
    )->assertNoContent();

    assertEquals($application->refresh()->people->count(), 4);
});

it('requires valid primary person', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'isForBusinessUse' => false,
            'loanType' => LoanType::unsecured(),
            'primaryPerson' => 'Hoo ha!',
        ],
    )
        ->assertUnprocessable()
        ->assertValidationFields('primaryPerson');
});

it('only requires secondary person role when it is needed', function () {
    $application = Application::factory()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'isForBusinessUse' => true,
            'loanType' => LoanType::assetFinance(),
            'primaryPerson' => null,
            'secondaryPerson' => null,
            'secondaryPersonRole' => null,
        ],
    )->assertNoContent();

    assertEquals($application->refresh()->people->count(), 1);
});

it('can change application from individual to commercial application', function () {
    $application = Application::factory()->commercialIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Commercial,
            'isForBusinessUse' => true,
            'loanType' => LoanType::assetFinance(),
            'primaryPerson' => null,
            'secondaryPerson' => null,
            'secondaryPersonRole' => null,
        ],
    )->assertNoContent();

    assertEquals($application->refresh()->applicationType(), ApplicationType::commercialLending()->value);
});

it('requires to be an accepted business for individual co-pilot applications', function () {
    $application = Application::factory()->coPilotApplication()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Individual,
            'isForBusinessUse' => false,
            'loanType' => LoanType::unsecured(),
        ],
    )
        ->assertUnprocessable()
        ->assertValidationFields('isForBusinessUse');
});

it('prevents setting type to commercial for a co-pilot application', function () {
    $application = Application::factory()->coPilotApplication()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Commercial,
            'isForBusinessUse' => true,
            'loanType' => LoanType::unsecured(),
        ],
    )
        ->assertUnprocessable()
        ->assertValidationFields('type');
});

it('successfully updates to secured business for a co-pilot application', function () {
    $application = Application::factory()->coPilotApplication()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => ApplicationFormType::Business,
            'isForBusinessUse' => true,
            'loanType' => LoanType::assetFinance(),
        ],
    )->assertNoContent();

    expect($application->refresh())
        ->applicationType()->toBe(ApplicationType::commercialCompany()->value);
});
