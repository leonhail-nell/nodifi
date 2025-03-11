<?php

declare(strict_types=1);

use App\Actions\Referral\CreateReferral;
use App\Data\Referral\ReferralData;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Enums\ReferralType;
use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Lead\Created as LeadCreated;
use App\Http\Requests\Pages\CreateTickFlickRequest;
use App\Leads\Enum\State;
use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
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
    it('creates application and lead with correct data for old inertia requests', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referralHub = ReferralHub::factory()
            ->open()
            ->create([
                'trigger_assister_submission' => true,
                'supports_co_pilot' => true,
            ]);

        $payload = ReferralData::fromCreateTickFlickRequest(
            CreateTickFlickRequest::create('/', 'POST', [
                'group_id' => $this->actor->groups->first()->id,
                'owner_user_id' => $this->actor->id,
                'loan_type' => 'Asset Finance',
                'application_type' => 'Consumer - Individual',
                'finance_for_business_purposes' => 'No',
                'person_1_first_name' => 'Basil',
                'person_1_last_name' => 'Fawlty',
                'person_1_email' => 'a@a.com',
                'person_1_mobile' => '0400000000',
                'person_1_other_phone' => '0411111111',
                'notes' => str_pad('', 100, 'z'),
            ])
        );

        $this->action->__invoke($payload);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();

        expect($application)
            ->group->id->toBe($this->actor->groups->first()->id)
            ->owner->id->toBe($this->actor->id)
            ->referred_to_id->toBe($referralHub->id)
            ->referred_by_id->toBeNull();

        expect($lead)
            ->application_id->toBe($application->id)
            ->application_type->toBe(ApplicationType::consumerIndividual())
            ->loan_type->toBe(LoanType::assetFinance()->value)
            ->form->toBe(Form::tickNFlick())
            ->form_version->toBe(1)
            ->finance_for_business_purposes->toBe('No')
            ->person_1_first_name->toBe('Basil')
            ->person_1_last_name->toBe('Fawlty')
            ->person_1_email->toBe('a@a.com')
            ->person_1_mobile->toBe('0400000000')
            ->person_1_other_phone->toBe('0411111111')
            ->notes->toBe(str_pad('', 100, 'z'));

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('creates application and lead when sending to a referral hub who does not support assister submissions', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referralHub = ReferralHub::factory()
            ->create();

        $referralHubOwner = User::factory()
            ->groupAppManager()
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
            $referralHub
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

    it('creates a co-pilot application when receiving the correct new referral request for a supported referral hub', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referralHub = ReferralHub::factory()
            ->create([
                'supports_co_pilot' => true,
                'trigger_assister_submission' => true,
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
                'submissionNotes' => 'This is a test note',
                'employerName' => null,
                'hasClientsConsent' => true,
                'referralType' => ReferralType::CoPilot->value,
            ])->setUserResolver(fn () => $this->actor),
            $referralHub
        );

        $this->action->__invoke($payload);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();
        $loan = $application->loan;

        expect($application)
            ->group->id->toBe($this->actor->defaultGroup->id)
            ->owner->id->toBe($this->actor->id)
            ->referredBy->id->toBe($this->actor->id)
            ->referredTo->id->toBe($referralHub->id);

        expect($lead)
            ->application_id->toBe($application->id)
            ->application_type->toBe(ApplicationType::commercialCompany())
            ->loan_type->toBe(LoanType::assetFinance()->value)
            ->form->toBe(Form::afxCoPilot())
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

        expect($loan)
            ->loan_type->toBe(LoanType::assetFinance()->value)
            ->finance_for_business_purposes->toBe('Yes');

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('creates an application when receiving the correct new referral request for assister submission supported referral hub', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $referralHub = ReferralHub::factory()
            ->create([
                'trigger_assister_submission' => true,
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
                'submissionNotes' => 'This is a test note',
                'employerName' => null,
                'hasClientsConsent' => true,
                'referralType' => ReferralType::TickFlick->value,
            ])->setUserResolver(fn () => $this->actor),
            $referralHub
        );

        $this->action->__invoke($payload);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();

        expect($application)
            ->group->id->toBe($this->actor->defaultGroup->id)
            ->owner->id->toBe($this->actor->id)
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
            ->create([
                'trigger_assister_submission' => true,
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
            $referralHub
        );

        $this->action->__invoke($payload);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();

        expect($application)
            ->group->id->toBe($this->actor->defaultGroup->id)
            ->owner->id->toBe($this->actor->id)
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
            ->groupAppManager()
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
            ->groupAppManager()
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
            $referralHub
        );

        $this->action->__invoke($payload);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();

        expect($lead->finance_for_business_purposes)->toBe(YesNo::Yes->value);
    });
});
