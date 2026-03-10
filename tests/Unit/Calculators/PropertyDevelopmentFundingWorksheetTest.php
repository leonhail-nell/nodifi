<?php

declare(strict_types=1);

namespace Tests\Unit\Calculators;

use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Acquisition;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Development;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\DevelopmentCosts;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\IndividualCost;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Output;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\PropertyData;
use App\Calculators\PropertyDevelopmentFundingWorksheets\PropertyDevelopmentFundingWorksheet;
use App\Models\Application\Calculator;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('calculates correct values from input', function () {
    $fixedCost = new IndividualCost(
        totalCost: Money::make(100000),
        contributions: Money::make(25000),
    );

    $input = new Input(
        calculatorName: '',
        address: '',
        description: '',
        sellingPercentage: 13,
        totalPresales: Money::make(50000),
        properties: PropertyData::collect([
            new PropertyData(
                index: 0,
                typeOfProperty: 'Apartment',
                units: '3',
                unitValue: Money::make(200000)
            ),
            new PropertyData(
                index: 3,
                typeOfProperty: 'House',
                units: '1',
                unitValue: Money::make(1000000)
            ),
        ], DataCollection::class),
        developmentCosts: new DevelopmentCosts(
            acquisition: new Acquisition(
                landValuation: $fixedCost,
                acquisitionCosts: $fixedCost,
                approvalCosts: $fixedCost,
                otherCosts: $fixedCost,
            ),
            development: new Development(
                constructionCosts: $fixedCost,
                contingency: $fixedCost,
                councilFees: $fixedCost,
                statutoryCosts: $fixedCost,
                consultants: $fixedCost,
                strataCosts: $fixedCost,
                managementFees: $fixedCost,
                marketing: $fixedCost,
                sellingCosts: $fixedCost,
                financingCosts: $fixedCost,
                openSpaceFees: $fixedCost,
            ),
            gst: $fixedCost,
            capitalisedInterest: $fixedCost,
        ),
    );

    $calculator = app(PropertyDevelopmentFundingWorksheet::class);

    $propertyDevelopmentFundingWorksheet = $calculator($input);

    expect($propertyDevelopmentFundingWorksheet)
        ->toBeInstanceOf(Output::class)
        ->propertyTotal->grossValues->first()->grossValue->toEqual(Money::make(600000))
        ->propertyTotal->totalProperties->toBe(4)
        ->propertyTotal->grossRealisableValue->toEqual(Money::make(1600000))
        ->developmentCostsTotal->acquisitionCosts->bankFunding->toEqual(Money::make(75000))
        ->developmentCostsTotal->acquisitionCosts->perUnit->toEqual(Money::make(25000))
        ->profitCalculations->sellingCosts->toEqual(Money::make(208_000.00))
        ->profitCalculations->netRealisationAmount->toEqual(Money::make(1_292_000.00))
        ->profitCalculations->projectProfit->toEqual(Money::make(-308_000.00))
        ->profitCalculations->totalDebt->toEqual(Money::make(1275000))
        ->profitCalculations->totalDevelopmentCostsExcluding->toEqual(Money::make(1600000))
        ->profitCalculations->breakevenSalePrice->toEqual(Money::make(318750))
        ->profitCalculations->returnOnTDC->toBe(-19.25)
        ->profitCalculations->returnOnEquity->toBe(-77.0)
        ->profitCalculations->debtCover->toBe(3.92)
        ->profitCalculations->loanToDevelopmentCostRatio->toBe(79.69)
        ->profitCalculations->lvr->toBe(98.68);
});

it('returns zero percentage calculation if divisor would be zero', function () {
    $fixedCost = new IndividualCost(
        totalCost: Money::make(100000),
        contributions: Money::make(25000),
    );

    $emptyCost = new IndividualCost(
        totalCost: Money::make(0),
        contributions: Money::make(0),
    );

    $input = new Input(
        calculatorName: '',
        address: '',
        description: '',
        sellingPercentage: 0,
        totalPresales: Money::make(0),
        properties: PropertyData::collect([
            new PropertyData(
                index: 3,
                typeOfProperty: 'House',
                units: '1',
                unitValue: Money::make(100000)
            ),
        ], DataCollection::class),
        developmentCosts: new DevelopmentCosts(
            acquisition: new Acquisition(
                landValuation: $fixedCost,
                acquisitionCosts: $emptyCost,
                approvalCosts: $emptyCost,
                otherCosts: $emptyCost,
            ),
            development: new Development(
                constructionCosts: $emptyCost,
                contingency: $emptyCost,
                councilFees: $emptyCost,
                statutoryCosts: $emptyCost,
                consultants: $emptyCost,
                strataCosts: $emptyCost,
                managementFees: $emptyCost,
                marketing: $emptyCost,
                sellingCosts: $emptyCost,
                financingCosts: $emptyCost,
                openSpaceFees: $emptyCost,
            ),
            gst: $fixedCost,
            capitalisedInterest: $emptyCost,
        ),
    );

    $calculator = app(PropertyDevelopmentFundingWorksheet::class);

    $propertyDevelopmentFundingWorksheet = $calculator($input);

    expect($propertyDevelopmentFundingWorksheet)
        ->toBeInstanceOf(Output::class)
        ->propertyTotal->grossValues->first()->grossValue->toEqual(Money::make(100000))
        ->propertyTotal->totalProperties->toBe(1)
        ->propertyTotal->grossRealisableValue->toEqual(Money::make(100000))
        ->profitCalculations->sellingCosts->toEqual(Money::make(0))
        ->profitCalculations->totalDebt->toEqual(Money::make(150000))
        ->profitCalculations->totalDevelopmentCostsExcluding->toEqual(Money::make(100000))
        ->profitCalculations->debtCover->toBe(0.0)
        ->profitCalculations->lvr->toBe(0.0);
});

it('serialises from the database', function () {
    $calculator = Calculator::factory()->propertyDevelopmentFundingWorksheet()->create();

    expect($calculator->input)->toMatchSnapshot();
});
