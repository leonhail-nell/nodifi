<?php

use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Lixi\Actions\AssociateLoan;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Support\Facades\Request;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('associates a loan with an application', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

    $this->invokeAction(AssociateLoan::class, $traveler);

    expect($traveler->getApplication()->loan)->not->toBeNull();
});

it('handles individual applicant', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

    $this->invokeAction(AssociateLoan::class, $traveler);

    expect($traveler->getApplication()->loan)
        ->kind_id->toBe(Kinds\Loan::individual()->value)
        ->finance_for_business_purposes->toBe('No');
});

it('handles company applicant', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-company-applicant')));

    $this->invokeAction(AssociateLoan::class, $traveler);

    expect($traveler->getApplication()->loan)
        ->kind_id->toBe(Kinds\Loan::company()->value)
        ->finance_for_business_purposes->toBe('Yes');
});

it('handles tick flick application to Sole Trader', function () {
    $hub = ReferralHub::factory()->create([
        'trigger_assister_submission' => true,
    ]);

    $traveler = LixiTraveler::make()
        ->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-8949-sole-trader')))
        ->setReferralHub($hub);

    $associateLoan = new AssociateLoan(Request::create('', 'POST', [
        'referralHubId' => $hub->id,
        'referralTypeId' => 1,
    ]));
    $associateLoan($traveler, fn () => null);

    expect($traveler->getApplication()->loan)
        ->kind_id->toBe(Kinds\Loan::individual()->value)
        ->finance_for_business_purposes->toBe('Yes');
});

it('handles co-pilot application to Sole Trader', function () {
    $hub = ReferralHub::factory()->create([
        'trigger_assister_submission' => true,
    ]);

    $traveler = LixiTraveler::make()
        ->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-8949-sole-trader')))
        ->setReferralHub($hub)
        ->setReferralType(Form::myCrmCoPilot());

    $associateLoan = new AssociateLoan(Request::create('', 'POST', [
        'referralHubId' => $hub->id,
        'referralTypeId' => 3,
    ]));
    $associateLoan($traveler, fn () => null);

    expect($traveler->getApplication()->loan)
        ->kind_id->toBe(Kinds\Loan::individual()->value)
        ->finance_for_business_purposes->toBe('Yes');

    $this->invokeAction(AssociateLoan::class, $traveler);
});

it('handles each of the loan types when submitting', function (?string $setLoanValue, string $businessPurposesYesNo, string $loanType) {
    $hub = ReferralHub::factory()->create();

    $traveler = LixiTraveler::make()
        ->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-8949-sole-trader')))
        ->setReferralHub($hub)
        ->setReferralType(Form::myCrmTickFlick());

    $associateLoan = new AssociateLoan(Request::create('', 'POST', [
        'referralHubId' => $hub->id,
        'referralTypeId' => 1,
        'loans' => [
            'loanType' => $setLoanValue,
        ],
    ]));
    $associateLoan($traveler, fn () => null);

    expect($traveler->getApplication()->loan)
        ->kind_id->toBe(Kinds\Loan::individual()->value)
        ->loan_type->toBe($loanType)
        ->finance_for_business_purposes->toBe($businessPurposesYesNo);

    $this->invokeAction(AssociateLoan::class, $traveler);
})->with([
    'Commercial Asset' => ['CommercialAsset', 'Yes', 'Asset Finance'],
    'Business Funding' => ['BusinessFunding', 'Yes',  'Asset Finance'],
    'Consumer Asset' => ['ConsumerAsset', 'No', 'Unsecured'],
    'Personal Loan' => ['PersonalLoan', 'No', 'Unsecured'],
    'Novated Lease' => ['NovatedLease', 'No', 'Novated Lease'],
    'Handles Null' => [null, 'No', 'Asset Finance'],
]);
