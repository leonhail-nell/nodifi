<?php

declare(strict_types=1);

use App\Actions\Referral\CreateReferral;
use App\Data\Referral\ReferralData;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Enums\ReferralType;
use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Lead\Created as LeadCreated;
use App\Leads\Enum\State;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\PartnerPortal\Referrals\Http\Requests\CreateReferralRequest;
use App\ReferralHubs\Http\Requests as ReferralHubRequests;
use App\User;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Actions');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->action = app(CreateReferral::class);
});

describe(CreateReferral::class, function () {
    it('creates application and lead when sending to a referral hub who does not support assister submissions', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referralHub = ReferralHub::factory()
            ->create();

        $referralHubOwner = User::factory()
            ->groupAppManager()->active()
            ->hasAttached($referralHub->group)
            ->create([
                'default_group_id' => $referralHub->group_id,
            ]);

        $payload = ReferralData::fromCreateReferralRequest(
            CreateReferralRequest::create('/', 'POST', [
                'referralHubId' => $referralHub->id,
                'isForBusiness' => true,
                'loanAmount' => 25_000,
                'loanPurpose' => Purchase::primeMover()->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'email' => 'john@doe.com',
                'employerName' => null,
                'submissionNotes' => 'This is a test note',
                'hasClientsConsent' => true,
            ])->setUserResolver(fn () => $this->actor),
            $referralHub->group
        );

        $this->action->__invoke($payload);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();

        expect($application)
            ->group->id->toBe($referralHub->group->id)
            ->owner->id->toBe($referralHubOwner->id)
            ->referredBy->id->toBe($this->actor->id)
            ->referredTo->id->toBe($referralHub->id);

        expect($lead)
            ->application_id->toBe($application->id)
            ->application_type->toBe(ApplicationType::commercialCompany())
            ->loan_type->toBe(LoanType::assetFinance()->value)
            ->form->toBe(Form::afxTickFlick())
            ->form_version->toBe(1)
            ->finance_for_business_purposes->toBe('Yes')
            ->person_1_first_name->toBe('John')
            ->person_1_last_name->toBe('Doe')
            ->person_1_email->toBe('john@doe.com')
            ->person_1_mobile->toBe('0412345678')
            ->purchase_1_purchase_price->toBe(25_000.0)
            ->purchase_1_kind->toBe(Purchase::primeMover()->value)
            ->notes->toBe('This is a test note')
            ->employer_name->toBe('')
            ->client_permission_given->toBe(true);

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('will set the correct loan type from the create referral request', function (YesNo $isForBusiness, ?string $loanPurpose, string $expectedLoanType, callable $expectedApplicationType) {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referralHub = ReferralHub::factory()
            ->create();

        $gam = User::factory()
            ->groupAppManager()->active()
            ->hasAttached($referralHub->group)
            ->create([
                'default_group_id' => $referralHub->group_id,
            ]);

        $payload = ReferralData::fromCreateReferralRequest(
            CreateReferralRequest::create('/', 'POST', [
                'referralHubId' => $referralHub->id,
                'isForBusiness' => $isForBusiness->value,
                'loanAmount' => 25_000,
                'loanPurpose' => $loanPurpose,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'email' => 'john@doe.com',
                'submissionNotes' => 'This is a test note',
                'employerName' => null,
                'hasClientsConsent' => true,
                'referralType' => ReferralType::TickFlick->value,
            ])->setUserResolver(fn () => $this->actor),
            $referralHub->group
        );

        $this->action->__invoke($payload);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();

        expect($application)
            ->group->id->toBe($referralHub->group_id)
            ->owner->id->toBe($gam->id)
            ->referredBy->id->toBe($this->actor->id)
            ->referredTo->id->toBe($referralHub->id);

        expect($lead)
            ->application_id->toBe($application->id)
            ->application_type->toBe($expectedApplicationType())
            ->loan_type->toBe($expectedLoanType)
            ->form->toBe(Form::afxTickFlick())
            ->form_version->toBe(1)
            ->finance_for_business_purposes->toBe($isForBusiness->value)
            ->person_1_first_name->toBe('John')
            ->person_1_last_name->toBe('Doe')
            ->person_1_email->toBe('john@doe.com')
            ->person_1_mobile->toBe('0412345678')
            ->purchase_1_purchase_price->toBe(25_000.0)
            ->purchase_1_kind->toBe($loanPurpose)
            ->notes->toBe('This is a test note')
            ->employer_name->toBe('')
            ->client_permission_given->toBe(true);

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    })->with([
        'For business with loan purpose' => [YesNo::Yes, '9-18', 'Asset Finance', fn () => ApplicationType::commercialCompany()],
        'Not for business with loan purpose' => [YesNo::No, '9-18', 'Asset Finance', fn () => ApplicationType::consumerIndividual()],
        'For business with no loan purpose' => [YesNo::Yes, null, 'Unsecured', fn () => ApplicationType::commercialCompany()],
        'Not for business with no loan purpose' => [YesNo::No,  null, 'Unsecured', fn () => ApplicationType::consumerIndividual()],
    ]);

    it('will handle the submission of a request which can update the state and external id on the lead', function (): void {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referralHub = ReferralHub::factory()
            ->create();

        $hubGAM = User::factory()
            ->groupAppManager()->active()
            ->hasAttached($referralHub->group)
            ->create([
                'default_group_id' => $referralHub->group_id,
            ]);

        $payload = ReferralData::fromHubCreateReferralRequest(
            ReferralHubRequests\CreateReferralRequest::create('/', 'POST', [
                'referral_hub_id' => $referralHub->id,
                'referral_loan_type' => ReferralHubLoanType::CommercialAsset->value,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john@doe.com',
                'mobile' => '0412345678',
                'external_id' => 'my-external-id',
                'state' => State::NSW->value,
                'amount' => 10000,
                'notes' => 'This is a test note',
            ])->setUserResolver(fn () => $this->actor),
            $this->actor
        );

        $this->action->__invoke($payload);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();

        expect($application)
            ->group->id->toBe($referralHub->group_id)
            ->owner->id->toBe($hubGAM->id)
            ->referredBy->id->toBe($this->actor->id)
            ->referredTo->id->toBe($referralHub->id);

        expect($lead)
            ->application_id->toBe($application->id)
            ->form->toBe(Form::afxTickFlick())
            ->form_version->toBe(1)
            ->finance_for_business_purposes->toBe(YesNo::Yes->value)
            ->loan_type->toBe(LoanType::assetFinance()->value)
            ->person_1_first_name->toBe('John')
            ->person_1_last_name->toBe('Doe')
            ->person_1_email->toBe('john@doe.com')
            ->person_1_mobile->toBe('0412345678')
            ->person_1_address_1_state->toBe(State::NSW->value)
            ->purchase_1_purchase_price->toBe(10_000.0)
            ->notes->toBe('This is a test note')
            ->external_id->toBe('my-external-id')
            ->employer_name->toBe('')
            ->client_permission_given->toBe(false);

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('saves novated leases as commercial loans', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referralHub = ReferralHub::factory()
            ->create();

        User::factory()
            ->groupAppManager()->active()
            ->hasAttached($referralHub->group)
            ->create([
                'default_group_id' => $referralHub->group_id,
            ]);

        $payload = ReferralData::fromCreateReferralRequest(
            CreateReferralRequest::create('/', 'POST', [
                'referralHubId' => $referralHub->id,
                'isForBusiness' => false,
                'loanAmount' => 25_000,
                'loanPurpose' => Purchase::motorVehicle()->value,
                'isNovatedLease' => true,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'email' => 'john@doe.com',
                'employerName' => null,
                'submissionNotes' => 'This is a test note',
                'hasClientsConsent' => true,
            ])->setUserResolver(fn () => $this->actor),
            $referralHub->group
        );

        $this->action->__invoke($payload);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();

        expect($lead->finance_for_business_purposes)->toBe(YesNo::Yes->value);
    });
});

it('creates a individual for the referring user in the broker group', function () {
    Event::fake([
        ApplicationCreated::class,
        LeadCreated::class,
    ]);

    $brokerGroup = Group::factory()->newcrm()->create();

    $introducerGroup = Group::factory()->afx()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $brokerUser = User::factory()
        ->groupAppManager()->active()
        ->hasAttached($brokerGroup)
        ->create([
            'default_group_id' => $brokerGroup->group_id,
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $introducerOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    app(CreateReferral::class)->__invoke(ReferralData::fromHubCreateReferralRequest(
        ReferralHubRequests\CreateReferralRequest::create('/', 'POST', [
            'referral_hub_id' => $referralHub->id,
            'referral_loan_type' => ReferralHubLoanType::CommercialAsset->value,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@doe.com',
            'mobile' => '0412345678',
            'external_id' => 'my-external-id',
            'state' => State::NSW->value,
            'amount' => 10000,
            'notes' => 'This is a test note',
        ])->setUserResolver(fn () => $introducerUser),
        $introducerUser,
    ));

    expect(Organisation::count())->toBeOne();

    expect(Organisation::first())
        ->id->toBe($introducerOrganisation->id)
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->introducer_group_id->toBe($introducerGroup->id);

    expect(Individual::count())->toBeOne();

    expect(Individual::first())
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->first_name->toBe($introducerUser->first_name)
        ->last_name->toBe($introducerUser->last_name)
        ->preferred_name->toBe($introducerUser->preferred_name)
        ->phone->value()->toBe($introducerUser->phone)
        ->email->toBe($introducerUser->email)
        ->is_sole_trader->toBeFalse();
});

it('creates an organisation for the referring user in the broker group if one does not exist', function () {
    Event::fake([
        ApplicationCreated::class,
        LeadCreated::class,
    ]);

    $brokerGroup = Group::factory()->newcrm()->create();

    $introducerGroup = Group::factory()->afx()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $brokerUser = User::factory()
        ->groupAppManager()->active()
        ->hasAttached($brokerGroup)
        ->create([
            'default_group_id' => $brokerGroup->group_id,
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    app(CreateReferral::class)->__invoke(ReferralData::fromHubCreateReferralRequest(
        ReferralHubRequests\CreateReferralRequest::create('/', 'POST', [
            'referral_hub_id' => $referralHub->id,
            'referral_loan_type' => ReferralHubLoanType::CommercialAsset->value,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@doe.com',
            'mobile' => '0412345678',
            'external_id' => 'my-external-id',
            'state' => State::NSW->value,
            'amount' => 10000,
            'notes' => 'This is a test note',
        ])->setUserResolver(fn () => $introducerUser),
        $introducerUser,
    ));

    expect(Organisation::count())->toBeOne();

    expect(Organisation::first())
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->introducer_group_id->toBe($introducerGroup->id);

    expect(Individual::count())->toBeOne();

    expect(Individual::first())
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->first_name->toBe($introducerUser->first_name)
        ->last_name->toBe($introducerUser->last_name)
        ->preferred_name->toBe($introducerUser->preferred_name)
        ->phone->value()->toBe($introducerUser->phone)
        ->email->toBe($introducerUser->email)
        ->is_sole_trader->toBeFalse();
});

it('does not create an individual for the referring user in the broker group does not use the internal CRM.', function () {
    Event::fake([
        ApplicationCreated::class,
        LeadCreated::class,
    ]);

    // This broker group does NOT use the internal CRM.
    $brokerGroup = Group::factory()->mycrm()->create();

    $introducerGroup = Group::factory()->afx()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $brokerUser = User::factory()
        ->groupAppManager()->active()
        ->hasAttached($brokerGroup)
        ->create([
            'default_group_id' => $brokerGroup->group_id,
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    app(CreateReferral::class)->__invoke(ReferralData::fromHubCreateReferralRequest(
        ReferralHubRequests\CreateReferralRequest::create('/', 'POST', [
            'referral_hub_id' => $referralHub->id,
            'referral_loan_type' => ReferralHubLoanType::CommercialAsset->value,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@doe.com',
            'mobile' => '0412345678',
            'external_id' => 'my-external-id',
            'state' => State::NSW->value,
            'amount' => 10000,
            'notes' => 'This is a test note',
        ])->setUserResolver(fn () => $introducerUser),
        $introducerUser,
    ));

    expect(Organisation::count())->toBe(0);

    expect(Individual::count())->toBe(0);
});

it('does not create an individual for the referring user in the broker group if one already exists.', function () {
    Event::fake([
        ApplicationCreated::class,
        LeadCreated::class,
    ]);

    $brokerGroup = Group::factory()->newcrm()->create();

    $introducerGroup = Group::factory()->afx()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $brokerUser = User::factory()
        ->groupAppManager()->active()
        ->hasAttached($brokerGroup)
        ->create([
            'default_group_id' => $brokerGroup->group_id,
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $introducerOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $introducerIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerUser
        ->individuals()
        ->save($introducerIndividual);

    app(CreateReferral::class)->__invoke(ReferralData::fromHubCreateReferralRequest(
        ReferralHubRequests\CreateReferralRequest::create('/', 'POST', [
            'referral_hub_id' => $referralHub->id,
            'referral_loan_type' => ReferralHubLoanType::CommercialAsset->value,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@doe.com',
            'mobile' => '0412345678',
            'external_id' => 'my-external-id',
            'state' => State::NSW->value,
            'amount' => 10000,
            'notes' => 'This is a test note',
        ])->setUserResolver(fn () => $introducerUser),
        $introducerUser,
    ));

    expect(Organisation::count())->toBe(1);

    expect(Organisation::first())
        ->id->toBe($introducerOrganisation->id)
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->introducer_group_id->toBe($introducerGroup->id);

    expect(Individual::count())->toBe(1);

    expect(Individual::first())
        ->id->toBe($introducerIndividual->id)
        ->owning_broker_group_id->toBe($brokerGroup->id);
});

it('creates a new individual for a user even if they exist in other broker groups', function () {
    Event::fake([
        ApplicationCreated::class,
        LeadCreated::class,
    ]);

    // One introducer group with many broker groups with referral hubs they can refer to.
    $brokerGroup = Group::factory()->newcrm()->create();
    $otherBrokerGroup = Group::factory()->newcrm()->create();
    $introducerGroup = Group::factory()->afx()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $brokerUser = User::factory()
        ->groupAppManager()->active()
        ->hasAttached($brokerGroup)
        ->create([
            'default_group_id' => $brokerGroup->group_id,
        ]);

    $otherBrokerUser = User::factory()
        ->groupAppManager()->active()
        ->hasAttached($otherBrokerGroup)
        ->create([
            'default_group_id' => $otherBrokerGroup->group_id,
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $otherReferralHub = ReferralHub::factory()
        ->create([
            'group_id' => $otherBrokerGroup->id,
        ]);

    $introducerOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create(['created_at' => now()->subMinute()]);

    $introducerIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['created_at' => now()->subMinute()]);

    $introducerUser
        ->individuals()
        ->attach($introducerIndividual);

    app(CreateReferral::class)->__invoke(ReferralData::fromHubCreateReferralRequest(
        ReferralHubRequests\CreateReferralRequest::create('/', 'POST', [
            'referral_hub_id' => $otherReferralHub->id,
            'referral_loan_type' => ReferralHubLoanType::CommercialAsset->value,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@doe.com',
            'mobile' => '0412345678',
            'external_id' => 'my-external-id',
            'state' => State::NSW->value,
            'amount' => 10000,
            'notes' => 'This is a test note',
        ])->setUserResolver(fn () => $introducerUser),
        $introducerUser,
    ));

    expect(Organisation::all())
        ->toHaveCount(2)
        ->get(0)->id->toBe($introducerOrganisation->id)
        ->get(0)->owning_broker_group_id->toBe($brokerGroup->id)
        ->get(0)->introducer_group_id->toBe($introducerGroup->id)
        ->get(1)->owning_broker_group_id->toBe($otherBrokerGroup->id)
        ->get(1)->introducer_group_id->toBe($introducerGroup->id);

    expect(Individual::all())
        ->toHaveCount(2)
        ->get(0)->id->toBe($introducerIndividual->id)
        ->get(0)->owning_broker_group_id->toBe($brokerGroup->id)
        ->get(1)->owning_broker_group_id->toBe($otherBrokerGroup->id);

    expect($introducerUser->refresh())
        ->individuals
        ->toHaveCount(2);
});

it('updates an individual for a user in the correct group when attached to other broker groups', function () {
    Event::fake([
        ApplicationCreated::class,
        LeadCreated::class,
    ]);

    // One introducer group with many broker groups with referral hubs they can refer to.
    $brokerGroup = Group::factory()->newcrm()->create();
    $otherBrokerGroup = Group::factory()->newcrm()->create();
    $introducerGroup = Group::factory()->afx()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $brokerUser = User::factory()
        ->groupAppManager()->active()
        ->hasAttached($brokerGroup)
        ->create([
            'default_group_id' => $brokerGroup->group_id,
        ]);

    $otherBrokerUser = User::factory()
        ->groupAppManager()->active()
        ->hasAttached($otherBrokerGroup)
        ->create([
            'default_group_id' => $otherBrokerGroup->group_id,
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $otherReferralHub = ReferralHub::factory()
        ->create([
            'group_id' => $otherBrokerGroup->id,
        ]);

    $introducerOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create(['created_at' => now()->subMinute()]);

    $introducerIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['created_at' => now()->subMinute()]);

    $otherIntroducerOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($otherBrokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create(['created_at' => now()->subMinute()]);

    $otherIntroducerIndividual = Individual::factory()
        ->ownedByBrokerGroup($otherBrokerGroup)
        ->create(['created_at' => now()->subMinute()]);

    $introducerUser
        ->individuals()
        ->attach([
            $introducerIndividual,
            $otherIntroducerIndividual,
        ]);

    app(CreateReferral::class)->__invoke(ReferralData::fromHubCreateReferralRequest(
        ReferralHubRequests\CreateReferralRequest::create('/', 'POST', [
            'referral_hub_id' => $otherReferralHub->id,
            'referral_loan_type' => ReferralHubLoanType::CommercialAsset->value,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@doe.com',
            'mobile' => '0412345678',
            'external_id' => 'my-external-id',
            'state' => State::NSW->value,
            'amount' => 10000,
            'notes' => 'This is a test note',
        ])->setUserResolver(fn () => $introducerUser),
        $introducerUser,
    ));

    expect(Organisation::all())
        ->toHaveCount(2)
        ->get(0)->id->toBe($introducerOrganisation->id)
        ->get(0)->owning_broker_group_id->toBe($brokerGroup->id)
        ->get(0)->introducer_group_id->toBe($introducerGroup->id)
        ->get(1)->id->toBe($otherIntroducerOrganisation->id)
        ->get(1)->owning_broker_group_id->toBe($otherBrokerGroup->id)
        ->get(1)->introducer_group_id->toBe($introducerGroup->id);

    expect(Individual::all())
        ->toHaveCount(2)
        ->get(0)->id->toBe($introducerIndividual->id)
        ->get(0)->owning_broker_group_id->toBe($brokerGroup->id)
        ->get(1)->id->toBe($otherIntroducerIndividual->id)
        ->get(1)->owning_broker_group_id->toBe($otherBrokerGroup->id);

    expect($introducerUser->refresh())
        ->individuals
        ->toHaveCount(2);
});
