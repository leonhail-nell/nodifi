<?php

declare(strict_types=1);

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Lixi\Actions\AssociateOccupancies;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('associates occupancies with an application', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521456')));

    $traveler->setFamResource(
        'Address_3726633',
        /** @var \App\Models\Application\Address $address */
        ($address = $application->addresses()->save(Address::factory()->make()))->getKey()
    );

    $traveler->setFamResource(
        'Family_5163105',
        /** @var \App\Models\Application\Person $person */
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociateOccupancies::class, $traveler);

    $this->assertDatabaseHas(Occupancy::class, [
        'application_id' => $application->getKey(),
        'address_id' => $address->getKey(),
        'person_id' => $person->getKey(),
        'end_date' => null,
        'start_date' => '2012-04-01',
        'residential_situation' => 'Renter - Agent',
        'occupancy_situation' => 'Current',
    ]);
});

it('associates previous occupancies with an application', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi-package-car-loan')));

    $traveler->setFamResource(
        'x8248da319c2',
        /** @var \App\Models\Application\Address $address */
        ($address = $application->addresses()->save(Address::factory()->make()))->getKey()
    );

    $traveler->setFamResource(
        'x509c626a1c2811ecaaea0242a',
        /** @var \App\Models\Application\Person $person */
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociateOccupancies::class, $traveler);

    $this->assertDatabaseHas(Occupancy::class, [
        'application_id' => $application->getKey(),
        'address_id' => $address->getKey(),
        'person_id' => $person->getKey(),
        'end_date' => '2022-06-30',
        'start_date' => '2021-06-01',
        'residential_situation' => 'Renter - Agent',
        'occupancy_situation' => 'Previous',
    ]);
});

it('associates prior occupancies with an application', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi-package-car-loan')));

    $traveler->setFamResource(
        'x8248da319c3',
        /** @var \App\Models\Application\Address $address */
        ($address = $application->addresses()->save(Address::factory()->make()))->getKey()
    );

    $traveler->setFamResource(
        'x509c626a1c2811ecaaea0242a',
        /** @var \App\Models\Application\Person $person */
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociateOccupancies::class, $traveler);

    $this->assertDatabaseHas(Occupancy::class, [
        'application_id' => $application->getKey(),
        'address_id' => $address->getKey(),
        'person_id' => $person->getKey(),
        'end_date' => '2021-06-30',
        'start_date' => '2019-06-01',
        'residential_situation' => 'Renter - Agent',
        'occupancy_situation' => 'Previous',
    ]);
});

it('does not duplicate previous addresses', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-65884f80-0ff1-4005-8a48-5cd8fac717c4-address-duplicates')));

    foreach (['Address_6460461', 'Address_6460323', 'Address_6460461', 'Address_6460323'] as $addressId) {
        $traveler->setFamResource(
            $addressId,
            /** @var \App\Models\Application\Address $address */
            ($address = $application->addresses()->save(Address::factory()->make()))->getKey()
        );
    }

    $traveler->setFamResource(
        'Family_5163101',
        /** @var \App\Models\Application\Person $person */
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociateOccupancies::class, $traveler);

    expect($person->occupancies()->where('occupancy_situation', 'Previous')->count())->toBe(2);
    expect($traveler->getApplication()->occupancies()->count())->toBe(2);
});
