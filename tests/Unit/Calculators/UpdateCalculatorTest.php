<?php

declare(strict_types=1);

use App\Calculators\Actions\UpdateCalculatorAction;
use App\Calculators\Enums\DataSource;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(UpdateCalculatorAction::class, function () {
    it('updates financial scorecards data source', function () {
        Date::setTestNow('2024-06-01 00:00:00');

        $calculator = Calculator::factory()
            ->financialScorecard()
            ->withAggregateChildren()
            ->for(Application::factory())
            ->create();

        (new UpdateCalculatorAction())->__invoke(
            dataSource: DataSource::All,
            calculator: $calculator
        );

        expect($calculator->data_source)->toBe(DataSource::All);
    });

    it('triggers the consolidated group scorecard to update when the child does', function () {
        Date::setTestNow('2024-06-01 00:00:00');

        $parent = Calculator::factory()
            ->financialScorecard()
            ->withAggregateChildren()
            ->for(Application::factory())
            ->create();

        $child = Calculator::find($parent->aggregate_children[0]);

        $child->input->periods->last()->operatingRevenue = Money::make(100_000);

        (new UpdateCalculatorAction())->__invoke(
            input: $child->input->toArray(),
            calculator: $child
        );

        expect($parent->refresh()->input)
            ->not->toBeNull()
            ->and($parent->input->periods->toCollection()->last())
            ->operatingRevenue->toEqual(Money::make(5_000_000));
    });

    it('recalculates the consolidated group scorecard each time a child is updated', function () {
        Date::setTestNow('2024-06-01 00:00:00');

        $parent = Calculator::factory()
            ->financialScorecard()
            ->withAggregateChildren(2)
            ->for(Application::factory())
            ->create();

        $child = Calculator::find($parent->aggregate_children[0]);

        $child->input->periods->last()->operatingRevenue = Money::make(100_000);

        (new UpdateCalculatorAction())->__invoke(
            input: $child->input->toArray(),
            calculator: $child
        );

        expect($parent->refresh()->input)
            ->not->toBeNull()
            ->and($parent->input->periods->toCollection()->last())
            ->operatingRevenue->toEqual(Money::make(10_000_000));

        $child2 = Calculator::find($parent->aggregate_children[1]);

        (new UpdateCalculatorAction())->__invoke(
            input: $child->input->toArray(),
            calculator: $child2
        );

        expect($parent->refresh()->input)
            ->not->toBeNull()
            ->and($parent->input->periods->toCollection()->last())
            ->operatingRevenue->toEqual(Money::make(10_000_000));
    });
});
