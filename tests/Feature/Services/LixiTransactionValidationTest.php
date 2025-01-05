<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Events\Services\TriggeredService;
use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services', 'Lixi');

beforeEach(function () {
    Bus::fake([
        CreateFoldersForApplication::class,
    ]);
});

it('requires the lixi package', function () {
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
});

it('requires a valid lixi package', function (array $package) {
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
})->with('invalidPackageProvider');

it('requires a valid transaction type', function () {
    Storage::fake();

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => [
                'Package' => [
                    'Content' => [
                        'Application' => [
                            'PersonApplicant' => [
                                [
                                    '@ApplicantType' => 'Borrower',
                                ],
                            ],
                        ],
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
});

it('requires a valid transaction version', function () {
    Storage::fake();

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => [
                'Package' => [
                    'Content' => [
                        'Application' => [
                            'PersonApplicant' => [
                                [
                                    '@ApplicantType' => 'Borrower',
                                ],
                            ],
                        ],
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
});

it('requires the loan writer to be present', function () {
    Storage::fake();

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => [
                'Package' => [
                    'Content' => [
                        'Application' => [
                            'PersonApplicant' => [
                                [
                                    '@ApplicantType' => 'Borrower',
                                ],
                            ],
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
});

it('requires the loan writer must exist', function () {
    Storage::fake();

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => [
                'Package' => [
                    'Content' => [
                        'Application' => [
                            'PersonApplicant' => [
                                [
                                    '@ApplicantType' => 'Borrower',
                                ],
                            ],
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
});

it('requires the loan writer must be active', function () {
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
                            'PersonApplicant' => [
                                [
                                    '@ApplicantType' => 'Borrower',
                                ],
                            ],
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
});

it('requires a group be present', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
        ])
        ->assertJsonValidationErrors('groups.id')
        ->assertStatus(422);
});

it('requires a user be present', function () {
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
});

it('requires a valid group that can own applications is present', function () {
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
});

it('requires that the group id is an integer', function () {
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
});

it('requires a group that can own applications', function () {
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
});

it('disallows a group the request user cannot access', function () {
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
});

it('allows a group the request user can access', function () {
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
});

it('requires a valid loan type when present', function () {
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
});

it('requires a valid loan product when present', function () {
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
});

it('requires a valid loan kind when present', function () {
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
});

it('requires an active introducer', function () {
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
                            'PersonApplicant' => [
                                [
                                    '@ApplicantType' => 'Borrower',
                                ],
                            ],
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
});

it('allows empty introducer if loanwriter is present', function () {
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
                                    '@ApplicantType' => 'Borrower',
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
});

it('allows missing introducer if loanwriter is present', function () {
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
                                    '@ApplicantType' => 'Borrower',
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
});

it('requires at lease some applicant', function () {
    Storage::fake();

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => [
                'Package' => [
                    'Content' => [
                        'Application' => [],
                    ],
                ],
            ],
        ])
        ->assertJsonValidationErrors([
            'lixi.Package.Content.Application.Applicant' => 'Unable to determine loan applicant from package content.',
        ])
        ->assertStatus(422);

    Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");
});

dataset('invalidPackageProvider', function () {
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
});
