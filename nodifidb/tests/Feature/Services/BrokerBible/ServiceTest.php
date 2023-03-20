<?php

namespace Tests\Feature\Services\BrokerBible;

use Tests\TenantedTestCase;
use Tests\Concerns\FlagsFeatures;
use Spatie\Snapshots\MatchesSnapshots;
use Laravel\Passport\Passport;
use Illuminate\Testing\TestResponse;
use Database\Seeders\Tests\PrimeLenderTestSeeder;
use App\Models\Central\LenderContact;
use App\Models\Central\Lender;

/**
 * @group Services
 * @group BrokerBible
 */
class ServiceTest extends TenantedTestCase
{
    use FlagsFeatures;
    use MatchesSnapshots;

    protected $connectionsToTransact = [
        'central',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        config(['features.broker_bible.enabled' => true]);
    }

    /** @test */
    public function it_can_load_the_broker_bible_service()
    {
        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('run-broker-bible'))
            ->assertOk();
    }

    /** @test */
    public function it_disallows_unauthenticated_users()
    {
        $this
            ->getJson(route('run-broker-bible'))
            ->assertUnauthorized();
    }

    /** @test */
    public function it_disallows_guest_users()
    {
        $this
            ->getJson(route('run-broker-bible'), $this->authenticateAsGuest())
            ->assertForbidden();
    }

    /** @test */
    public function it_returns_lenders()
    {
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

        $this->assertMatchesJsonSnapshot($response->json());
    }

    /** @test */
    public function it_does_not_return_inactive_lenders()
    {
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

        $this->assertMatchesJsonSnapshot($response->json());
    }

    /** @test */
    public function it_ensures_consistent_array_output()
    {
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

        $this->assertMatchesJsonSnapshot($response->json());
    }

    /** @test */
    public function it_always_sorts_asset_types_alphabetically()
    {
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
    }

    /** @test */
    public function it_returns_unique_asset_types_only()
    {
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
    }

    /** @test */
    public function it_returns_correct_categories_only()
    {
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
    }

    /** @test */
    public function it_returns_applicant_types_alphabetically()
    {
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
    }

    /** @test */
    public function it_returns_loan_types_alphabetically()
    {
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
    }

    /** @test */
    public function it_returns_facets_alphabetically()
    {
        /** @var \App\Models\Central\Lender $lender */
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
    }

    /** @test */
    public function it_returns_lenders_by_category_then_name()
    {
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
                $this->assertSame([
                    'Acme Corp.',
                    'Clampett Oil',
                    'Gringotts',
                    'Los Pollos Hermanos',
                    'Nakatomi Trading Corp.',
                    'Oscorp',
                    'Stark Industries',
                    'Umbrella Corp.',
                    'Virtucon',
                ], collect($response->json('data'))->pluck('name')->all());
            })
            ->assertOk();
    }

    /**
     * @test
     *
     * @dataProvider featureFlagProvider
     */
    public function it_respects_feature_flags(bool $enabled, int $status)
    {
        config(['features.broker_bible.enabled' => $enabled]);

        Passport::actingAs($this->resolveActor('admin'));

        $this->getJson(route('run-broker-bible'))->assertStatus($status);
    }

    /** @test */
    public function it_should_return_facet_with_different_applicant_types_and_with_type_keys()
    {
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
    }

    /** @test */
    public function it_returns_correct_contact_types()
    {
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
                        ]
                    ],
                ]
            ])
            ->assertOk();
            
        $this->assertMatchesJsonSnapshot($response->json());
    }
    
    /** @test */
    public function individual_contact_can_appear_on_multiple_states()
    {
        $lender = Lender::factory()->active()->create(['name' => 'Virtucon']);
        
        $lender->contacts()->save(
            LenderContact::factory()->create([
                'type' => 'Individual',
                'name' => 'Myrna Reichel',
                'phone' => '(03) 9753 7392',
                'email' => 'jenkins.weston@example.com',
                'position' => 'Manager',
                'state' => ['nsw','vic','qld'],
            ])
        );

        $lender->contacts()->save(
            LenderContact::factory()->create([
                'type' => 'Individual',
                'name' => 'Angeline Towne',
                'phone' => '07-7555-2229',
                'email' => 'prohaska.geovanni@example.org',
                'position' => 'Manager',
                'state' => ['nsw','vic'],
            ])
        );

        $lender->contacts()->save(
            LenderContact::factory()->create([
                'type' => 'Individual',
                'name' => 'Raymond Vandervort I',
                'phone' => '0647-8117',
                'email' => 'mtorp@example.com',
                'position' => 'Janitor',
                'state' => ['nsw','tas'],
            ])
        );

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('run-broker-bible'))
            ->tap(function (TestResponse $response) {
                $data = $response->json('data.0.contacts.Individual');
                
                $this->assertEquals(4, count($data));
                
                $this->assertArrayHasKey('New South Wales', $data);
                $this->assertEquals(3, count($data['New South Wales']));
                
                $this->assertArrayHasKey('Victoria', $data);
                $this->assertEquals(2, count($data['Victoria']));
                
                $this->assertArrayHasKey('Queensland', $data);
                $this->assertEquals(1, count($data['Queensland']));
                
                $this->assertArrayHasKey('Tasmania', $data);
                $this->assertEquals(1, count($data['Tasmania']));
                
            })
            ->assertOk();
    }
}
