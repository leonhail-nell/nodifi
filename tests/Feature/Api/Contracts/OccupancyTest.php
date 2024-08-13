<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('returns the paginated list of occupancies', function (): void {
    /** @var \App\Models\Application\Occupancy $occupancy */
    $occupancy = Occupancy::factory()->times(2)->ownerOccupied()->create();

    $this
        ->withResourceType('occupancies')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($occupancy)
        ->assertJsonSchema('schemas/occupancy.index.json');
});

it('sets valid residential situation enum values', function (?string $residentialSituation): void {
    /** @var \App\Models\Application\Occupancy $occupancy */
    $occupancy = Occupancy::factory()->ownerOccupied()->create([
        'residential_situation' => $residentialSituation,
    ]);

    $this
        ->withResourceType('occupancies')
        ->doRead($occupancy->getKey())
        ->assertOk()
        ->assertFetchedOne($occupancy)
        ->assertJsonSchema('schemas/occupancy.show.json');
})->with('residentialSituationProvider');

it('sets valid residential category enum values', function (?string $residentialCategory): void {
    /** @var \App\Models\Application\Occupancy $occupancy */
    $occupancy = Occupancy::factory()->create([
        'residential_category' => $residentialCategory,
    ]);

    $this
        ->withResourceType('occupancies')
        ->doRead($occupancy->getKey())
        ->assertOk()
        ->assertFetchedOne($occupancy)
        ->assertJsonSchema('schemas/occupancy.show.json');
})->with('residentialCategoryProvider');

it('sets valid occupancy situation enum values', function (?string $occupancySituation): void {
    /** @var \App\Models\Application\Occupancy $occupancy */
    $occupancy = Occupancy::factory()->ownerOccupied()->create([
        'occupancy_situation' => $occupancySituation,
    ]);

    $this
        ->withResourceType('occupancies')
        ->doRead($occupancy->getKey())
        ->assertOk()
        ->assertFetchedOne($occupancy)
        ->assertJsonSchema('schemas/occupancy.show.json');
})->with('occupancySituationProvider');

it('identifies the invalid residential situation enum values', function (?string $residentialSituation, int $status): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();
    $this
        ->withResourceType('occupancies')
        ->doCreate([
            'type' => 'occupancies',
            'attributes' => [
                'start-date' => '2012-02-01',
                'end-date' => '2016-01-01',
                'residential-situation' => $residentialSituation,
                'residential-category' => 'Renting',
                'occupancy-situation' => 'Previous',
                'estimated-term-in-months' => 10,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus($status);
})->with('invalidDataProvider');

it('identifies the invalid residential category enum values', function (?string $residentialCategory, int $status): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();
    $this
        ->withResourceType('occupancies')
        ->doCreate([
            'type' => 'occupancies',
            'attributes' => [
                'start-date' => '2012-02-01',
                'end-date' => '2016-01-01',
                'residential-situation' => 'Renter - Agent',
                'residential-category' => $residentialCategory,
                'occupancy-situation' => 'Previous',
                'estimated-term-in-months' => 10,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus($status);
})->with('invalidDataProvider');

it('identifies the invalid occupancy situation enum values', function (?string $occupancySituation, int $status): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $this
        ->withResourceType('occupancies')
        ->doCreate([
            'type' => 'occupancies',
            'attributes' => [
                'start-date' => '2012-02-01',
                'end-date' => '2016-01-01',
                'residential-situation' => 'Renter - Agent',
                'residential-category' => 'Renting',
                'occupancy-situation' => $occupancySituation,
                'estimated-term-in-months' => 10,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus($status);
})->with('invalidDataProvider');

dataset('residentialSituationProvider', function () {
    yield 'Boarder' => ['Boarder'];

    yield 'Employer Provided' => ['Employer Provided'];

    yield 'Living With Parents' => ['Living With Parents'];

    yield 'Mortgage - Owner Occupied' => ['Mortgage - Owner Occupied'];

    yield 'Own Outright' => ['Own Outright'];

    yield 'Renter - Agent' => ['Renter - Agent'];

    yield 'Renter - Private' => ['Renter - Private'];

    yield 'Null' => [null];
});

dataset('residentialCategoryProvider', function () {
    yield 'Renting' => ['Renting'];

    yield 'Owner Occupied' => ['Owner Occupied'];

    yield 'Other' => ['Other'];

    yield 'Null' => [null];
});

dataset('occupancySituationProvider', function () {
    yield 'Current' => ['Current'];

    yield 'Previous' => ['Previous'];

    yield 'Null' => [null];
});

dataset('invalidDataProvider', function () {
    return [
        'Invalid' => ['Invalid', 422],
    ];
});
