<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
);

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('can create a occupancy resource', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $this
        ->withResourceType('occupancies')
        ->doCreate([
            'type' => 'occupancies',
            'attributes' => [
                'start-date' => '2023-01-24',
                'end-date' => '2023-01-24',
                'residential-situation' => 'Renter - Private',
                'residential-category' => 'Renting',
                'occupancy-situation' => 'Previous',
                'estimated-term-in-months' => 10,
                'lender-pepper-is-mailing-residential' => 1,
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
        ->assertStatus(201);

    expect(Occupancy::exists())->toBeTrue();
});

it('can update occupancy resource', function () {
    $occupancy = Occupancy::factory()->withApplication()->create();

    $this
        ->withResourceType('occupancies')
        ->doUpdate([
            'type' => 'occupancies',
            'id' => (string) $occupancy->getKey(),
            'attributes' => [
                'residential-situation' => 'Renter - Private',
                'residential-category' => 'Renting',
            ],
        ])
        ->assertOk()
        ->assertJson([
            'data' => [
                'attributes' => [
                    'residential-situation' => 'Renter - Private',
                    'residential-category' => 'Renting',
                ],
            ],
        ]);
});

it('can delete any occupancy', function () {
    $occupancy = Occupancy::factory()->withApplication()->create();

    $this
        ->withResourceType('occupancies')
        ->doDelete($occupancy->getKey())
        ->assertStatus(204);
});

it('will check the valid residential situation enum values', function (?string $residentialSituation, int $status) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();
    $this
        ->withResourceType('occupancies')
        ->doCreate([
            'type' => 'occupancies',
            'attributes' => [
                'residential-situation' => $residentialSituation,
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
})->with('residentialSituationDataProvider');

it('will check the valid residential category enum values', function (?string $residentialCategory, int $status) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();
    $this
        ->withResourceType('occupancies')
        ->doCreate([
            'type' => 'occupancies',
            'attributes' => [
                'residential-category' => $residentialCategory,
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
})->with('residentialCategoryDataProvider');

it('will check the valid occupancy situation enum values', function (?string $occupancySituation, int $status) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();
    $this
        ->withResourceType('occupancies')
        ->doCreate([
            'type' => 'occupancies',
            'attributes' => [
                'occupancy-situation' => $occupancySituation,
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
})->with('occupancySituationDataProvider');

dataset('residentialSituationDataProvider', function () {
    return [
        'Boarder' => ['Boarder', 201],
        'Employer Provided' => ['Employer Provided', 201],
        'Living With Parents' => ['Living With Parents', 201],
        'Mortgage - Owner Occupied' => ['Mortgage - Owner Occupied', 201],
        'Own Outright' => ['Own Outright', 201],
        'Renter - Agent' => ['Renter - Agent', 201],
        'Renter - Private' => ['Renter - Private', 201],
        'Invalid' => ['Invalid', 422],
        'Null' => [null, 201],
    ];
});

dataset('residentialCategoryDataProvider', function () {
    return [
        'Renting' => ['Renting', 201],
        'Owner Occupied' => ['Owner Occupied', 201],
        'Other' => ['Other', 201],
        'Invalid' => ['Invalid', 422],
        'Null' => [null, 201],
    ];
});

dataset('occupancySituationDataProvider', function () {
    return [
        'Current' => ['Current', 201],
        'Previous' => ['Previous', 201],
        'Invalid' => ['Invalid', 422],
        'Null' => [null, 201],
    ];
});
