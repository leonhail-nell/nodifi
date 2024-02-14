<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Lixi\Actions\AssociateLoan;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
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
