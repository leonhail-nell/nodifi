<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Commitment;
use App\Models\Application\Kind;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Term;
use App\Nodifi\Enum\Kinds\Part;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Database\Seeders\Terms\TermSeeder;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
);

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    Passport::actingAs($this->actor);
});

it('can create commitment without specific committed data', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
                'committed-users' => [
                    'data' => [
                        [
                            'type' => 'users',
                            'id' => (string) $this->actor->id,
                        ],
                    ],
                ],
            ],
        ])
        ->assertStatus(201)
        ->assertJsonFragment([
            'application' => [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                ],
            ],
            'terms' => [
                'data' => [
                    [
                        'type' => 'terms',
                        'id' => (string) $term->getKey(),
                    ],
                ],
            ],
            'committed-users' => [
                'data' => [
                    [
                        'type' => 'users',
                        'id' => (string) $this->actor->id,
                    ],
                ],
            ],
        ]);

    expect(Commitment::where('application_id', $application->getKey())->exists())->toBeTrue();
});

it('can create commitments without committed people', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
            ],
        ])
        ->assertStatus(201)
        ->assertJsonFragment([
            'application' => [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                ],
            ],
            'terms' => [
                'data' => [
                    [
                        'type' => 'terms',
                        'id' => (string) $term->getKey(),
                    ],
                ],
            ],
            'committed-people' => [
                'data' => [],
            ],
        ]);

    expect(Commitment::where('application_id', $application->getKey())->exists())->toBeTrue();
});

it('can create commitments without committed businesses', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
            ],
        ])
        ->assertStatus(201)
        ->assertJsonFragment([
            'application' => [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                ],
            ],
            'terms' => [
                'data' => [
                    [
                        'type' => 'terms',
                        'id' => (string) $term->getKey(),
                    ],
                ],
            ],
            'committed-businesses' => [
                'data' => [],
            ],
        ]);

    expect(Commitment::where('application_id', $application->getKey())->exists())->toBeTrue();
});

it('can create commitments without committed users', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
            ],
        ])
        ->assertStatus(201)
        ->assertJsonFragment([
            'application' => [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                ],
            ],
            'terms' => [
                'data' => [
                    [
                        'type' => 'terms',
                        'id' => (string) $term->getKey(),
                    ],
                ],
            ],
            'committed-users' => [
                'data' => [],
            ],
        ]);

    expect(Commitment::where('application_id', $application->getKey())->exists())->toBeTrue();
});

it('should be able to create commitment for one application with one people entity', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $primary = tap($application->people()->create(['last_name' => 'Doe']), function (Person $person) {
        /** @var \App\Models\Application\Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(
            Kind::make()->forceFill(['id' => (string) Part::applicant()])
        )->save();
    });

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
                'committed-people' => [
                    'data' => [
                        [
                            'type' => 'people',
                            'id' => (string) $primary->getKey(),
                        ],
                    ],
                ],
            ],
        ])
        ->assertStatus(201)
        ->assertJsonFragment([
            'application' => [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                ],
            ],
            'terms' => [
                'data' => [
                    [
                        'type' => 'terms',
                        'id' => (string) $term->getKey(),
                    ],
                ],
            ],
            'committed-people' => [
                'data' => [
                    [
                        'type' => 'people',
                        'id' => (string) $primary->getKey(),
                    ],
                ],
            ],
        ]);

    expect(Commitment::where('application_id', $application->getKey())->exists())->toBeTrue();
});

it('should be able to create commitment for one application with more than one people entity', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $kind = Kind::make()->forceFill(['id' => Part::applicant()]);

    /** @var \App\Models\Application\Lender $primary */
    $primary = tap($application->people()->create(['last_name' => 'Doe']), function (Person $person) use ($kind) {
        /** @var \App\Models\Application\Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate($kind)->save();
    });

    /** @var \App\Models\Application\Lender $nonPrimary */
    $nonPrimary = tap($application->people()->create(['first_name' => 'Jane', 'last_name' => 'Doe']), function (Person $person) use ($kind) {
        /** @var \App\Models\Application\Part $part */
        $part = $person->parentParts()->create(['priority' => 2]);
        $part->kind()->associate($kind)->save();
    });

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
                'committed-people' => [
                    'data' => [
                        [
                            'type' => 'people',
                            'id' => (string) $primary->getKey(),
                        ],
                        [
                            'type' => 'people',
                            'id' => (string) $nonPrimary->getKey(),
                        ],
                    ],
                ],
            ],
        ])
        ->assertStatus(201)
        ->assertJsonFragment([
            'application' => [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                ],
            ],
            'terms' => [
                'data' => [
                    [
                        'type' => 'terms',
                        'id' => (string) $term->getKey(),
                    ],
                ],
            ],
            'committed-people' => [
                'data' => [
                    [
                        'type' => 'people',
                        'id' => (string) $primary->getKey(),
                    ],
                    [
                        'type' => 'people',
                        'id' => (string) $nonPrimary->getKey(),
                    ],
                ],
            ],
        ]);

    expect(Commitment::where('application_id', $application->getKey())->exists())->toBeTrue();
});

it('should be able to create commitment for business entity', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    /** @var \App\Models\Application\Person $primary */
    $primary = tap($application->businesses()->create(['business_legal_name' => 'ABC Company']), function (Business $business) {
        /** @var \App\Models\Application\Part $part */
        $part = $business->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(
            Kind::make()->forceFill(['id' => Part::applicant()])
        )->save();
    });

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
                'committed-businesses' => [
                    'data' => [
                        [
                            'type' => 'businesses',
                            'id' => (string) $primary->getKey(),
                        ],
                    ],
                ],
            ],
        ])
        ->assertStatus(201)
        ->assertJsonFragment([
            'application' => [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                ],
            ],
            'terms' => [
                'data' => [
                    [
                        'type' => 'terms',
                        'id' => (string) $term->getKey(),
                    ],
                ],
            ],
            'committed-businesses' => [
                'data' => [
                    [
                        'type' => 'businesses',
                        'id' => (string) $primary->getKey(),
                    ],
                ],
            ],
        ]);

    expect(Commitment::where('application_id', $application->getKey())->exists())->toBeTrue();
});

it('should be able to create commitment for multilpe entity types', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Term $term1 */
    $term1 = Term::factory()->create();

    /** @var \App\Models\Application\Term $term2 */
    $term2 = Term::factory()->create();

    /** @var \App\Models\Application\Kind $kind */
    $kind = Kind::make()->forceFill(['id' => Part::applicant()]);

    /** @var \App\Models\Application\Person $peoplePrimary */
    $peoplePrimary = tap($application->people()->create([
        'last_name' => 'Doe',
    ]), function (Person $person) use ($kind) {
        /** @var \App\Models\Application\Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate($kind)->save();
    });

    /** @var \App\Models\Application\Person $peopleNonPrimary */
    $peopleNonPrimary = tap($application->people()->create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
    ]), function (Person $person) use ($kind) {
        /** @var \App\Models\Application\Part $part */
        $part = $person->parentParts()->create(['priority' => 2]);
        $part->kind()->associate($kind)->save();
    });

    /** @var \App\Models\Application\Business $businessPrimary */
    $businessPrimary = tap($application->businesses()->create([
        'business_legal_name' => 'ABC Company',
    ]), function (Business $business) use ($kind) {
        /** @var \App\Models\Application\Part $part */
        $part = $business->parentParts()->create(['priority' => 1]);
        $part->kind()->associate($kind)->save();
    });

    /** @var \App\Models\Application\Business $businessNonPrimary */
    $businessNonPrimary = tap($application->businesses()->create([
        'business_legal_name' => 'ABC Company',
    ]), function (Business $business) use ($kind) {
        /** @var \App\Models\Application\Part $part */
        $part = $business->parentParts()->create(['priority' => 2]);
        $part->kind()->associate($kind)->save();
    });

    $user = User::max('id');

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term1->getKey(),
                        ],
                        [
                            'type' => 'terms',
                            'id' => (string) $term2->getKey(),
                        ],
                    ],
                ],
                'committed-people' => [
                    'data' => [
                        [
                            'type' => 'people',
                            'id' => (string) $peoplePrimary->getKey(),
                        ],
                        [
                            'type' => 'people',
                            'id' => (string) $peopleNonPrimary->getKey(),
                        ],
                    ],
                ],
                'committed-businesses' => [
                    'data' => [
                        [
                            'type' => 'businesses',
                            'id' => (string) $businessPrimary->getKey(),
                        ],
                        [
                            'type' => 'businesses',
                            'id' => (string) $businessNonPrimary->getKey(),
                        ],
                    ],
                ],
                'committed-users' => [
                    'data' => [
                        [
                            'type' => 'users',
                            'id' => (string) $user,
                        ],
                        [
                            'type' => 'users',
                            'id' => (string) $this->actor->id,
                        ],
                    ],
                ],
            ],
        ])
        ->assertStatus(201)
        ->assertJsonFragment([
            'application' => [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                ],
            ],
            'terms' => [
                'data' => [
                    [
                        'type' => 'terms',
                        'id' => (string) $term1->getKey(),
                    ],
                    [
                        'type' => 'terms',
                        'id' => (string) $term2->getKey(),
                    ],
                ],
            ],
            'committed-people' => [
                'data' => [
                    [
                        'type' => 'people',
                        'id' => (string) $peoplePrimary->getKey(),
                    ],
                    [
                        'type' => 'people',
                        'id' => (string) $peopleNonPrimary->getKey(),
                    ],
                ],
            ],
            'committed-businesses' => [
                'data' => [
                    [
                        'type' => 'businesses',
                        'id' => (string) $businessPrimary->getKey(),
                    ],
                    [
                        'type' => 'businesses',
                        'id' => (string) $businessNonPrimary->getKey(),
                    ],
                ],
            ],
            'committed-users' => [
                'data' => [
                    [
                        'type' => 'users',
                        'id' => (string) $user,
                    ],
                    [
                        'type' => 'users',
                        'id' => (string) $this->actor->id,
                    ],
                ],
            ],
        ]);

    expect(Commitment::where('application_id', $application->getKey())->exists())->toBeTrue();
});

it('will not create commitment with invalid application', function () {
    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => 'i-do-not-exist',
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
            ],
        ])
        ->assertNotFound();

    expect(Commitment::where('application_id', 'i-do-not-exist')->doesntExist())->toBeTrue();
});

it('will not create commitment with invalid terms', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => 'i-do-not-exist',
                        ],
                    ],
                ],
            ],
        ])
        ->assertNotFound();

    expect(Commitment::where('application_id', $application->getKey())->doesntExist())->toBeTrue();
});

it('will not create commitment with invalid people entity', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
                'committed-people' => [
                    'data' => [
                        [
                            'type' => 'people',
                            'id' => 'i-do-not-exist',
                        ],
                    ],
                ],
            ],
        ])
        ->assertNotFound();

    expect(Commitment::where('application_id', $application->getKey())->doesntExist())->toBeTrue();
});

it('will not create commitment with invalid business entity', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
                'committed-businesses' => [
                    'data' => [
                        [
                            'type' => 'businesses',
                            'id' => 'i-do-not-exist',
                        ],
                    ],
                ],
            ],
        ])
        ->assertNotFound();

    expect(Commitment::where('application_id', $application->getKey())->doesntExist())->toBeTrue();
});

it('will not create commitment with invalid users entity', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('commitments')
        ->doCreate([
            'type' => 'commitments',
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
                'committed-users' => [
                    'data' => [
                        [
                            'type' => 'users',
                            'id' => 'i-do-not-exist',
                        ],
                    ],
                ],
            ],
        ])
        ->assertNotFound();

    expect(Commitment::where('application_id', $application->getKey())->doesntExist())->toBeTrue();
});

it('should not be able to update any commitment', function () {
    /** @var \App\Models\Application\Commitment $commitment */
    $commitment = Commitment::factory()->withTerms()->create();

    $this
        ->withResourceType('commitments')
        ->doUpdate([
            'type' => 'commitments',
            'id' => (string) $commitment->getKey(),
            'attributes' => [
                'committer_user_id' => (string) $this->actor->id,
            ],
        ])
        ->assertForbidden();
});

it('should not be able to delete any commitment', function () {
    /** @var \App\Models\Application\Commitment $commitment */
    $commitment = Commitment::factory()->withTerms()->create();

    $this
        ->withResourceType('commitments')
        ->doDelete($commitment->getKey())
        ->assertForbidden();
});

it('should be able to get the correct committed terms of the user in the application using term group', function (string $selectedLenderQuoteAlgorithmSlug, string $termSlug) {
    $this->seed(TermSeeder::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::firstWhere('application_id', $application->id);
    $loan->update(['selected_lender_quote_algorithm_slug' => $selectedLenderQuoteAlgorithmSlug]);

    /** @var \App\Models\Application\Term $term */
    $term = Term::firstWhere('slug', $termSlug);

    /** @var \App\Models\Application\Commitment $commitment */
    $commitment = $application->commitments()->save(
        Commitment::factory()->make([
            'committer_user_id' => $application->owner_user_id,
            'application_id' => $application->id,
        ])
    );
    $commitment->terms()->sync([$term->getKey()]);

    $commitment_data = $this
        ->withResourceType('commitments')
        ->doRead($commitment->getKey());

    expect($commitment_data->json('data.relationships.terms.data.0.id'))->toEqual($term->getKey());
})->with('termAndTermGroupProvider');

dataset('termAndTermGroupProvider', function () {
    yield 'Now Finance' => ['api-personal-now-finance', 'now-accuracy-001'];

    yield 'Society One' => ['api-personal-society-one', 'society-credit-check-001'];

    yield 'Plenti' => ['api-personal-plenti', 'plenti-privacy-001'];
});
