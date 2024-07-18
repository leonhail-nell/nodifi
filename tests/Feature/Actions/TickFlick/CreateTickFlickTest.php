<?php

declare(strict_types=1);

use App\Actions\TickFlick\CreateTickFlick;
use App\Data\TickFlick\TickFlickData;
use App\Enums\ReferralType;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Lead\Created as LeadCreated;
use App\Http\Requests\Pages\CreateTickFlickRequest;
use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\PartnerPortal\Referrals\Http\Requests\CreateReferralRequest;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Actions');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->referralHub = ReferralHub::factory()
        ->for($this->actor->defaultGroup)
        ->create();

    $this->referralHub->group->users->first()->userSetting->update(['can_execute_referral_hub_agreement' => true]);

    $this->action = app(CreateTickFlick::class);
});

describe(CreateTickFlick::class, function () {
    it('creates application and lead with correct data for old inertia requests', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $payload = TickFlickData::fromCreateTickFlickRequest(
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
            ->referredBy->toBeNull();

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

    it('creates application and lead with correct data for new referral request', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $payload = TickFlickData::fromCreateReferralRequest(
            CreateReferralRequest::create('/', 'POST', [
                'referralHubId' => $this->referralHub->id,
                'isForBusiness' => true,
                'loanAmount' => 25_000,
                'loanPurpose' => Purchase::primeMover()->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
                'mobileNumber' => '0412345678',
                'otherContactNumber' => '0882345678',
                'email' => 'john@doe.com',
                'employerName' => null,
                'submissionNotes' => 'This is a test note',
                'hasClientsConsent' => true,
            ])->setUserResolver(fn () => $this->actor),
            $this->referralHub
        );

        $this->action->__invoke($payload);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();
        $group = $this->referralHub->group;

        expect($application)
            ->group->id->toBe($group->id)
            ->owner->id->toBe($group->principals()->first()->id)
            ->referredBy->id->toBe($this->actor->id);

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
            ->person_1_other_phone->toBe('0882345678')
            ->purchase_1_purchase_price->toBe(25_000.0)
            ->purchase_1_kind->toBe(Purchase::primeMover()->value)
            ->notes->toBe('This is a test note')
            ->employer_name->toBe('')
            ->client_permission_given->toBe(true);

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });

    it('creates a co-pilot application when receiving the correct new referral request', function () {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $payload = TickFlickData::fromCreateReferralRequest(
            CreateReferralRequest::create('/', 'POST', [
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
                'employerName' => null,
                'hasClientsConsent' => true,
                'referralType' => ReferralType::CoPilot->value,
            ])->setUserResolver(fn () => $this->actor),
            $this->referralHub
        );

        $this->action->__invoke($payload);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();
        $group = $this->referralHub->group;

        expect($application)
            ->group->id->toBe($group->id)
            ->owner->id->toBe($group->principals()->first()->id)
            ->referredBy->id->toBe($this->actor->id);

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
            ->person_1_other_phone->toBe('0882345678')
            ->purchase_1_purchase_price->toBe(25_000.0)
            ->purchase_1_kind->toBe(Purchase::primeMover()->value)
            ->notes->toBe('This is a test note')
            ->employer_name->toBe('')
            ->client_permission_given->toBe(true);

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    });
});
