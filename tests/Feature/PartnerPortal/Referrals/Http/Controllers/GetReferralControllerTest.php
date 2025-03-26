<?php

declare(strict_types=1);

use App\Enums\ReferralType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use App\PartnerPortal\Referrals\Http\Controllers\GetReferralController;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('PartnerPortals');

beforeEach(function () {
    Date::setTestNow('2023-08-09');

    $this->actor = $this->resolveActor('user');

    $this->referralHub = ReferralHub::factory()
        ->create();

    $this->principal = User::factory()
        ->referralAgreementExecutor()
        ->groupAppManager()
        ->hasAttached($this->referralHub->group)
        ->create([
            'default_group_id' => $this->referralHub->group->id,
        ]);

    $this->application = Application::factory()
        ->for($this->referralHub, 'referredTo')
        ->for($this->referralHub->group)
        ->for($this->actor, 'referredBy')
        ->for($this->principal, 'owner')
        ->withReferral([
            'notes' => 'This is a test note',
            'employer_name' => 'Joey Joe Joe',
            'client_permission_given' => true,
        ])
        ->create();

    $this->lead = $this->application->leads->first();
});

describe(GetReferralController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.partner-portal.referrals.show', [
            'application' => $this->application,
        ]))
            ->assertUnauthorized();
    });

    it('prevents the user seeing a referral they have not created within the same group', function () {
        $colleague = User::factory()
            ->active()
            ->hasAttached($this->actor->defaultGroup)
            ->create([
                'default_group_id' => $this->actor->defaultGroup->id,
            ]);

        getJson(
            route('api.v2.partner-portal.referrals.show', [
                'application' => $this->application,
            ]),
            $this->authenticateAs($colleague)
        )
            ->assertForbidden();
    });

    it('allows a group app manager to access a referral created within their specified group', function () {
        getJson(
            route('api.v2.partner-portal.referrals.show', [
                'application' => $this->application,
            ]),
            $this->authenticateAs($this->resolveActor('group_app_manager'))
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->applicationGuid->toBe($this->application->guid)
                ->submittedTo->id->toBe($this->referralHub->id)
                ->submittedBy->id->toBe($this->actor->id)
                ->client->fullName->toBe($this->lead->leadName)
                ->proposedLoanAmount->currency->toBe(Money::make($this->lead->purchase_1_purchase_price)->toDollars())
                ->status->toBe(ApplicationStatus::draft()->value)
                ->stage->toBe(ApplicationStage::active()->value)
                ->notes->toBe('This is a test note')
                ->employerName->toBe('Joey Joe Joe')
                ->referralType->toBe(ReferralType::TickFlick->value)
                ->isForBusiness->toBeFalse()
                ->createdAt->toBe($this->application->created_at->format(DATE_ATOM))
            );
    });

    it('allows a group app support to access a referral created within their specified group', function () {
        getJson(
            route('api.v2.partner-portal.referrals.show', [
                'application' => $this->application,
            ]),
            $this->authenticateAs($this->resolveActor('group_app_support'))
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->applicationGuid->toBe($this->application->guid)
                ->submittedTo->id->toBe($this->referralHub->id)
                ->submittedBy->id->toBe($this->actor->id)
                ->client->fullName->toBe($this->lead->leadName)
                ->proposedLoanAmount->currency->toBe(Money::make($this->lead->purchase_1_purchase_price)->toDollars())
                ->status->toBe(ApplicationStatus::draft()->value)
                ->stage->toBe(ApplicationStage::active()->value)
                ->notes->toBe('This is a test note')
                ->employerName->toBe('Joey Joe Joe')
                ->referralType->toBe(ReferralType::TickFlick->value)
                ->isForBusiness->toBeFalse()
                ->createdAt->toBe($this->application->created_at->format(DATE_ATOM))
            );
    });

    it('allows the user to see their own referrals', function () {
        getJson(
            route('api.v2.partner-portal.referrals.show', [
                'application' => $this->application,
            ]),
            $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->applicationGuid->toBe($this->application->guid)
                ->submittedTo->id->toBe($this->referralHub->id)
                ->submittedBy->id->toBe($this->actor->id)
                ->client->fullName->toBe($this->lead->leadName)
                ->proposedLoanAmount->currency->toBe(Money::make($this->lead->purchase_1_purchase_price)->toDollars())
                ->status->toBe(ApplicationStatus::draft()->value)
                ->stage->toBe(ApplicationStage::active()->value)
                ->notes->toBe('This is a test note')
                ->employerName->toBe('Joey Joe Joe')
                ->referralType->toBe(ReferralType::TickFlick->value)
                ->isForBusiness->toBeFalse()
                ->createdAt->toBe($this->application->created_at->format(DATE_ATOM))
            );
    });

    it('will allow the user to view referrals saved using the old owner/group assignment process', function () {
        $application = Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->actor, 'referredBy')
            ->for($this->actor, 'owner')
            ->for($this->actor->defaultGroup)
            ->withReferral([
                'notes' => 'This is a test note',
                'employer_name' => 'Joey Joe Joe',
                'client_permission_given' => true,
            ])
            ->create();

        $lead = $application->leads->first();

        getJson(
            route('api.v2.partner-portal.referrals.show', [
                'application' => $application,
            ]),
            $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->applicationGuid->toBe($application->guid)
                ->submittedTo->id->toBe($this->referralHub->id)
                ->submittedBy->id->toBe($this->actor->id)
                ->proposedLoanAmount->currency->toBe(Money::make($lead->purchase_1_purchase_price)->toDollars())
                ->status->toBe(ApplicationStatus::draft()->value)
                ->stage->toBe(ApplicationStage::active()->value)
                ->notes->toBe('This is a test note')
                ->employerName->toBe('Joey Joe Joe')
                ->referralType->toBe(ReferralType::TickFlick->value)
                ->isForBusiness->toBeFalse()
                ->createdAt->toBe($this->application->created_at->format(DATE_ATOM))
            );
    });

    it('will return a not found if the submission referredTo does not have a referral hub', function () {
        $application = Application::factory()
            ->for($this->referralHub->group)
            ->for($this->actor, 'referredBy')
            ->for($this->principal, 'owner')
            ->create();

        getJson(
            route('api.v2.partner-portal.referrals.show', [
                'application' => $application,
            ]),
            $this->authenticateAs($this->actor)
        )
            ->assertNotFound();
    });

    it('displays novated leases as consumer loans as these are not commercial from an AFX user perspective', function () {
        $this->application->lead->update([
            'finance_for_business_purposes' => YesNo::Yes->value,
            'loan_type' => LoanType::novatedLease()->value,
        ]);

        getJson(
            route('api.v2.partner-portal.referrals.show', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->assertJson([
                'isForBusiness' => false,
            ]);
    });

    it('allows the user to get a new style application if created by new co-pilot flow with no lead attached', function () {
        $application = Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->actor, 'referredBy')
            ->for($this->principal, 'owner')
            ->for($this->referralHub->group)
            ->commercialEntity()
            ->create();

        getJson(
            route('api.v2.partner-portal.referrals.show', [
                'application' => $application->guid,
            ]),
            $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->assertJson([
                'isForBusiness' => true,
                'referralType' => ReferralType::CoPilot->value,
            ]);
    });
});
