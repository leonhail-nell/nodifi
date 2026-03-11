<?php

declare(strict_types=1);

use App\Models\Knowledge\Lender;
use App\Models\Knowledge\LenderContact;
use Database\Seeders\Tests\PrimeLenderTestSeeder;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\ResolvesTestingActors;
use Tests\KnowledgeTestCase;

uses(
    KnowledgeTestCase::class,
    AuthenticatesApiUsers::class,
    ResolvesTestingActors::class,
)->group('Knowledge');

beforeEach(function () {
    config(['features.broker_bible.enabled' => true]);
});

it('can load the broker bible service', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('run-broker-bible'))
        ->assertOk();
});

it('disallows unauthenticated users', function () {
    $this
        ->getJson(route('run-broker-bible'))
        ->assertUnauthorized();
});

it('disallows guest users', function () {
    $this
        ->getJson(route('run-broker-bible'), $this->authenticateAsGuest())
        ->assertUnauthorized();
});

it('returns lenders', function () {
    $this->seed(PrimeLenderTestSeeder::class);

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->getJson(route('run-broker-bible'))
        ->assertJsonFragment([
            'name' => 'The Prime Lender',
            'logo' => 'lender-logo-theprimelender',
            'categories' => ['prime'],
            'applicant-types' => ['Consumer'],
            'loan-types' => ['Secured'],
        ])
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

it('does not return inactive lenders', function () {
    $this->seed(PrimeLenderTestSeeder::class);

    Lender::factory()->inactive()->create([
        'name' => 'The Inactive Lender',
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->getJson(route('run-broker-bible'))
        ->assertJsonMissing([
            'name' => 'The Inactive Lender',
        ])
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

it('ensures consistent array output', function () {
    Lender::factory()->active()->create([
        'name' => 'Not very detailed',
        'categories' => null,
        'applicant_types' => null,
        'loan_types' => null,
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->getJson(route('run-broker-bible'))
        ->assertJsonFragment([
            'name' => 'Not very detailed',
            'categories' => [],
            'applicant-types' => [],
            'loan-types' => [],
            'facets' => [
                'commercial' => [],
                'consumer' => [],
            ],
        ])
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

it('always sorts asset types alphabetically', function () {
    Lender::factory()->active()
        ->create()
        ->facets()->create([
            'applicant_type' => 'Consumer',
            'loan_type' => 'secured',
            'type' => 'asset-types',
            'label' => implode("\n", [
                'Watercraft',
                'Other',
                'Cars',
                'Other Vehicles',
            ]),
        ]);

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('run-broker-bible'))
        ->assertJson([
            'data' => [
                [
                    'facets' => [
                        'consumer' => [
                            'asset-types' => [
                                'data' => [
                                    'secured' => [
                                        'label' => implode("\n", [
                                            'Cars',
                                            'Other',
                                            'Other Vehicles',
                                            'Watercraft',
                                        ]),
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ])
        ->assertOk();
});

it('returns unique asset types only', function () {
    Lender::factory()->active()
        ->create()
        ->facets()->create([
            'applicant_type' => 'Consumer',
            'loan_type' => 'secured',
            'type' => 'asset-types',
            'label' => implode("\n", [
                'Cars',
                'Watercraft',
                'Other',
                'Cars     ',
                'Other Vehicles',
                'WaterCraft',
            ]),
        ]);

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('run-broker-bible'))
        ->assertJson([
            'data' => [
                [
                    'facets' => [
                        'consumer' => [
                            'asset-types' => [
                                'data' => [
                                    'secured' => [
                                        'label' => implode("\n", [
                                            'Cars',
                                            'Other',
                                            'Other Vehicles',
                                            'Watercraft',
                                        ]),
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ])
        ->assertOk();
});

it('returns correct categories only', function () {
    Lender::factory()->active()->create([
        'name' => 'Test lender',
        'categories' => [
            'prime' => true,
            'midprime' => true,
            'subprime' => false,
        ],
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('run-broker-bible'))
        ->assertJsonFragment([
            'name' => 'Test lender',
            'categories' => ['prime', 'midprime'],
        ])
        ->assertOk();
});

it('returns applicant types alphabetically', function () {
    Lender::factory()->active()->create([
        'applicant_types' => ['Zebra', 'Apple'],
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('run-broker-bible'))
        ->assertJson([
            'data' => [
                [
                    'applicant-types' => [
                        'Apple',
                        'Zebra',
                    ],
                ],
            ],
        ])
        ->assertOk();
});

it('returns loan types alphabetically', function () {
    Lender::factory()->active()->create([
        'loan_types' => ['Xenarthra', 'Apple'],
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('run-broker-bible'))
        ->assertJson([
            'data' => [
                [
                    'loan-types' => [
                        'Apple',
                        'Xenarthra',
                    ],
                ],
            ],
        ])
        ->assertOk();
});

it('returns facets alphabetically', function () {
    /** @var \App\Models\Knowledge\Lender $lender */
    $lender = Lender::factory()->active()->create();
    $lender->facets()->createMany([
        ['type' => 'pay-day-lender', 'applicant_type' => 'Consumer'],
        ['type' => 'remote-locations', 'applicant_type' => 'Consumer'],
        ['type' => 'asset-types', 'applicant_type' => 'Consumer'],
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('run-broker-bible'))
        ->assertJson([
            'data' => [
                [
                    'facets' => [
                        'consumer' => [
                            'asset-types' => [],
                            'pay-day-lender' => [],
                            'remote-locations' => [],
                        ],
                    ],
                ],
            ],
        ])
        ->assertOk();
});

it('returns lenders by category then name', function () {
    Lender::factory()->active()->createMany([
        ['name' => 'Virtucon'],
        ['name' => 'Umbrella Corp.'],
        ['name' => 'Los Pollos Hermanos'],
        ['name' => 'Clampett Oil'],
        ['name' => 'Stark Industries'],
        ['name' => 'Oscorp'],
        ['name' => 'Gringotts'],
        ['name' => 'Nakatomi Trading Corp.'],
        ['name' => 'Acme Corp.'],
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('run-broker-bible'))
        ->tap(function (TestResponse $response) {
            expect(collect($response->json('data'))->pluck('name')->all())->toBe([
                'Acme Corp.',
                'Clampett Oil',
                'Gringotts',
                'Los Pollos Hermanos',
                'Nakatomi Trading Corp.',
                'Oscorp',
                'Stark Industries',
                'Umbrella Corp.',
                'Virtucon',
            ]);
        })
        ->assertOk();
});

it('respects feature flags', function (bool $enabled, int $status) {
    config(['features.broker_bible.enabled' => $enabled]);

    Passport::actingAs($this->resolveActor('admin'));

    $this->getJson(route('run-broker-bible'))->assertStatus($status);
})->with('featureFlagProvider');

it('should return facet with different applicant types and with type keys', function () {
    $lender = Lender::factory()->active()->create([
        'applicant_types' => ['Commercial', 'Consumer'],
        'loan_types' => ['Secured'],
    ]);

    $lender->facets()->createMany([
        ['loan_type' => 'Secured', 'applicant_type' => 'Commercial', 'type' => 'asset-types', 'name' => 'Asset Types'],
        ['loan_type' => 'Secured', 'applicant_type' => 'Commercial', 'type' => 'age-of-vehicle', 'name' => 'Age of Vehicle'],
        ['loan_type' => 'Secured', 'applicant_type' => 'Consumer', 'type' => 'asset-types', 'name' => 'Asset Types'],
        ['loan_type' => 'Secured', 'applicant_type' => 'Consumer', 'type' => 'age-of-vehicle', 'name' => 'Age of Vehicle'],
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $this->getJson(route('run-broker-bible'))
        ->assertOk()
        ->assertJson([
            'data' => [
                [
                    'facets' => [
                        'commercial' => [
                            'age-of-vehicle' => [
                                'applicant-type' => 'Commercial',
                                'name' => 'Age of Vehicle',
                                'data' => [
                                    'secured' => [
                                        'label' => null,
                                        'summary' => null,
                                    ],
                                ],
                            ],
                            'asset-types' => [
                                'applicant-type' => 'Commercial',
                                'name' => 'Asset Types',
                                'data' => [
                                    'secured' => [
                                        'label' => '',
                                        'summary' => null,
                                    ],
                                ],
                            ],
                        ],
                        'consumer' => [
                            'age-of-vehicle' => [
                                'applicant-type' => 'Consumer',
                                'name' => 'Age of Vehicle',
                                'data' => [
                                    'secured' => [
                                        'label' => null,
                                        'summary' => null,
                                    ],
                                ],
                            ],
                            'asset-types' => [
                                'applicant-type' => 'Consumer',
                                'name' => 'Asset Types',
                                'data' => [
                                    'secured' => [
                                        'label' => '',
                                        'summary' => null,
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
});

it('returns correct contact types', function () {
    $this->seed(PrimeLenderTestSeeder::class);

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->getJson(route('run-broker-bible'))
        ->assertJson([
            'data' => [
                [
                    'contacts' => [
                        'Broker Support' => [],
                        'Customer Support' => [],
                        'Individual' => [],
                    ],
                ],
            ],
        ])
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

test('individual contact can appear on multiple states', function () {
    $lender = Lender::factory()->active()->create(['name' => 'Virtucon']);

    $lender->contacts()->save(
        LenderContact::factory()->create([
            'type' => 'Individual',
            'name' => 'Myrna Reichel',
            'phone' => '(03) 9753 7392',
            'email' => 'jenkins.weston@example.com',
            'position' => 'Manager',
            'state' => ['nsw', 'vic', 'qld'],
        ])
    );

    $lender->contacts()->save(
        LenderContact::factory()->create([
            'type' => 'Individual',
            'name' => 'Angeline Towne',
            'phone' => '07-7555-2229',
            'email' => 'prohaska.geovanni@example.org',
            'position' => 'Manager',
            'state' => ['nsw', 'vic'],
        ])
    );

    $lender->contacts()->save(
        LenderContact::factory()->create([
            'type' => 'Individual',
            'name' => 'Raymond Vandervort I',
            'phone' => '0647-8117',
            'email' => 'mtorp@example.com',
            'position' => 'Janitor',
            'state' => ['nsw', 'tas'],
        ])
    );

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('run-broker-bible'))
        ->tap(function (TestResponse $response) {
            $data = $response->json('data.0.contacts.Individual');

            expect(count($data))->toEqual(4);

            expect($data)->toHaveKey('New South Wales');
            expect(count($data['New South Wales']))->toEqual(3);

            expect($data)->toHaveKey('Victoria');
            expect(count($data['Victoria']))->toEqual(2);

            expect($data)->toHaveKey('Queensland');
            expect(count($data['Queensland']))->toEqual(1);

            expect($data)->toHaveKey('Tasmania');
            expect(count($data['Tasmania']))->toEqual(1);
        })
        ->assertOk();
});
