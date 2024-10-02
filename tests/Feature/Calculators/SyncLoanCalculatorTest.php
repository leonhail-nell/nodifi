<?php

declare(strict_types=1);

use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Calculators\Listeners\SyncLoanCalculator;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Calculator;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Support\Facades\Queue;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('dispatches jobs for the loan calculator', function () {
    Queue::fake();

    $calculator = Calculator::factory()->amortisation()->create();

    (new SyncLoanCalculator())->handle(new ApplicationCalculatorWasUpdated($calculator));

    Queue::assertPushed(SyncTRODataToNodifiCrm::class);
});

it('does not dispatch jobs for other calculators', function () {
    Queue::fake();

    $calculator = Calculator::factory()->financialScorecard()->create();

    (new SyncLoanCalculator())->handle(new ApplicationCalculatorWasUpdated($calculator));

    Queue::assertNotPushed(SyncTRODataToNodifiCrm::class);
});

it('does not dispatch jobs for application quote calculators', function () {
    Queue::fake();

    $calculator = Calculator::factory()
        ->has(ApplicationQuote::factory())
        ->amortisation()
        ->create();

    (new SyncLoanCalculator())->handle(new ApplicationCalculatorWasUpdated($calculator));

    Queue::assertNotPushed(SyncTRODataToNodifiCrm::class);
});
