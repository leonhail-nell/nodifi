<?php

declare(strict_types=1);

namespace Tests\Unit\Calculators;

use App\Calculators\StatementOfPosition\Data\Applicant;
use App\Calculators\StatementOfPosition\Data\ApplicantType;
use App\Calculators\StatementOfPosition\Data\Asset;
use App\Calculators\StatementOfPosition\Data\AssetCategory;
use App\Calculators\StatementOfPosition\Data\Input;
use App\Calculators\StatementOfPosition\Data\Liability;
use App\Calculators\StatementOfPosition\Data\LiabilityCategory;
use App\Calculators\StatementOfPosition\StatementOfPosition;
use App\Nodifi\Money\Money;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('calculates correct values', function () {
    $assets = Asset::collection([
        new Asset(
            category: AssetCategory::Property,
            description: 'Owner Occupied Home',
            amount: Money::make(1_000_000),
        ),
        new Asset(
            category: AssetCategory::CashInBank,
            description: 'Fat Stacks',
            amount: Money::make(100_000),
        )]);

    $liabilities = Liability::collection([
        new Liability(
            category: LiabilityCategory::Mortgages,
            amount: Money::make(500_000),
            description: 'Owner Occupied Home'
        ),
    ]);

    $calculator = app(StatementOfPosition::class);

    $statmentOfPosition = $calculator(new Input(
        applicants: Applicant::collection([
            ['name' => 'Sam Grenwood', 'applicantType' => ApplicantType::People],
        ]),
        description: 'Description of Calculator',
        assets: $assets,
        liabilities: $liabilities
    ));

    expect($statmentOfPosition->assetTotals->count())->toBe(2);
    expect($statmentOfPosition->liabilityTotals->count())->toBe(1);
    expect($statmentOfPosition->assetsAmount)->toEqual(Money::make(1_100_000));
    expect($statmentOfPosition->liabilitiesAmount)->toEqual(Money::make(500_000));
    expect($statmentOfPosition->netPosition)->toEqual(Money::make(600_000));
});

it('authorises the request', function () {
    postJson(route('api.v2.calculators.statement-of-position'))
        ->assertUnauthorized();
});

it('validates the request', function () {
    Passport::actingAs($this->resolveActor('user'));

    postJson(route('api.v2.calculators.statement-of-position'))->assertBadRequest();
});

it('returns a response', function () {
    Passport::actingAs($this->resolveActor('user'));

    $request = [
        'nameOfApplicant' => 'Sam Greenwood',
        'description' => 'Position for Mr. Greenwood',
        'assets' => [
            [
                'description' => '123 Fake Street Adelaide SA 5000',
                'category' => 'Property',
                'amount' => 1_000_000,
            ],
        ],
        'liabilities' => [
            [
                'description' => 'Mortgage for 123 Fake Street Adelaide SA 5000',
                'category' => 'Mortgages',
                'amount' => 400_000,
            ],
        ],
    ];

    $response = postJson(route('api.v2.calculators.statement-of-position'), $request);

    $response->assertOk();

    expect($response->json())->toMatchSnapshot();
});
