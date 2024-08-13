<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Lixi\Actions\AssociateLead;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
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
