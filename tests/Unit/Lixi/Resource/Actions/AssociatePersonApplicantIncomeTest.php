<?php

declare(strict_types=1);

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Person;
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
        'nature_of_business' => 'Kick Butt Enterprises Pty Ltd',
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
