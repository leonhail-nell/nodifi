<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Services
 */
class LixiTransactionValidationTest extends TenantedTestCase
{
    /** @test */
    public function it_requires_the_lixi_package(): void
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('lixi')
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);

        Storage::assertExists($key = "lixi-request-{$response->headers->get('X-Request-ID')}");

        // This ensures we are only ever storing the *encrypted* Lixi package
        $this->assertStringNotContainsString('"lixi"', Storage::get($key));
    }

    /**
     * @test
     *
     * @dataProvider invalidPackageProvider
     */
    public function it_requires_a_valid_lixi_package(array $package): void
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $package,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('lixi')
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);

        Storage::assertExists($key = "lixi-request-{$response->headers->get('X-Request-ID')}");

        // This ensures we are only ever storing the *encrypted* Lixi package
        $this->assertStringNotContainsString('"lixi"', Storage::get($key));
    }

    /** @test */
    public function it_requires_a_valid_transaction_type(): void
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => [
                    'Package' => [
                        'Content' => [
                            'Application' => [],
                        ],
                        'SchemaVersion' => [
                            '@LIXITransactionType' => 'ACC',
                            '@LIXIVersion' => '2.6.35',
                        ],
                    ],
                ],
            ])
            ->assertJsonValidationErrors('lixi.Package.SchemaVersion.@LIXITransactionType')
            ->assertStatus(422);

        Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_requires_a_valid_transaction_version(): void
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => [
                    'Package' => [
                        'Content' => [
                            'Application' => [],
                        ],
                        'SchemaVersion' => [
                            '@LIXITransactionType' => 'CAL',
                            '@LIXIVersion' => '2.6.34',
                        ],
                    ],
                ],
            ])
            ->assertJsonValidationErrors('lixi.Package.SchemaVersion.@LIXIVersion')
            ->assertStatus(422);

        Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_requires_the_loan_writer_to_be_present(): void
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => [
                    'Package' => [
                        'Content' => [
                            'Application' => [
                                'SalesChannel' => [
                                    'LoanWriter' => null,
                                ],
                            ],
                        ],
                    ],
                ],
            ])
            ->assertJsonValidationErrors('lixi.Package.Content.Application.SalesChannel.LoanWriter')
            ->assertStatus(422);

        Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_requires_the_loan_writer_must_exist(): void
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => [
                    'Package' => [
                        'Content' => [
                            'Application' => [
                                'SalesChannel' => [
                                    'LoanWriter' => [
                                        'Contact' => [
                                            '@Email' => 'not.real@nodifi.test',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ])
            ->assertJsonValidationErrors('lixi.Package.Content.Application.SalesChannel.LoanWriter.Contact.@Email')
            ->assertStatus(422);

        Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_requires_the_loan_writer_must_be_active(): void
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        User::factory()->inactive()->create([
            'email' => 'not.active@nodifi.test',
        ]);

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => [
                    'Package' => [
                        'Content' => [
                            'Application' => [
                                'SalesChannel' => [
                                    'LoanWriter' => [
                                        'Contact' => [
                                            '@Email' => 'not.active@nodifi.test',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ])
            ->assertJsonValidationErrors('lixi.Package.Content.Application.SalesChannel.LoanWriter.Contact.@Email')
            ->assertStatus(422);

        Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_requires_a_group_be_present(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
            ])
            ->assertJsonValidationErrors('groups.id')
            ->assertStatus(422);
    }

    /** @test */
    public function it_requires_a_user_be_present(): void
    {
        Passport::actingAs($actor = $this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'groups' => [
                    'id' => $actor->groups->first()->getKey(),
                ],
            ])
            ->assertJsonValidationErrors('users.id')
            ->assertStatus(422);
    }

    /** @test */
    public function it_requires_a_valid_group_that_can_own_applications_is_present(): void
    {
        /** @var \App\User $actor */
        Passport::actingAs($actor = $this->resolveActor('admin'));

        $this
            ->withoutExceptionHandling()
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'groups' => [
                    'id' => '9999999',
                ],
                'users' => [
                    'id' => $actor->getKey(),
                ],
            ])
            ->assertJsonValidationErrors('groups.id')
            ->assertStatus(422);
    }

    /** @test */
    public function it_requires_that_the_group_id_is_an_integer(): void
    {
        /** @var \App\User $actor */
        Passport::actingAs($actor = $this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'groups' => [
                    'id' => 'invalid',
                ],
                'users' => [
                    'id' => $actor->getKey(),
                ],
            ])
            ->assertJsonValidationErrors('groups.id')
            ->assertStatus(422);
    }

    /** @test */
    public function it_requires_a_group_that_can_own_applications(): void
    {
        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->cannotOwnApplications()->create();

        /** @var \App\User $actor */
        $actor = tap($this->resolveActor('admin'), fn (User $user) => $user->groups()->attach($group));

        Passport::actingAs($actor);

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'groups' => [
                    'id' => $group->getKey(),
                ],
                'users' => [
                    'id' => $actor->getKey(),
                ],
            ])
            ->assertJsonValidationErrors('groups.id')
            ->assertStatus(422);
    }

    /** @test */
    public function it_disallows_a_group_the_request_user_cannot_access(): void
    {
        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->canOwnApplications()->create();

        /** @var \App\User $actor */
        Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'groups' => [
                    'id' => $group->getKey(),
                ],
                'users' => [
                    'id' => $actor->getKey(),
                ],
            ])
            ->assertForbidden();
    }

    /** @test */
    public function it_allows_a_group_the_request_user_can_access(): void
    {
        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->canOwnApplications()->create();

        /** @var \App\User $actor */
        $actor = tap($this->resolveActor('tenant_app_manager'), fn (User $actor) => $actor->groups()->attach($group));

        User::factory()->active()->create([
            'email' => 'chris.sims@nodifi.test',
        ])->groups()->attach($actor->groups->first());

        Passport::actingAs($actor);

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'groups' => [
                    'id' => $group->getKey(),
                ],
                'users' => [
                    'id' => $actor->getKey(),
                ],
            ])
            ->assertCreated();
    }

    /** @test */
    public function it_requires_a_valid_loan_type_when_present(): void
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'loans' => [
                    'type' => 'Invalid type',
                ],
            ])
            ->assertJsonValidationErrors('loans.type')
            ->assertStatus(422);
    }

    /** @test */
    public function it_requires_a_valid_loan_product_when_present(): void
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'loans' => [
                    'product' => 'Invalid type',
                ],
            ])
            ->assertJsonValidationErrors('loans.product')
            ->assertStatus(422);
    }

    /** @test */
    public function it_requires_a_valid_loan_kind_when_present(): void
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'loans' => [
                    'kind' => 'Invalid kind',
                ],
            ])
            ->assertJsonValidationErrors('loans.kind')
            ->assertStatus(422);
    }

    /** @test */
    public function it_requires_an_active_introducer(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        User::factory()->inactive()->create([
            'email' => 'tnf.test@nodifi.test',
        ]);

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => [
                    'Package' => [
                        'Content' => [
                            'Application' => [
                                'SalesChannel' => [
                                    'Introducer' => [
                                        '@IntroducerID' => 'tnf.test@nodifi.test',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ])
            ->assertJsonValidationErrors('lixi.Package.Content.Application.SalesChannel.Introducer.@IntroducerID')
            ->assertStatus(422);
    }

    /** @test */
    public function it_allows_empty_introducer_if_loanwriter_is_present(): void
    {
        Passport::actingAs($actor = $this->resolveActor('admin'));

        User::factory()->active()->create([
            'email' => 'hybrid.test@nodifi.test',
        ]);

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => [
                    'Package' => [
                        'Content' => [
                            'Application' => [
                                'PersonApplicant' => [
                                    [
                                        '@UniqueID' => 'ABC123',
                                        '@PrimaryApplicant' => 'Yes',
                                        'Contact' => [
                                            'EmailAddress' => [
                                                ['email' => 'applicant@nodifi.test'],
                                            ],
                                        ],
                                    ],
                                ],
                                'SalesChannel' => [
                                    'Introducer' => [
                                        '@IntroducerID' => null,
                                    ],
                                    'LoanWriter' => [
                                        'Contact' => [
                                            '@Email' => 'hybrid.test@nodifi.test',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'users' => [
                    'id' => $actor->id,
                ],
                'groups' => [
                    'id' => $actor->groups->first()->id,
                ],
            ])
            ->assertCreated();
    }

    /** @test */
    public function it_allows_missing_introducer_if_loanwriter_is_present(): void
    {
        Passport::actingAs($actor = $this->resolveActor('admin'));

        User::factory()->active()->create([
            'email' => 'hybrid.test@nodifi.test',
        ]);

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => [
                    'Package' => [
                        'Content' => [
                            'Application' => [
                                'PersonApplicant' => [
                                    [
                                        '@UniqueID' => 'ABC123',
                                        '@PrimaryApplicant' => 'Yes',
                                        'Contact' => [
                                            'EmailAddress' => [
                                                ['email' => 'applicant@nodifi.test'],
                                            ],
                                        ],
                                    ],
                                ],
                                'SalesChannel' => [
                                    'LoanWriter' => [
                                        'Contact' => [
                                            '@Email' => 'hybrid.test@nodifi.test',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'users' => [
                    'id' => $actor->id,
                ],
                'groups' => [
                    'id' => $actor->groups->first()->id,
                ],
            ])
            ->assertCreated();
    }

    public function invalidPackageProvider(): iterable
    {
        yield 'Empty' => [[]];
        yield 'No content' => [['Package' => []]];
        yield 'No application' => [['Package' => ['Content' => []]]];
        yield 'Invalid data' => [
            [
                'Package' => [
                    'Content' => [
                        'Application' => [
                            'Address' => [
                                [
                                    '@AustralianPostCode' => 1234,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
