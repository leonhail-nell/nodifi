<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Lixi\Actions\AssociateOtherCommitments;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('associates other commitments with an application', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

    // When associating other commitments, it should add to existing items
    $traveler->getApplication()->expenses()->create([
        'kind_id' => '11-16',
        'living_family_maintenance' => 50.00,
        'payment_frequency' => 'Monthly',
        'payment_amount' => 50.00,
    ]);

    $this->invokeAction(AssociateOtherCommitments::class, $traveler);

    expect($traveler->getApplication()->expenses()->where([
        'kind_id' => '11-16',
        'living_family_maintenance' => 100.00,
        'payment_frequency' => 'Monthly',
        'payment_amount' => 100.00,
    ])->count())->toBe(1);
});

it('associates other commitments with an applicant', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

    $traveler->setFamResource(
        'Family_5163095',
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociateOtherCommitments::class, $traveler);

    expect($person->expenses()->where([
        'kind_id' => '11-16',
        'payment_frequency' => 'Monthly',
        'payment_amount' => 50.00,
    ])->whereHas('people', fn ($q) => $q->where('expenseable_id', $person->getKey()))->count())->toBe(1);
});

it('associates rent and board correctly', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-139e55a5-88a7-47da-9acc-791154740d5e-rent-and-board')));

    $traveler->setFamResource(
        'Family_5163228',
        ($person1 = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $traveler->setFamResource(
        'Family_6666666',
        ($person2 = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociateOtherCommitments::class, $traveler);

    // person 1 is wholly responsible for rent
    expect($application
        ->expenses()->where([
            'kind_id' => '11-8',
            'payment_frequency' => 'Monthly',
            'payment_amount' => 7.00,
        ])
        ->whereHas('people', fn ($q) => $q->whereIn('expenseable_id', [$person1->getKey(), $person2->getKey()]), 1)
        ->exists())->toBeTrue();

    // Both applicants are responsible for the board expense
    expect($application
        ->expenses()->where([
            'kind_id' => '11-3',
            'payment_frequency' => 'Monthly',
            'payment_amount' => 28.00,
        ])
        ->with('people')
        ->whereHas('people', fn ($q) => $q->whereIn('expenseable_id', [$person1->getKey(), $person2->getKey()]), 2)
        ->exists())->toBeTrue();
});
