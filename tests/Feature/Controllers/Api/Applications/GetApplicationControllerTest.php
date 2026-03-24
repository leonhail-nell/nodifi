<?php

declare(strict_types=1);

use App\Enablement\Enums\CoPilotStatus;
use App\Enums\Applications\ProductType;
use App\Enums\AuState;
use App\Enums\Crm;
use App\Enums\ReferralType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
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
            'status' => (string) ApplicationStatus::new(),
            'stage' => (string) ApplicationStage::new(),
        ]);
});

it('returns the enquiry reference', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
        'enquiry_reference' => 'AB-2345',
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'enquiryReference' => 'AB-2345',
        ]);
});

it('returns an empty enquiry reference when not set', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->update(['enquiry_reference' => null]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'enquiryReference' => '',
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
            'status' => (string) ApplicationStatus::new(),
            'stage' => (string) ApplicationStage::new(),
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
            'status' => (string) ApplicationStatus::new(),
            'stage' => (string) ApplicationStage::new(),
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
        ->tap(
            fn (TestResponse $response) => expect($response->json())
                ->applicationUserContext->canUpdateApplicationOwner->toBeTrue()
        );
});

it('returns null introducer details when application has no referrer', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'introducerDetails' => null,
        ]);
});

it('returns null introducer details when the group does not have new CRM access', function () {
    $referrer = User::factory()->withDefaultGroup()->active()->create();

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
        'group_id' => $actor->defaultGroup->id,
        'referred_by_id' => $referrer->id,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'introducerDetails' => null,
        ]);
});

it('returns introducer details when application has a referrer', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->forceFill(['crm' => Crm::NewCRM])->save();

    $referrer = User::factory()->withDefaultGroup()->active()->create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'phone' => '0400000000',
        'email' => 'jane@example.com',
    ]);

    $referrerGroup = $referrer->defaultGroup;
    $referrerGroup->update([
        'phone' => '0732001234',
        'email' => 'group@example.com',
        'address' => '100 Queen Street',
        'suburb' => 'Brisbane',
        'state' => AuState::QLD,
        'postcode' => '4000',
    ]);

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'referred_by_id' => $referrer->id,
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($actor->defaultGroup)
        ->create();
    $referrer->individuals()->attach($individual);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'introducerDetails' => [
                'introducer' => [
                    'name' => 'Jane Doe',
                    'phone' => '0400000000',
                    'email' => 'jane@example.com',
                    'crmId' => $individual->id,
                ],
                'organisation' => [
                    'phone' => '0732001234',
                    'email' => 'group@example.com',
                    'address' => '100 Queen Street, Brisbane, Queensland 4000',
                ],
            ],
        ]);
});

it('returns organisation crmId when organisation exists for the referring group', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->forceFill(['crm' => Crm::NewCRM])->save();

    $referrer = User::factory()->withDefaultGroup()->active()->create();

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'referred_by_id' => $referrer->id,
    ]);

    $organisation = Organisation::factory()
        ->introducesAsGroup($referrer->defaultGroup)
        ->ownedByBrokerGroup($actor->defaultGroup)
        ->create();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(
            fn (TestResponse $response) => expect($response->json('introducerDetails.organisation.crmId'))
                ->toBe($organisation->id)
        );
});

it('returns introducer support when application has a referred by support user', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->forceFill(['crm' => Crm::NewCRM])->save();

    $referrer = User::factory()->withDefaultGroup()->active()->create();
    $referrerGroup = $referrer->defaultGroup;

    $supportUser = User::factory()->active()->create([
        'first_name' => 'Support',
        'last_name' => 'Person',
        'phone' => '0411111111',
        'email' => 'support@example.com',
    ]);
    $referrerGroup->users()->attach($supportUser);

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'referred_by_id' => $referrer->id,
        'referred_by_support_id' => $supportUser->id,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(
            fn (TestResponse $response) => expect($response->json('introducerDetails.introducerSupport'))
                ->name->toBe('Support Person')
                ->phone->toBe('0411111111')
                ->email->toBe('support@example.com')
        );
});

it('returns null introducer support when no support user is set', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->forceFill(['crm' => Crm::NewCRM])->save();

    $referrer = User::factory()->withDefaultGroup()->active()->create();

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'referred_by_id' => $referrer->id,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'introducerDetails' => [
                'introducerSupport' => null,
            ],
        ]);
});

it('returns partner split for AFX group', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->forceFill(['crm' => Crm::NewCRM])->save();

    $referrerGroup = Group::factory()->afx()->create();
    $referrer = User::factory()->active()->create([
        'default_group_id' => $referrerGroup->id,
    ]);
    $referrerGroup->users()->attach($referrer);

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'referred_by_id' => $referrer->id,
    ]);

    $application->loan->update(['actual_partner_split' => 1500.50]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(
            fn (TestResponse $response) => expect($response->json('introducerDetails.organisation.partnerSplit'))
                ->toBe(1500.5)
        );
});

it('returns null partner split for non-AFX group', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->forceFill(['crm' => Crm::NewCRM])->save();

    $referrer = User::factory()->withDefaultGroup()->active()->create();

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'referred_by_id' => $referrer->id,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'introducerDetails' => [
                'organisation' => [
                    'partnerSplit' => null,
                ],
            ],
        ]);
});

it('falls back to introducer phone from user settings when user phone is empty', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->forceFill(['crm' => Crm::NewCRM])->save();

    $referrer = User::factory()->withDefaultGroup()->active()->create([
        'phone' => '',
    ]);
    $referrer->userSetting()->update(['introducer_phone' => '0499999999']);

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'referred_by_id' => $referrer->id,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(
            fn (TestResponse $response) => expect($response->json('introducerDetails.introducer.phone'))
                ->toBe('0499 999 999')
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
