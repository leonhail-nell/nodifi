<?php

declare(strict_types=1);

use App\Calculators\StatementsOfPosition\Data\AssetLiability;
use App\Calculators\StatementsOfPosition\Data\AssetLiabilityValue;
use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StatementsOfPosition\StatementOfPosition;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('calculates correct values', function () {
    $property = AssetLiability::collect([
        [
            'asset' => new AssetLiabilityValue(
                description: 'Owner Occupied Home',
                amount: Money::make(1_000_000),
            ),
            'liability' => new AssetLiabilityValue(
                amount: Money::make(500_000),
                description: 'Owner Occupied Home'
            ),
        ], [
            'asset' => new AssetLiabilityValue(
                description: 'Additional Apartment',
                amount: Money::make(100_000),
            ),
            'liability' => new AssetLiabilityValue(
                amount: null,
                description: null
            ),
        ],
    ], DataCollection::class);

    $calculator = app(StatementOfPosition::class);

    $statementOfPosition = $calculator(new Input(
        description: 'Description of Calculator',
        cash: AssetLiability::collect([], DataCollection::class),
        property: $property,
        business: AssetLiability::collect([], DataCollection::class),
        investment: AssetLiability::collect([], DataCollection::class),
        vehicle: AssetLiability::collect([], DataCollection::class),
        other: AssetLiability::collect([], DataCollection::class),
    ));

    expect($statementOfPosition)
        ->assetsAmount->toEqual(Money::make(1_100_000))
        ->liabilitiesAmount->toEqual(Money::make(500_000))
        ->property->assetTotal->toEqual(Money::make(1_100_000))
        ->property->liabilityTotal->toEqual(Money::make(500_000))
        ->netPosition->toEqual(Money::make(600_000));
});

it('calculates correct values even if contains empty data rows', function () {
    $property = AssetLiability::collect([
        [
            'asset' => new AssetLiabilityValue(
                description: 'Owner Occupied Home',
                amount: Money::make(1_000_000),
            ),
            'liability' => new AssetLiabilityValue(
                amount: Money::make(500_000),
                description: 'Owner Occupied Home'
            ),
        ], [
            'asset' => new AssetLiabilityValue(
                amount: null,
                description: null
            ),
            'liability' => new AssetLiabilityValue(
                amount: null,
                description: null
            ),
        ],
        [
            'asset' => new AssetLiabilityValue(
                amount: Money::make(200_000),
                description: null
            ),
            'liability' => new AssetLiabilityValue(
                amount: null,
                description: null
            ),
        ],
        [
            'asset' => new AssetLiabilityValue(
                amount: null,
                description: null
            ),
            'liability' => new AssetLiabilityValue(
                amount: Money::make(100_000),
                description: null
            ),
        ],
    ], DataCollection::class);

    $calculator = app(StatementOfPosition::class);

    $statementOfPosition = $calculator(new Input(
        description: 'Description of Calculator',
        cash: AssetLiability::collect([], DataCollection::class),
        property: $property,
        business: AssetLiability::collect([], DataCollection::class),
        investment: AssetLiability::collect([], DataCollection::class),
        vehicle: AssetLiability::collect([], DataCollection::class),
        other: AssetLiability::collect([], DataCollection::class),
    ));

    expect($statementOfPosition)
        ->assetsAmount->toEqual(Money::make(1_200_000))
        ->liabilitiesAmount->toEqual(Money::make(600_000))
        ->property->assetTotal->toEqual(Money::make(1_200_000))
        ->property->liabilityTotal->toEqual(Money::make(600_000))
        ->netPosition->toEqual(Money::make(600_000));
});

it('calculates correct values when from the primary business entity assets and liabilities on a commercial application', function () {
    $application = Application::factory()
        ->commercialEntity()
        ->create();

    $primaryBusiness = $application->primaryBusiness();

    Asset::factory()
        ->for($application)
        ->hasAttached($primaryBusiness)
        ->vehicleMotor()
        ->count(2)
        ->create();

    FinancialObject::from(Asset::factory()
        ->ownerOccupied()
        ->create([
            'asset_value' => 450_000,
        ])
    )->addLiability(
        liability: Liability::factory()->create([
            'kind_id' => (string) Kinds\Liability::mortgageOwnerOccupied(),
            'amount_owing' => 400_000,
            'amount_financed' => 420_000,
            'financial_institution' => (string) FinancialInstitution::other(),
            'other_institution' => 'Bank of Haydn',
            'to_be_paid_out' => YesNo::No->value,
        ]),
        attachedExpense: Expense::factory()->create([
            'kind_id' => (string) Kinds\Expense::mortgageOwnerOccupied(),
            'payment_amount' => 2_412,
        ]),
    )
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::mortgageOwnerOccupied(),
                'amount_owing' => 47_456,
                'amount_financed' => 50_000,
                'financial_institution' => (string) FinancialInstitution::CBA(),
                'other_institution' => null,
                'to_be_paid_out' => YesNo::Yes->value,
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => (string) Kinds\Expense::mortgageOwnerOccupied(),
                'payment_amount' => 230,
            ]),
        )
        ->attachAddress(Address::factory()->business()->create())
        ->attachParties([$primaryBusiness])
        ->attachApplication($application);

    $calculator = app(StatementOfPosition::class);

    $statementOfPosition = $calculator(Input::fromBusiness($primaryBusiness->refresh()));

    expect($statementOfPosition)
        ->assetsAmount->toEqual(Money::make(540_000))
        ->liabilitiesAmount->toEqual(Money::make(447_456))
        ->vehicle->assetTotal->toEqual(Money::make(90_000))
        ->property->assetTotal->toEqual(Money::make(450_000))
        ->property->liabilityTotal->toEqual(Money::make(447_456))
        ->netPosition->toEqual(Money::make(92_544));
});

it('calculates correct values when from the persons assets and liabilities on an application', function () {
    $application = Application::factory()
        ->create();

    Asset::factory()
        ->investmentPropertyWithFinancials($application)
        ->create();

    $primaryPerson = $application->people->first();

    Asset::factory()
        ->for($application)
        ->hasAttached($primaryPerson)
        ->personalAccount()
        ->create();

    $calculator = app(StatementOfPosition::class);

    $statementOfPosition = $calculator(Input::fromPerson($primaryPerson->refresh()));

    expect($statementOfPosition)
        ->assetsAmount->toEqual(Money::make(504_321))
        ->liabilitiesAmount->toEqual(Money::make(447_456))
        ->cash->assetTotal->toEqual(Money::make(54_321))
        ->property->assetTotal->toEqual(Money::make(450_000))
        ->property->liabilityTotal->toEqual(Money::make(447_456))
        ->netPosition->toEqual(Money::make(56_865));
});

it('calculates correct values when from the household assets and liabilities on an application', function () {
    $application = Application::factory()
        ->create();

    Asset::factory()
        ->investmentPropertyWithFinancials($application)
        ->create();

    $primaryPerson = $application->people->first();
    $secondaryPerson = $application->people->last();

    Asset::factory()
        ->for($application)
        ->hasAttached($primaryPerson)
        ->personalAccount()
        ->create();

    Asset::factory()
        ->for($application)
        ->hasAttached($secondaryPerson)
        ->vehicleMotor()
        ->create();

    $calculator = app(StatementOfPosition::class);

    $statementOfPosition = $calculator(Input::fromHouseHold($primaryPerson->refresh(), $application->people->last()));

    expect($statementOfPosition)
        ->assetsAmount->toEqual(Money::make(549_321))
        ->liabilitiesAmount->toEqual(Money::make(447_456))
        ->vehicle->assetTotal->toEqual(Money::make(45_000))
        ->cash->assetTotal->toEqual(Money::make(54_321))
        ->property->assetTotal->toEqual(Money::make(450_000))
        ->property->liabilityTotal->toEqual(Money::make(447_456))
        ->netPosition->toEqual(Money::make(101_865));
});
