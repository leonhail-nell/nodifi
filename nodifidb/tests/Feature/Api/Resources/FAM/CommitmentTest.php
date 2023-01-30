<?php

namespace Tests\Feature\Api\Resources\FAM;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Business;
use App\Models\Application\Commitment;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Term;
use App\Nodifi\Enum\Kinds\Part;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use TermSeeder;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class CommitmentTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected User $actor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('admin');

        Passport::actingAs($this->actor);
    }

    /** @test */
    public function it_can_create_commitment_without_specific_committed_data()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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

        $this->assertTrue(
            Resources::getModel('commitments')->where('application_id', $application->getKey())->exists()
        );
    }

    /** @test */
    public function it_can_create_commitments_without_committed_people()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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

        $this->assertTrue(Resources::getModel('commitments')->where('application_id', $application->getKey())->exists());
    }

    /** @test */
    public function it_can_create_commitments_without_committed_businesses()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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

        $this->assertTrue(Resources::getModel('commitments')->where('application_id', $application->getKey())->exists());
    }

    /** @test */
    public function it_can_create_commitments_without_committed_users()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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

        $this->assertTrue(Resources::getModel('commitments')->where('application_id', $application->getKey())->exists());
    }

    /** @test */
    public function it_should_be_able_to_create_commitment_for_one_application_with_one_people_entity()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

        $primary = tap($application->people()->create(['last_name' => 'Doe']), function (Person $person) {
            /** @var \App\Models\Application\Part $part */
            $part = $person->parentParts()->create(['priority' => 1]);
            $part->kind()->associate(
                Resources::getModel('kinds')->make()->forceFill(['id' => Part::applicant()])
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

        $this->assertTrue(
            Resources::getModel('commitments')->where('application_id', $application->getKey())->exists()
        );
    }

    /** @test */
    public function it_should_be_able_to_create_commitment_for_one_application_with_more_than_one_people_entity()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

        /** @var \App\Models\Application\Kind $kind */
        $kind = Resources::getModel('kinds')->make()->forceFill(['id' => Part::applicant()]);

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

        $this->assertTrue(
            Resources::getModel('commitments')->where('application_id', $application->getKey())->exists()
        );
    }

    /** @test */
    public function it_should_be_able_to_create_commitment_for_business_entity()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

        /** @var \App\Models\Application\Person $primary */
        $primary = tap($application->businesses()->create(['business_legal_name' => 'ABC Company']), function (Business $business) {
            /** @var \App\Models\Application\Part $part */
            $part = $business->parentParts()->create(['priority' => 1]);
            $part->kind()->associate(
                Resources::getModel('kinds')->make()->forceFill(['id' => Part::applicant()])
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

        $this->assertTrue(
            Resources::getModel('commitments')->where('application_id', $application->getKey())->exists()
        );
    }

    /** @test */
    public function it_should_be_able_to_create_commitment_for_multilpe_entity_types()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Term $term1 */
        $term1 = FactoryHelpers::factory('terms')->create();

        /** @var \App\Models\Application\Term $term2 */
        $term2 = FactoryHelpers::factory('terms')->create();

        /** @var \App\Models\Application\Kind $kind */
        $kind = Resources::getModel('kinds')->make()->forceFill(['id' => Part::applicant()]);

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

        /** @var \App\User $user */
        $user = Resources::getModel('users')->max('id');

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

        $this->assertTrue(
            Resources::getModel('commitments')->where('application_id', $application->getKey())->exists()
        );
    }

    /** @test */
    public function it_will_not_create_commitment_with_invalid_application()
    {
        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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

        $this->assertTrue(
            Resources::getModel('commitments')->where('application_id', 'i-do-not-exist')->doesntExist()
        );
    }

    /** @test */
    public function it_will_not_create_commitment_with_invalid_terms()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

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

        $this->assertTrue(
            Resources::getModel('commitments')->where('application_id', $application->getKey())->doesntExist()
        );
    }

    /** @test */
    public function it_will_not_create_commitment_with_invalid_people_entity()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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

        $this->assertTrue(
            Resources::getModel('commitments')->where('application_id', $application->getKey())->doesntExist()
        );
    }

    /** @test */
    public function it_will_not_create_commitment_with_invalid_business_entity()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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

        $this->assertTrue(
            Resources::getModel('commitments')->where('application_id', $application->getKey())->doesntExist()
        );
    }

    /** @test */
    public function it_will_not_create_commitment_with_invalid_users_entity()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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

        $this->assertTrue(
            Resources::getModel('commitments')->where('application_id', $application->getKey())->doesntExist()
        );
    }

    /** @test */
    public function it_should_not_be_able_to_update_any_commitment()
    {
        /** @var \App\Models\Application\Commitment $application */
        $commitment = FactoryHelpers::factory('commitments')->state('with-terms')->create();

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
    }

    /** @test */
    public function it_should_not_be_able_to_delete_any_commitment()
    {
        /** @var \App\Models\Application\Commitment $application */
        $commitment = FactoryHelpers::factory('commitments')->state('with-terms')->create();

        $this
            ->withResourceType('commitments')
            ->doDelete($commitment->getKey())
            ->assertForbidden();
    }

    /**
     * @test
     *
     * @dataProvider termAndTermGroupProvider
     */
    public function it_should_be_able_to_get_the_correct_committed_terms_of_the_user_in_the_application_using_term_group(
        string $selectedLenderQuoteAlgorithmSlug,
        string $termSlug
    ) {
        $this->seed(TermSeeder::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('with-loan')->create([
            'owner_user_id' => $this->actor->id,
        ]);

        /** @var \App\Models\Application\Loan $loan */
        $loan = Loan::firstWhere('application_id', $application->id);
        $loan->update(['selected_lender_quote_algorithm_slug' => $selectedLenderQuoteAlgorithmSlug]);

        /** @var \App\Models\Application\Term $term */
        $term = Term::firstWhere('slug', $termSlug);

        /** @var \App\Models\Application\Commitment $commitment */
        $commitment = $application->commitments()->save(
            factory(Commitment::class)->make([
                'committer_user_id' => $application->owner_user_id,
                'application_id' => $application->id,
            ])
        );
        $commitment->terms()->sync([$term->getKey()]);

        $commitment_data = $this
            ->withResourceType('commitments')
            ->doRead($commitment->getKey());

        $this->assertEquals($term->getKey(), $commitment_data->json('data.relationships.terms.data.0.id'));
    }

    public function termAndTermGroupProvider(): iterable
    {
        yield 'Now Finance' => ['api-personal-now-finance', 'now-accuracy-001'];
        yield 'Society One' => ['api-personal-society-one', 'society-credit-check-001'];
        yield 'Plenti' => ['api-personal-plenti', 'plenti-privacy-001'];
    }
}
