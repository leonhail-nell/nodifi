<?php

declare(strict_types=1);

use App\Enablement\Enums\CoPilotStatus;
use App\Enums\Applications\ProductType;
use App\Enums\ReferralType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\AppLoanType;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns an application structure', function () {
    $application = Application::factory()->commercialEntity()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJsonStructure([
            'isDirectSubmissionSupported',
        ])
        ->assertJson([
            'ownerUsername' => 'testing.user',
            'ownerName' => 'testing.user',
            'type' => (string) AppLoanType::commercialAsset(),
            'applicationType' => (string) ApplicationType::commercialCompany(),
            'applicantType' => (string) ApplicantType::business(),
            'isCommercial' => true,
            'referralType' => ReferralType::CoPilot->value,
            'status' => (string) ApplicationStatus::draft(),
            'stage' => (string) ApplicationStage::active(),
        ]);
});

it('returns correct co-pilot referral flag when actor is not the referrer', function () {
    $application = Application::factory()->coPilotApplication()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'ownerUsername' => 'testing.user',
            'ownerName' => 'testing.user',
            'type' => (string) AppLoanType::commercialAsset(),
            'applicationType' => (string) ApplicationType::commercialCompany(),
            'applicantType' => (string) ApplicantType::business(),
            'isCommercial' => true,
            'isCoPilot' => true,
            'referralType' => ReferralType::CoPilot->value,
            'status' => (string) ApplicationStatus::draft(),
            'stage' => (string) ApplicationStage::active(),
            'applicationUserContext' => [
                'isCoPilotReferredBy' => false,
                'isEditApplicationDisabled' => false,
            ],
        ]);
});

it('returns correct co-pilot referral flag when actor is the referrer for the application', function () {
    $application = Application::factory()->coPilotApplication()->create([
        'owner_user_id' => $this->resolveActor('user'),
    ]);
    $actor = $application->referredBy;

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'ownerUsername' => 'testing.user',
            'ownerName' => 'testing.user',
            'type' => (string) AppLoanType::commercialAsset(),
            'applicationType' => (string) ApplicationType::commercialCompany(),
            'applicantType' => (string) ApplicantType::business(),
            'isCommercial' => true,
            'isCoPilot' => true,
            'locked' => false,
            'referralType' => ReferralType::CoPilot->value,
            'status' => (string) ApplicationStatus::draft(),
            'stage' => (string) ApplicationStage::active(),
            'coPilotStatus' => CoPilotStatus::NotSubmitted->value,
            'applicationUserContext' => [
                'isCoPilotReferredBy' => true,
                'isEditApplicationDisabled' => false,
            ],
        ]);
});

it('returns correct flags set when actor is the referrer for a locked application', function () {
    $application = Application::factory()->coPilotApplication()->review()->create([
        'owner_user_id' => $this->resolveActor('user'),
        'locked' => true,
    ]);
    $actor = $application->referredBy;

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'ownerUsername' => 'testing.user',
            'ownerName' => 'testing.user',
            'type' => (string) AppLoanType::commercialAsset(),
            'applicationType' => (string) ApplicationType::commercialCompany(),
            'applicantType' => (string) ApplicantType::business(),
            'isCommercial' => true,
            'isCoPilot' => true,
            'locked' => true,
            'referralType' => ReferralType::CoPilot->value,
            'status' => ApplicationStatus::review()->value,
            'coPilotStatus' => CoPilotStatus::Submitted->value,
            'applicationUserContext' => [
                'isCoPilotReferredBy' => true,
                'isEditApplicationDisabled' => true,
            ],
        ]);
});

it('determines whether the application can have its ownership changed by the user', function () {
    $application = Application::factory()
        ->coPilotApplication()
        ->review()
        ->create([
            'group_id' => Group::factory()->create([
                'crm' => null,
            ]),
            'owner_user_id' => $actor = $this->resolveActor('group_app_manager'),
        ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'ownerUsername' => 'testing.group_app_manager',
            'ownerName' => 'testing.group_app_manager',
            'type' => (string) AppLoanType::commercialAsset(),
            'applicationType' => (string) ApplicationType::commercialCompany(),
            'applicantType' => (string) ApplicantType::business(),
            'isCommercial' => true,
            'isCoPilot' => true,
            'locked' => false,
            'referralType' => ReferralType::CoPilot->value,
            'status' => ApplicationStatus::review()->value,
            'coPilotStatus' => CoPilotStatus::Submitted->value,
            'applicationUserContext' => [
                'isCoPilotReferredBy' => false,
                'isEditApplicationDisabled' => false,
                'isBankStatementsAvailable' => false,
                'canUpdateApplicationOwner' => true,
            ],
        ]);
});

it('will not allow the user to update ownership if user does not have accessible users', function () {
    $application = Application::factory()
        ->coPilotApplication()
        ->review()
        ->create([
            'group_id' => Group::factory()->create([
                'crm' => null,
            ]),
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'ownerUsername' => 'testing.user',
            'ownerName' => 'testing.user',
            'type' => (string) AppLoanType::commercialAsset(),
            'applicationType' => (string) ApplicationType::commercialCompany(),
            'applicantType' => (string) ApplicantType::business(),
            'isCommercial' => true,
            'isCoPilot' => true,
            'locked' => false,
            'referralType' => ReferralType::CoPilot->value,
            'status' => ApplicationStatus::review()->value,
            'coPilotStatus' => CoPilotStatus::Submitted->value,
            'applicationUserContext' => [
                'isCoPilotReferredBy' => false,
                'isEditApplicationDisabled' => false,
                'isBankStatementsAvailable' => false,
                'canUpdateApplicationOwner' => false,
            ],
        ]);
});

it('resolves the product type', function () {
    $application = Application::factory()->commercialEntity()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->loan->update([
        'product_type' => ProductType::InsurancePremiumFunding,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'productType' => ProductType::InsurancePremiumFunding->value,
        ]);
});

it('resolves the product type when not set', function () {
    $application = Application::factory()->commercialEntity()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->loan->update([
        'product_type' => null,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'productType' => ProductType::ChattelMortgageSSA->value,
        ]);
});

it('resolves the product type when not valid', function () {
    $application = Application::factory()->withLoan()->commercialLending()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->loan->update([
        'product_type' => null,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'productType' => null,
        ]);
});

it('returns a summation of all financed and upfront fees', function () {
    $application = Application::factory()->withLoan()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->loan->update([
        'actual_bank_fees' => 1000,
        'bank_fees_financed' => true,
        'actual_risk_fee' => 2000,
        'risk_fee_financed' => true,
        'actual_ppsr_fee' => 10,
        'ppsr_fee_financed' => false,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(
            fn (TestResponse $response) => expect($response->json('loan'))
                ->totalFinancedFees->value->toBe('3000.00')
                ->totalUpfrontFees->value->toBe('10.00')
        );
});

it('allows standalone CRM users to update the application owner', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->owned($actor = User::factory()->newcrm()->admin()->create())
        ->create([
            'group_id' => $actor->defaultGroup->id,
        ]);

    actingAs($actor)
        ->getJson(route('api.v2.applications.show', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->dump()
        ->tap(
            fn (TestResponse $response) => expect($response->json())
                ->applicationUserContext->canUpdateApplicationOwner->toBeTrue()
        );
});

describe('activity log view tracking', function () {
    it('records an activity log entry when a newcrm user views an application', function () {
        $actor = User::factory()->newcrm()->create();
        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create([
                'group_id' => $actor->defaultGroup->id,
            ]);

        actingAs($actor)
            ->getJson(route('api.v2.applications.show', [
                'application' => $application->guid,
            ]))
            ->assertOk();

        $activity = \Spatie\Activitylog\Models\Activity::query()
            ->where('event', 'viewed')
            ->where('subject_type', $application->getMorphClass())
            ->where('subject_id', $application->id)
            ->where('causer_id', $actor->id)
            ->first();

        expect($activity)
            ->not->toBeNull()
            ->description->toBe('Application viewed');
    });

    it('records an activity log entry when a non-newcrm user views an application', function () {
        $application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.show', [
            'application' => $application->guid,
        ]))
            ->assertOk();

        $activity = \Spatie\Activitylog\Models\Activity::query()
            ->where('event', 'viewed')
            ->where('subject_type', $application->getMorphClass())
            ->where('subject_id', $application->id)
            ->where('causer_id', $actor->id)
            ->first();

        expect($activity)
            ->not->toBeNull()
            ->description->toBe('Application viewed');
    });

    it('records multiple views as separate activity log entries', function () {
        $actor = User::factory()->newcrm()->create();
        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create([
                'group_id' => $actor->defaultGroup->id,
            ]);

        actingAs($actor)
            ->getJson(route('api.v2.applications.show', ['application' => $application->guid]))
            ->assertOk();

        $this->travel(1)->minute();

        actingAs($actor)
            ->getJson(route('api.v2.applications.show', ['application' => $application->guid]))
            ->assertOk();

        $activities = \Spatie\Activitylog\Models\Activity::query()
            ->where('event', 'viewed')
            ->where('subject_type', $application->getMorphClass())
            ->where('subject_id', $application->id)
            ->where('causer_id', $actor->id)
            ->get();

        expect($activities)->toHaveCount(2);
    });
});
