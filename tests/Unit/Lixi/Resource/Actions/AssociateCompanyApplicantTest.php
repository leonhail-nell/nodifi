<?php

declare(strict_types=1);

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Lixi\Actions\AssociateCompanyApplicants;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('associates company applicants', function () {
    $traveler = LixiTraveler::make()->setApplication(
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->withLoan()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-company-asset-association')));

    $traveler->setFamResource(
        'Address_7645994',
        $address = $application->addresses()->save(Address::factory()->make())->getKey()
    );

    $this->invokeAction(AssociateCompanyApplicants::class, $traveler);

    expect($application->businesses()->where([
        'kind_id' => '5-2',
        'business_legal_name' => 'Nodifi',
        'abn_number' => '19619419028',
        'business_phone_number' => '1300769416',
        'registered_business_name' => 'Nodifi',
    ])
        ->whereHas('addresses', fn ($query) => $query->where('address_id', $address))
        ->whereHas('parentParts', fn ($query) => $query->where([
            'application_id' => $application->id,
            'kind_id' => Kinds\Part::applicant()->value,
            'priority' => 1,
            'parent_partable_id' => $application->loan->id,
            'parent_partable_type' => 'loans',
            'child_partable_type' => 'businesses',
        ])->whereNotNull('child_partable_id'))
        ->exists())->toBeTrue();
});

it('correctly associates company contacts and directors', function () {
    $traveler = LixiTraveler::make()->setApplication(
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->withLoan()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-company-related-people-with-directors')));

    $traveler->setFamResource(
        'Address_11838993',
        $application->addresses()->save(Address::factory()->make())->getKey()
    );

    $this->invokeAction(AssociateCompanyApplicants::class, $traveler);

    expect($application->people()->count())->toBe(2);

    expect(Person::whereHas('parentParts', function ($query) {
        $query->where('kind_id', Kinds\Part::director()->value);
    })->where([
        'kind_id' => Kinds\Person::individual(),
        'first_name' => 'First',
        'last_name' => 'Person',
        'mobile_phone' => '0498765432',
        'other_phone' => null,
        'email' => 'first.person@nodifi.test',
    ])->exists())->toBeTrue();

    expect(Person::whereHas('parentParts', function ($query) {
        $query->where('kind_id', Kinds\Part::director()->value);
    })->where([
        'kind_id' => Kinds\Person::individual(),
        'first_name' => 'Second',
        'last_name' => 'Person',
        'mobile_phone' => '0498765431',
        'other_phone' => null,
        'email' => 'second.person@nodifi.test',
    ])->exists())->toBeTrue();
});
