<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Kinds\Person as PersonKind;
use App\Nodifi\Lixi\Actions\AssociateDefaultPerson;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Support\Arr;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('does not add a person if one already exists', function () {
    $fixture = $this->fixture('lixi/package/mycrm-2521440');

    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->withLoan()->create()
    )->setLixiPackage(LixiPackage::make($fixture));

    $application->people()->create();

    $this->invokeAction(AssociateDefaultPerson::class, $traveler);

    expect($application->people()->count())->toBe(1);
});

it('creates an applicant people record if no person applicant resources exist and loan type consumer', function () {
    $fixture = $this->fixture('lixi/package/mycrm-2521440');
    Arr::forget($fixture, 'Package.Content.Application.PersonApplicant');

    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->withLoan()->create()
    )->setLixiPackage(LixiPackage::make($fixture));

    $this->invokeAction(AssociateDefaultPerson::class, $traveler);

    expect($traveler->getApplication()->people()->where([
        'kind_id' => (string) PersonKind::individual(),
    ])->whereHas('parentParts', fn ($q) => $q->where([
        'priority' => 1,
        'kind_id' => (string) Part::applicant(),
        'parent_partable_id' => $application->loan->getKey(),
        'parent_partable_type' => 'loans',
    ]))->count())->toBe(1);
});

it('creates a people record if person applicant is null', function () {
    $fixture = $this->fixture('lixi/package/mycrm-2521440');
    Arr::set($fixture, 'Package.Content.Application.PersonApplicant', null);
    Arr::set($fixture, 'Package.Content.Application.CompanyApplicant', null);

    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->withLoan()->create()
    )->setLixiPackage(LixiPackage::make($fixture));

    $this->invokeAction(AssociateDefaultPerson::class, $traveler);

    expect($traveler->getApplication()->people()->where([
        'kind_id' => (string) PersonKind::individual(),
    ])->whereHas('parentParts', fn ($q) => $q->where([
        'priority' => 1,
        'kind_id' => (string) Part::applicant(),
        'parent_partable_id' => $application->loan->getKey(),
        'parent_partable_type' => 'loans',
    ]))->count())->toBe(1);
});

it('creates a people record if person applicant is empty', function () {
    $fixture = $this->fixture('lixi/package/mycrm-2521440');
    Arr::set($fixture, 'Package.Content.Application.PersonApplicant', []);
    Arr::set($fixture, 'Package.Content.Application.CompanyApplicant', []);

    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->withLoan()->create()
    )->setLixiPackage(LixiPackage::make($fixture));

    $this->invokeAction(AssociateDefaultPerson::class, $traveler);

    expect($traveler->getApplication()->people()->where([
        'kind_id' => (string) PersonKind::individual(),
    ])->whereHas('parentParts', fn ($q) => $q->where([
        'priority' => 1,
        'kind_id' => (string) Part::applicant(),
        'parent_partable_id' => $application->loan->getKey(),
        'parent_partable_type' => 'loans',
    ]))->count())->toBe(1);
});

it('does not create a default person record if no person applicant resources exist and loan type commercial', function () {
    $fixture = $this->fixture('lixi/package/mycrm-f0d15999-9bb2-4551-85d0-6b0b01f9464b-commercial-app');

    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->withLoan()->create()
    )->setLixiPackage(LixiPackage::make($fixture));

    $this->invokeAction(AssociateDefaultPerson::class, $traveler);

    expect($traveler->getApplication()->people()->doesntExist())->toBeTrue();
});
