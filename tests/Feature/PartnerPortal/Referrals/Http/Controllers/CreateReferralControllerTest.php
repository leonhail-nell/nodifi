<?php

declare(strict_types=1);

use App\Enums\ReferralType;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Lead\Created as LeadCreated;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Money\Money;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use App\PartnerPortal\Referrals\Http\Controllers\CreateReferralController;
use App\User;

use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class)
    ->group('PartnerPortals');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->principal = $this->resolveActor('group_app_manager');

    $this->referralHub = ReferralHub::factory()
        ->for($this->principal->defaultGroup)
        ->create();
});

describe(CreateReferralController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.partner-portal.referrals.store'))
            ->assertUnauthorized();
    });

    it('allows the user to submit a commercial referral with a security', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $this->referralHub->id,
                'isForBusiness' => true,
                'loanAmount' => 25_000,
                'loanPurpose' => Purchase::primeMover()->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'submissionNotes' => 'This is a test note',
                'hasClientsConsent' => true,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->submittedTo->id->toBe($this->referralHub->id)
                ->submittedBy->id->toBe($this->actor->id)
                ->client->fullName->toBe('John Doe')
                ->client->mobile->toBe('0412345678')
                ->client->phone->toBe('0882345678')
                ->proposedLoanAmount->currency->toBe(Money::make(25_000)->toDollars())
                ->status->toBe(ApplicationStatus::draft()->value)
                ->notes->toBe('This is a test note')
                ->referralType->toBe(ReferralType::TickFlick->value)
                ->security->toBe(Purchase::primeMover()->label)
                ->isForBusiness->toBeTrue()
            );

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('allows the user to submit a consumer referral with a security', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $this->referralHub->id,
                'isForBusiness' => false,
                'loanAmount' => 12_000,
                'loanPurpose' => Purchase::motorbikeRoadRegistered()->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'submissionNotes' => 'This is a test note',
                'hasClientsConsent' => true,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->submittedTo->id->toBe($this->referralHub->id)
                ->submittedBy->id->toBe($this->actor->id)
                ->client->mobile->toBe('0412345678')
                ->client->phone->toBe('0882345678')
                ->client->fullName->toBe('John Doe')
                ->proposedLoanAmount->currency->toBe(Money::make(12_000)->toDollars())
                ->status->toBe(ApplicationStatus::draft()->value)
                ->notes->toBe('This is a test note')
                ->referralType->toBe(ReferralType::TickFlick->value)
                ->security->toBe(Purchase::motorbikeRoadRegistered()->label)
                ->isForBusiness->toBeFalse()
            );

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('allows the user to submit a novated lease referral', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $this->referralHub->id,
                'isForBusiness' => false,
                'loanAmount' => 12_000,
                'loanPurpose' => Purchase::motorVehicle()->value,
                'isNovatedLease' => true,
                'employerName' => 'Test Employer',
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'hasClientsConsent' => true,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->submittedTo->id->toBe($this->referralHub->id)
                ->submittedBy->id->toBe($this->actor->id)
                ->client->mobile->toBe('0412345678')
                ->client->phone->toBe('0882345678')
                ->client->fullName->toBe('John Doe')
                ->proposedLoanAmount->currency->toBe(Money::make(12_000)->toDollars())
                ->status->toBe(ApplicationStatus::draft()->value)
                ->referralType->toBe(ReferralType::TickFlick->value)
                ->security->toBe(Purchase::motorVehicle()->label)
                ->employerName->toBe('Test Employer')
                ->isForBusiness->toBeFalse()
            );

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('allows the user to submit a co-pilot referral', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $principal = User::factory()
            ->referralAgreementExecutor()
            ->groupAppManager()
            ->withDefaultGroup()
            ->create();

        $supportsCoPilot = ReferralHub::factory()
            ->for($principal->defaultGroup)
            ->create([
                'supports_co_pilot' => true,
            ]);

        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $supportsCoPilot->id,
                'isForBusiness' => true,
                'loanAmount' => 12_000,
                'loanPurpose' => null,
                'referralType' => ReferralType::CoPilot->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'hasClientsConsent' => true,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->submittedTo->id->toBe($supportsCoPilot->id)
                ->submittedBy->id->toBe($this->actor->id)
                ->client->mobile->toBe('0412345678')
                ->client->phone->toBe('0882345678')
                ->client->fullName->toBe('John Doe')
                ->proposedLoanAmount->currency->toBe(Money::make(12_000)->toDollars())
                ->status->toBe(ApplicationStatus::draft()->value)
                ->referralType->toBe(ReferralType::CoPilot->value)
                ->security->toBe('No')
                ->isForBusiness->toBeTrue()
            );

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('will handle a request when the employer name is null', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $this->referralHub->id,
                'isForBusiness' => false,
                'loanAmount' => 12_000,
                'loanPurpose' => Purchase::motorbikeRoadRegistered()->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'submissionNotes' => 'This is a test note',
                'hasClientsConsent' => true,
                'employerName' => null,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->submittedTo->id->toBe($this->referralHub->id)
                ->submittedBy->id->toBe($this->actor->id)
                ->client->mobile->toBe('0412345678')
                ->client->phone->toBe('0882345678')
                ->client->fullName->toBe('John Doe')
                ->proposedLoanAmount->currency->toBe(Money::make(12_000)->toDollars())
                ->status->toBe(ApplicationStatus::draft()->value)
                ->notes->toBe('This is a test note')
                ->referralType->toBe(ReferralType::TickFlick->value)
                ->security->toBe(Purchase::motorbikeRoadRegistered()->label)
                ->employerName->toBe('')
                ->isForBusiness->toBeFalse()
            );

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('prevents the user requesting a loan amount over greater or equal to 100 million', function () {
        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $this->referralHub->id,
                'isForBusiness' => false,
                'loanAmount' => 100_000_000,
                'loanPurpose' => Purchase::motorVehicle()->value,
                'isNovatedLease' => true,
                'employerName' => 'Test Employer',
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'hasClientsConsent' => true,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertBadRequest()
            ->assertValidationFields(
                'loanAmount',
            );
    });

    it('enforces the flag for a clients consent', function () {
        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $this->referralHub->id,
                'isForBusiness' => false,
                'loanAmount' => 12_000,
                'loanPurpose' => Purchase::motorVehicle()->value,
                'isNovatedLease' => true,
                'employerName' => 'Test Employer',
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'hasClientsConsent' => false,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertBadRequest()
            ->assertValidationFields(
                'hasClientsConsent',
            );
    });

    it('returns request validation errors for empty referral', function () {
        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [],
            $this->authenticateAs($this->actor)
        )
            ->assertBadRequest()
            ->assertValidationFields(
                'referralHubId',
                'loanAmount',
                'isForBusiness',
                'firstName',
                'lastName',
                'mobileNumber',
                'email',
                'hasClientsConsent',
            );
    });

    it('expects an employer name when the referral is for a novated lease', function () {
        postJson(
            route('api.v2.partner-portal.referrals.store'),
            ['isForBusiness' => false, 'loanPurpose' => Purchase::motorVehicle()->value, 'isNovatedLease' => true],
            $this->authenticateAs($this->actor)
        )
            ->assertBadRequest()
            ->assertValidationFields(
                'referralHubId',
                'loanAmount',
                'employerName',
                'firstName',
                'lastName',
                'mobileNumber',
                'email',
                'hasClientsConsent',
            );
    });

    it('prevents submitting a novated lease if the referral is for business use', function () {
        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $this->referralHub->id,
                'loanAmount' => 12_000,
                'employerName' => 'Test Employer',
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'hasClientsConsent' => true,
                'isForBusiness' => true,
                'loanPurpose' => Purchase::motorVehicle()->value,
                'isNovatedLease' => true,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertBadRequest()
            ->assertValidationFields(
                'isNovatedLease',
            );
    });

    it('prevents submitting a novated lease if the referral is not for a motor vehicle', function () {
        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $this->referralHub->id,
                'loanAmount' => 12_000,
                'employerName' => 'Test Employer',
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'hasClientsConsent' => true,
                'isForBusiness' => false,
                'loanPurpose' => Purchase::motorbikeRoadRegistered()->value,
                'isNovatedLease' => true,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertBadRequest()
            ->assertValidationFields(
                'isNovatedLease',
            );
    });

    it('prevents the use of a commercial security if for a consumer referral', function () {
        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'isForBusiness' => false,
                'loanAmount' => 1000,
                'loanPurpose' => Purchase::primeMover()->value,
                'hasClientsConsent' => true,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'email' => 'test@a.com',
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertBadRequest()
            ->assertValidationFields(
                'referralHubId',
                'loanPurpose',
            );
    });

    it('rejects a co-pilot referral if the selected hub does not support it', function () {
        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $this->referralHub->id,
                'isForBusiness' => true,
                'loanAmount' => 12_000,
                'loanPurpose' => null,
                'referralType' => ReferralType::CoPilot->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'hasClientsConsent' => true,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertBadRequest()
            ->assertValidationFields(
                'referralType',
            );
    });

    it('throws a runtime error if the selected hub does not have a group app manager', function () {
        withoutExceptionHandling();

        $noPrincipal = ReferralHub::factory()
            ->for(Group::factory()->create())
            ->create();

        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $noPrincipal->id,
                'isForBusiness' => true,
                'loanAmount' => 12_000,
                'loanPurpose' => null,
                'referralType' => ReferralType::CoPilot->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'hasClientsConsent' => true,
            ],
            $this->authenticateAs($this->actor)
        );
    })->throws(RuntimeException::class, 'Referral hub does not have any group app managers.');

    it('will not allow the selected referring person if not belongs to a referring partner', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referrer = User::factory()
            ->withDefaultGroup()
            ->create();

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $this->referralHub->id,
                'group_id' => $referrer->defaultGroup->id,
            ]);

        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'isForBusiness' => false,
                'loanAmount' => 12_000,
                'loanPurpose' => Purchase::motorbikeRoadRegistered()->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'submissionNotes' => 'This is a test note',
                'hasClientsConsent' => true,
                'employerName' => null,
                'groupId' => Group::factory()->create()->id,
                'referredById' => $referrer->id,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertBadRequest()
            ->assertValidationFields('groupId', 'referredById');
    });

    it('will not allow a referring partner that has no agreement with selected referral hub', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referrer = User::factory()
            ->withDefaultGroup()
            ->create();

        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'isForBusiness' => false,
                'loanAmount' => 12_000,
                'loanPurpose' => Purchase::motorbikeRoadRegistered()->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'submissionNotes' => 'This is a test note',
                'hasClientsConsent' => true,
                'employerName' => null,
                'groupId' => $referrer->default_group_id,
                'referredById' => $referrer->id,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertBadRequest()
            ->assertValidationFields(
                'groupId'
            );
    });

    it('will allow a user to create a referral for a customer if they belong to a referral hub', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referrer = User::factory()
            ->withDefaultGroup()
            ->create();

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $this->referralHub->id,
                'group_id' => $referrer->defaultGroup->id,
            ]);

        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'isForBusiness' => false,
                'loanAmount' => 12_000,
                'loanPurpose' => Purchase::motorbikeRoadRegistered()->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'submissionNotes' => 'This is a test note',
                'hasClientsConsent' => true,
                'employerName' => null,
                'groupId' => $referrer->default_group_id,
                'referredById' => $referrer->id,
            ],
            $this->authenticateAs($this->principal)
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->submittedBy->id->toBe($referrer->id)
            );

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('ignores a referral hub id if the referral is created from the referral hub manager', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referrer = User::factory()
            ->withDefaultGroup()
            ->create();

        $notMyHub = ReferralHub::factory()
            ->for(Group::factory()->create())
            ->create();

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $this->referralHub->id,
                'group_id' => $referrer->defaultGroup->id,
            ]);

        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'referralHubId' => $notMyHub->id,
                'isForBusiness' => false,
                'loanAmount' => 12_000,
                'loanPurpose' => Purchase::motorbikeRoadRegistered()->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'submissionNotes' => 'This is a test note',
                'hasClientsConsent' => true,
                'employerName' => null,
                'groupId' => $referrer->default_group_id,
                'referredById' => $referrer->id,
            ],
            $this->authenticateAs($this->principal)
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->submittedBy->id->toBe($referrer->id)
                ->submittedTo->id->not->toBe($notMyHub->id)
            );

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('fails if group id doesnt exist', function () {
        $referrer = User::factory()
            ->hasAttached($this->principal->defaultGroup)
            ->create([
                'default_group_id' => $this->principal->defaultGroup->id,
            ]);

        postJson(
            route('api.v2.partner-portal.referrals.store'),
            [
                'isForBusiness' => false,
                'loanAmount' => 12_000,
                'loanPurpose' => Purchase::motorbikeRoadRegistered()->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'submissionNotes' => 'This is a test note',
                'hasClientsConsent' => true,
                'employerName' => null,
                'groupId' => '123',
                'referredById' => $referrer->id,
            ],
            $this->authenticateAs($this->actor)
        )->assertBadRequest()
            ->assertValidationFields(
                'groupId',
                'referredById',
            );
    });
});
