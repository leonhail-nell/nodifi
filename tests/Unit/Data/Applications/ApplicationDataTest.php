<?php

declare(strict_types=1);

use App\Data\Applications\ApplicationData;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\AppLoanType;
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
