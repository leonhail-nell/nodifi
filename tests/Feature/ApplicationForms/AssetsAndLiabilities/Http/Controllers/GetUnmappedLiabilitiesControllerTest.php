<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('shows a validation error if not a valid asset kind', function (): void {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::carLoan()->value,
        ]))
        ->attachApplication($application);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.liabilities.unmapped', [
        'assetKind' => Kinds\Liability::carLoan()->value,
        'application' => $application,
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('assetKind');
});

it('returns an empty collection for non-secured asset kinds', function (callable $kind): void {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => $kind()->value,
        ]))
        ->attachApplication($application);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.liabilities.unmapped', [
        'assetKind' => $kind()->value,
        'application' => $application,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())->toHaveCount(0)
        );
})->with([
    'Cash in Bank' => fn () => Kinds\Asset::cashInBank(),
    'Superannuation' => fn () => Kinds\Asset::superannuation(),
    'Other Investments' => fn () => Kinds\Asset::otherInvestment(),
    'Business Equity' => fn () => Kinds\Asset::businessEquity(),
    'Goodwill of Business' => fn () => Kinds\Asset::goodwillOfBusiness(),
    'Shares' => fn () => Kinds\Asset::shares(),
    'Tools of Trade' => fn () => Kinds\Asset::toolsOfTrade(),
    'Stock' => fn () => Kinds\Asset::stock(),
]);

it('shows relevant unmapped liabilities for correct asset kind', function (callable $kind, int $expectedCount): void {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::carLoan()->value,
        ]))
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::novatedLease()->value,
        ]))
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::otherAssetLoan()->value,
        ]))
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::mortgageInvestment()->value,
        ]))
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::mortgageOwnerOccupied()->value,
        ]))
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::lineOfCreditSecured()->value,
        ]))
        ->attachApplication($application);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.liabilities.unmapped', [
        'assetKind' => $kind()->value,
        'application' => $application,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount($expectedCount)
        );
})->with([
    'Motor Vehicle' => [
        fn () => Kinds\Asset::motorVehicle(),
        2,
    ],
    'Boat' => [
        fn () => Kinds\Asset::boat(),
        1,
    ],
    'Motorbike' => [
        fn () => Kinds\Asset::motorBike(),
        1,
    ],
    'Caravan' => [
        fn () => Kinds\Asset::caravan(),
        1,
    ],
    'Bus' => [
        fn () => Kinds\Asset::bus(),
        1,
    ],
    'Jet Ski' => [
        fn () => Kinds\Asset::jetski(),
        1,
    ],
    'Trailer' => [
        fn () => Kinds\Asset::lightTrailer(),
        1,
    ],
    'Yellow Goods' => [
        fn () => Kinds\Asset::yellowGoods(),
        1,
    ],
    'Heavy Vehicle' => [
        fn () => Kinds\Asset::heavyVehicles(),
        1,
    ],
    'Prime Mover' => [
        fn () => Kinds\Asset::primeMover(),
        1,
    ],
    'Rigid Truck 45t' => [
        fn () => Kinds\Asset::rigidTruck45t(),
        1,
    ],
    'Crane' => [
        fn () => Kinds\Asset::crane(),
        1,
    ],
    'Horse Float' => [
        fn () => Kinds\Asset::horseFloat(),
        1,
    ],
    'Computer Hardware' => [
        fn () => Kinds\Asset::computerHardware(),
        1,
    ],
    'Office Equipment' => [
        fn () => Kinds\Asset::officeEquipmentCopiersEtc(),
        1,
    ],
    'Other Vehicle' => [
        fn () => Kinds\Asset::otherVehicle(),
        1,
    ],
    'Owner Occupied Property' => [
        fn () => Kinds\Asset::ownerOccupied(),
        2,
    ],
    'Investment Property' => [
        fn () => Kinds\Asset::investmentProperty(),
        2,
    ],
]);
