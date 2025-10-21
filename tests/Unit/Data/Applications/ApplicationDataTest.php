<?php

declare(strict_types=1);

use App\Data\Applications\ApplicationData;
use App\Enums\LenderSlug;
use App\Features\ClientPortal;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\AppLoanType;
use App\User;
use Laravel\Pennant\Feature;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates the data object', function () {
    $this->assertInstanceOf(
        ApplicationData::class,
        ApplicationData::from(
            Application::factory()
                ->consumerIndividual()
                ->settled()
                ->create()
        )
    );
});

it('creates from empty model', function () {
    $this->assertInstanceOf(
        ApplicationData::class,
        ApplicationData::from(
            Application::factory()->create()
        )
    );
});

it('uses correct lender data in the object', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->withOwner()
        ->withLenderSubmissions()
        ->withActiveLenderSubmissionsNowFinance()
        ->withLoanSelectedLenderNowFinance()
        ->create();

    $data = ApplicationData::from($application);

    $this->assertEquals('Co-Pilot', $data->referralType);
    $this->assertEquals(AppLoanType::consumerAsset(), $data->type);
    $this->assertEquals('now-finance', $data->activeLender);
});

it('excludes previous income from the total monthly income', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->withOwner()
        ->create();

    $application->incomes()->delete();
    $application->incomes()->saveMany([
        $prevIncome = Income::factory()->previousPaygEmployment()->make([
            'net_monthly_amount' => '5000',
        ]),
        $currIncome = Income::factory()->currentPaygEmployment()->make([
            'net_monthly_amount' => '2500',
        ]),
    ]);

    $prevIncome->people()->attach($application->primaryApplicant());
    $currIncome->people()->attach($application->primaryApplicant());

    expect(
        ApplicationData::from($application)->totalMonthlyIncome
    )->toDollars()->toBe('$2,500.00');
});

it('shows fact find as false when no users are attached to application', function () {
    Feature::define(ClientPortal::class, true);

    $application = Application::factory()
        ->consumerJoint()
        ->create();

    $data = ApplicationData::from($application);

    expect($data->showFactFind)->toBeFalse();
});

it('shows fact find as true when user is attached with fact find enabled', function () {
    Feature::define(ClientPortal::class, true);
    $application = Application::factory()
        ->consumerJoint()
        ->create();

    $user = User::factory()->customer()->active()->create();

    $application->users()->attach($user, [
        'person_id' => $application->peopleOnPartTree()->first()->id,
        'fact_find_enabled' => true,
    ]);

    $data = ApplicationData::from($application);

    expect($data->showFactFind)->toBeTrue();
});

it('shows fact find as false when user is attached with fact find disabled', function () {
    Feature::define(ClientPortal::class, true);
    $application = Application::factory()
        ->consumerJoint()
        ->create();

    $user = User::factory()->customer()->active()->create();

    $application->users()->attach($user, [
        'person_id' => $application->peopleOnPartTree()->first()->id,
        'fact_find_enabled' => false,
    ]);

    $data = ApplicationData::from($application);

    expect($data->showFactFind)->toBeFalse();
});

it('resolves if an application has lender submissions', function () {
    expect(ApplicationData::from(Application::factory()->withActiveLenderSubmission(LenderSlug::Pepper)->create()))
        ->hasLenderSubmissions
        ->toBeTrue();

    expect(ApplicationData::from(Application::factory()->create()))
        ->hasLenderSubmissions
        ->toBeFalse();
});
