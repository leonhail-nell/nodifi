<?php

declare(strict_types=1);

use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Enums\DataSource;
use App\Calculators\Events\ApplicationCalculatorWasCreated;
use App\Calculators\StructuredPayments\Listeners\PersistAmortisationSchedule;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
);

describe(StoreCalculatorAction::class, function () {
    it('creates default input and analysis for financial scorecards', function () {
        Date::setTestNow('2024-06-01 00:00:00');

        $application = Application::factory()->create();

        $calculator = (new StoreCalculatorAction())->__invoke(
            type: CalculatorType::FinancialScorecard,
            dataSource: DataSource::All,
            application: $application,
        );

        expect($calculator->analysis)->not->toBeNull();
        expect($calculator->input)->not->toBeNull();
        expect($calculator->data_source)->not->toBeNull();
    });

    it('creates a consolidated group financial scorecard', function () {
        Date::setTestNow('2024-06-01 00:00:00');

        $application = Application::factory()->create();

        $scorecard1 = Calculator::factory()->financialScorecard()->create();
        $scorecard2 = Calculator::factory()->financialScorecard()->create();

        $calculator = (new StoreCalculatorAction())->__invoke(
            type: CalculatorType::FinancialScorecard,
            aggregateChildren: collect([$scorecard1->id, $scorecard2->id]),
            dataSource: DataSource::All,
            application: $application
        );

        expect($calculator)
            ->isAggregateRoot()->toBe(true)
            ->aggregate_children->toHaveCount(2)
            ->data_source->toBe(DataSource::All)
            ->and($calculator->input->periods->first())
            ->operatingRevenue->toEqual($scorecard1->input->periods->first()->operatingRevenue->add($scorecard2->input->periods->first()->operatingRevenue));
    });

    it('can store calculator without an application provided', function () {
        Bus::fake();
        Event::fake(ApplicationCalculatorWasCreated::class);

        $calculator = (new StoreCalculatorAction())->__invoke(
            type: CalculatorType::FinancialScorecard,
            dataSource: DataSource::All,
        );

        expect($calculator)
            ->input->not->toBeNull()
            ->application_id->toBeNull();

        Event::assertDispatched(
            fn (ApplicationCalculatorWasCreated $event) => $event->calculator->application === null
        );

        Event::assertListening(
            ApplicationCalculatorWasCreated::class,
            PersistAmortisationSchedule::class,
        );

        Bus::assertNotDispatched(SyncTRODataToNodifiCrm::class);
    });
});
