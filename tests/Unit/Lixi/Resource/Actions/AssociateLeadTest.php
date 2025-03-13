<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Lixi\Actions\AssociateLead;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Support\Facades\Request;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('associates a lead with an application', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-tnf-company')))
        ->setReferralType(Form::tickNFlick());

    $this->invokeAction(AssociateLead::class, $traveler);

    expect($traveler->getApplication()->lead)->not->toBeNull();
});

it('correctly sets person part when application is company', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-tnf-company')))
        ->setReferralType(Form::tickNFlick());

    $this->invokeAction(AssociateLead::class, $traveler);

    expect($traveler->getApplication()->lead->person_1_part)->toBe(Part::director()->value);
});

it('correctly sets person part when application is individual', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440-tnf')))
        ->setReferralType(Form::tickNFlick());

    $this->invokeAction(AssociateLead::class, $traveler);

    expect($traveler->getApplication()->lead->person_1_part)->toBe(Part::applicant()->value);
});

it('will trigger creation of the lead when the application is associated with a referralHub', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440-tnf')))
        ->setReferralType(Form::tickNFlick())
        ->setReferralHub(ReferralHub::factory()->create());

    $this->invokeAction(AssociateLead::class, $traveler);

    expect($traveler->getApplication()->lead->person_1_part)->toBe(Part::applicant()->value);
});

it('handles company applicant only having a mobile office phone', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-8706-asset-finance-referral')))
        ->setReferralType(Form::tickNFlick());

    $this->invokeAction(AssociateLead::class, $traveler);
})->throwsNoExceptions();

it('handles each of the loan types when submitting', function (?string $setLoanValue, YesNo $businessPurposes, string $loanType) {
    $hub = ReferralHub::factory()->create();

    $traveller = LixiTraveler::make()
        ->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-8949-sole-trader')))
        ->setReferralHub($hub)
        ->setReferralType(Form::myCrmTickFlick());

    $associateLead = new AssociateLead(Request::create('', 'POST', [
        'referralHubId' => $hub->id,
        'referralTypeId' => null,
        'loans' => [
            'loanType' => $setLoanValue,
        ],
    ]));
    $associateLead($traveller, fn () => null);

    expect($traveller->getApplication()->lead)
        ->form->toBe(Form::myCrmTickFlick())
        ->loan_type->toBe($loanType)
        ->finance_for_business_purposes->toBe($businessPurposes->value);

    $this->invokeAction(AssociateLead::class, $traveller);
})->with([
    'Commercial Asset' => ['CommercialAsset', YesNo::Yes, 'Asset Finance'],
    'Consumer Asset' => ['ConsumerAsset', YesNo::No, 'Asset Finance'],
    'Business Funding' => ['BusinessFunding', YesNo::Yes,  'Unsecured'],
    'Personal Loan' => ['PersonalLoan', YesNo::No, 'Unsecured'],
    'Novated Lease' => ['NovatedLease', YesNo::No, 'Novated Lease'],
    'Handles Null' => [null, YesNo::No, 'Asset Finance'],
]);

it('throws a validation exception when the lead details are missing', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440-missing-first-name')))
        ->setReferralType(Form::tickNFlick());

    $this->invokeAction(AssociateLead::class, $traveler);
})->throws(ValidationException::class);

it('handles fallback of a trust applicant without trustee information', function () {
    $traveler = LixiTraveler::make()
        ->setApplication(Application::factory()->create())
        ->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-20985-asset-finance-referral')))
        ->setReferralHub(ReferralHub::factory()->create())
        ->setReferralType(Form::myCrmCoPilot());

    $this->invokeAction(AssociateLead::class, $traveler);

    expect($traveler->getApplication())
        ->lead->application_type->toEqual(ApplicationType::consumerIndividual());
});

it('marks lead as already expanded to prevent duplicate loan creation', function () {
    $traveler = LixiTraveler::make()
        ->setApplication(Application::factory()->create())
        ->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-tnf-company')))
        ->setReferralType(Form::tickNFlick());

    $this->invokeAction(AssociateLead::class, $traveler);

    expect($traveler->getApplication())
        ->lead->expanded->toBe(1);
});
