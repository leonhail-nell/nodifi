<?php

declare(strict_types=1);

use App\Calculators\Actions\UpdateCalculatorAction;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Requests\UpdateCalculatorRequest;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(UpdateCalculatorAction::class, function () {
    it('triggers the consolidated group scorecard to update when the child does', function () {
        $parent = Calculator::factory()
            ->financialScorecard()
            ->withAggregateChildren()
            ->for(Application::factory())
            ->create();

        $child = Calculator::find($parent->aggregate_children[0]);

        $child->input->periods->first()->operatingRevenue = Money::make(100_000);

        (new UpdateCalculatorAction)->__invoke(
            UpdateCalculatorRequest::create('', parameters: [
                'type' => CalculatorType::FinancialScorecard->value,
                'input' => $child->input->toArray(),
            ]),
            $child
        );

        expect($parent->refresh()->input)
            ->not->toBeNull()
            ->and($parent->input->periods->toCollection()->first())
            ->operatingRevenue->toEqual(Money::make(100_000));
    });

    it('recalculates the consolidated group scorecard each time a child is updated', function () {
        $parent = Calculator::factory()
            ->financialScorecard()
            ->withAggregateChildren(2)
            ->for(Application::factory())
            ->create();

        $child = Calculator::find($parent->aggregate_children[0]);

        $child->input->periods->first()->operatingRevenue = Money::make(100_000);

        (new UpdateCalculatorAction)->__invoke(
            UpdateCalculatorRequest::create('', parameters: [
                'type' => CalculatorType::FinancialScorecard->value,
                'input' => $child->input->toArray(),
            ]),
            $child
        );

        expect($parent->refresh()->input)
            ->not->toBeNull()
            ->and($parent->input->periods->toCollection()->first())
            ->operatingRevenue->toEqual(Money::make(5_100_000));

        $child2 = Calculator::find($parent->aggregate_children[1]);

        (new UpdateCalculatorAction)->__invoke(
            UpdateCalculatorRequest::create('', parameters: [
                'type' => CalculatorType::FinancialScorecard->value,
                'input' => $child->input->toArray(),
            ]),
            $child2
        );

        expect($parent->refresh()->input)
            ->not->toBeNull()
            ->and($parent->input->periods->toCollection()->first())
            ->operatingRevenue->toEqual(Money::make(200_000));
    });
});
