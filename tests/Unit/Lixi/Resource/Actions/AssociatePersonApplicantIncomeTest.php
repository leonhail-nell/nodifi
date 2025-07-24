<?php

declare(strict_types=1);

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Actions\AssociatePersonApplicantIncome;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('associates the payg employer details', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

    $traveler->setFamResource(
        'Address_6460336',
        ($address = $application->addresses()->save(Address::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociatePersonApplicantIncome::class, $traveler);

    expect($application->incomes()->where([
        'address_id' => $address->getKey(),
        'employment_contact_phone' => '0400000111',
        'employer_name' => 'Nodifi Pty Ltd',
        'employment_contact_person' => 'Jordan Mutton',
    ])->exists())->toBeTrue();
});

it('associates the self employed address', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

    $traveler->setFamResource(
        'Address_6460337',
        $application->addresses()->save(Address::factory()->make())->getKey()
    );

    $this->invokeAction(AssociatePersonApplicantIncome::class, $traveler);

    expect($application->incomes()->where([
        // address_id is null because the standard address object is invalid
        'address_id' => null,
        'business_name' => 'Kick Butt Enterprises Pty Ltd',
        'abn' => '82608769409',
        'contact_person_direct_mobile' => '0400000000',
    ])->exists())->toBeTrue();
});

it('does not associate income with no kind', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521457-no-income-kind')));

    $traveler->setFamResource(
        'Family_5163105',
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociatePersonApplicantIncome::class, $traveler);

    expect($person->incomes()->count())->toBe(0);
});

it('associates gross annual income correctly', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-28047-asset-finance')));

    $traveler->setFamResource(
        'Family_10851178',
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociatePersonApplicantIncome::class, $traveler);

    expect($person->incomes->first())
        ->net_standard_pay->toBeNull()
        ->gross_annual_income->toBe(151_000.0);
});

it('associates gross annual income when frequency is not annual correctly', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-28109-asset-finance')));

    $traveler->setFamResource(
        'Family_10875324',
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociatePersonApplicantIncome::class, $traveler);

    expect($person->incomes->first())
        ->net_standard_pay->toBeNull()
        ->gross_annual_income->toBe(60_000.0);
});

it('associates net income correctly when present', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-app-4qt2vxgb2w7')));

    $traveler->setFamResource(
        'person-xxi77out63g',
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociatePersonApplicantIncome::class, $traveler);

    expect($person->incomes->first())
        ->income_period->toEqual(Frequency::weekly())
        ->net_standard_pay->toBe(5_555.0)
        ->net_monthly_amount->toBe(24_071.67);
});

it('handles missing net income correctly', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-app-b9bmnhrgewn')));

    $traveler->setFamResource(
        'person-e8cq1c621w9',
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociatePersonApplicantIncome::class, $traveler);

    expect($person->incomes->first())
        ->income_period->toBeNull()
        ->net_standard_pay->toBeNull()
        ->net_monthly_amount->toBeNull();
});
