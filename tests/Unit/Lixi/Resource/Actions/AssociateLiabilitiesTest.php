<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Lixi\Actions\AssociateLiabilities;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('associates liabilities with an application', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439')));

    $traveler->setFamResource(
        'Family_5163091',
        /** @var \App\Models\Application\Person $person */
        ($personOne = Person::factory()->create())->getKey()
    );

    $traveler->setFamResource(
        'Family_5163092',
        /** @var \App\Models\Application\Person $person */
        ($personTwo = Person::factory()->create())->getKey()
    );

    $this->invokeAction(AssociateLiabilities::class, $traveler);

    expect($traveler->getApplication()->liabilities()->where([
        'kind_id' => '13-3',
        'to_be_paid_out' => 'No',
        'credit_limit' => 6000.00,
        'financial_institution' => null,
        'other_institution' => null,
    ])->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personOne->getKey(),
    ]))->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personTwo->getKey(),
    ]))->exists())->toBeTrue();

    expect($traveler->getApplication()->liabilities()->where([
        'kind_id' => '13-7',
        'to_be_paid_out' => 'No',
        'credit_limit' => 2000.00,
        'financial_institution' => null,
        'other_institution' => null,
    ])->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personOne->getKey(),
    ]))->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personTwo->getKey(),
    ]))->exists())->toBeTrue();

    expect($traveler->getApplication()->liabilities()->where([
        'kind_id' => '13-9',
        'to_be_paid_out' => 'No',
        'amount_financed' => 30000.00,
        'financial_institution' => null,
        'other_institution' => null,
    ])->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personOne->getKey(),
    ]))->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personTwo->getKey(),
    ]))->exists())->toBeTrue();

    expect($traveler->getApplication()->liabilities()->where([
        'kind_id' => '13-24',
        'to_be_paid_out' => 'No',
        'amount_financed' => 20000.00,
        'financial_institution' => null,
        'other_institution' => null,
    ])->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personOne->getKey(),
    ]))->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personTwo->getKey(),
    ]))->exists())->toBeTrue();

    expect($traveler->getApplication()->liabilities()->where([
        'kind_id' => '13-11',
        'to_be_paid_out' => 'No',
        'amount_financed' => 45000.00,
        'financial_institution' => null,
        'other_institution' => null,
    ])->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personOne->getKey(),
    ]))->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personTwo->getKey(),
    ]))->exists())->toBeTrue();

    expect($traveler->getApplication()->liabilities()->where([
        'kind_id' => '13-5',
        'to_be_paid_out' => 'No',
        'credit_limit' => 500000.00,
        'financial_institution' => null,
        'other_institution' => null,
    ])->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personOne->getKey(),
    ]))->whereHas('people', fn ($q) => $q->where([
        'liabilityable_id' => $personTwo->getKey(),
    ]))->exists())->toBeTrue();

    expect($traveler->getApplication()->liabilities()->where([
        'kind_id' => '13-24',
        'amount_financed' => 150000.00,
    ])->doesntExist())->toBeTrue();

    expect($traveler->getApplication()->liabilities()->where([
        'kind_id' => '13-24',
        'amount_financed' => 600000.00,
    ])->doesntExist())->toBeTrue();

    expect($personOne->expenses()->count())->toBe(6);
    expect($personTwo->expenses()->count())->toBe(6);
});

it('does not associate mortgage liabilities', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-3f2553ca-5ee8-4ea1-aa31-0d62b3d1bb05-mortgage-liability')));

    $traveler->setFamResource(
        'Family_5163101',
        /** @var \App\Models\Application\Person $person */
        ($person = Person::factory()->create())->getKey()
    );

    $this->invokeAction(AssociateLiabilities::class, $traveler);

    expect($traveler->getApplication()->liabilities()->count())->toBe(2);
    expect($person->liabilities()->count())->toBe(2);
});

it('associates other liability types', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-3f2553ca-5ee8-4ea1-aa31-0d62b3d1bb05-mortgage-liability')));

    $traveler->setFamResource(
        'Family_5163101',
        /** @var \App\Models\Application\Person $person */
        ($person = Person::factory()->create())->getKey()
    );

    $this->invokeAction(AssociateLiabilities::class, $traveler);

    expect($person->liabilities()->where([
        'kind_id' => '13-23',
    ])->exists())->toBeTrue();
});

it('correctly associates company liabilities', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-company-asset-association')));

    $traveler->setFamResource(
        'Family_300624',
        /** @var \App\Models\Application\Business $business */
        ($business = Business::factory()->create())->getKey()
    );

    $traveler->setFamResource(
        'Family_7635048',
        /** @var \App\Models\Application\Person $person1 */
        ($person1 = Person::factory()->create())->getKey()
    );

    $traveler->setFamResource(
        'Family_7642234',
        /** @var \App\Models\Application\Person $person2 */
        ($person2 = Person::factory()->create())->getKey()
    );

    $this->invokeAction(AssociateLiabilities::class, $traveler);

    expect($business->liabilities()->where([
        'kind_id' => '13-9',
        'amount_financed' => 30000.00,
        'amount_owing' => 25000.00,
    ])->whereHas('expenses', fn ($query) => $query->where([
        'kind_id' => '11-18',
        'payment_amount' => 500.00,
        'payment_frequency' => 'Monthly',
    ]))->exists())->toBeTrue();

    expect($person1->liabilities()->where([
        'kind_id' => '13-9',
        'amount_financed' => 30000.00,
        'amount_owing' => 25000.00,
    ])->has('expenses')->doesntExist())->toBeTrue();

    expect($person2->liabilities()->where([
        'kind_id' => '13-9',
        'amount_financed' => 30000.00,
        'amount_owing' => 25000.00,
    ])->has('expenses')->doesntExist())->toBeTrue();
});

it('does not associate liabilities without kind', function () {
    $traveler = LixiTraveler::make()->setApplication(
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-liability-no-kind')));

    $traveler->setFamResource(
        'Family_5163091',
        Person::factory()->create()->getKey()
    );

    $traveler->setFamResource(
        'Family_5163092',
        Person::factory()->create()->getKey()
    );

    $this->invokeAction(AssociateLiabilities::class, $traveler);

    expect($application->liabilities()->where([
        'amount_financed' => 6000.00,
        'amount_owing' => 4000.00,
    ])->doesntExist())->toBeTrue();
});

it('associates liability and expense with kind Buy Now Pay Later', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-e11fd16c-e3f7-425b-ba4c-e9abe4420cbf-bnpl-liability')));

    $traveler->setFamResource(
        'Family_9188120',
        /** @var \App\Models\Application\Person $person */
        ($person = Person::factory()->create())->getKey()
    );

    $this->invokeAction(AssociateLiabilities::class, $traveler);

    $liability = $person->liabilities()->where(['kind_id' => '13-26']);

    expect($liability->exists())->toBeTrue();

    expect($liability->first()->expenses()->where([
        'kind_id' => '11-35',
    ])->exists())->toBeTrue();

    expect($application->expenses()->where([
        'kind_id' => '11-35',
    ])->exists())->toBeTrue();
});
