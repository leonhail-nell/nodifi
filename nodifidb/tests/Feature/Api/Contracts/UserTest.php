<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class UserTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_users()
    {
        $this
            ->withResourceType('users')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/user.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_user()
    {
        /* @var \App\User $user */
        $user = FactoryHelpers::factory('users')->create();

        $this
            ->withResourceType('users')
            ->doRead($user->getKey())
            ->assertOk()
            ->assertFetchedOne($user)
            ->assertJsonSchema('schemas/user.show.json');
    }

    /**
     * @test
     *
     * @dataProvider activeDataProvider
     */
    public function it_sets_valid_active_enum_values(?int $active)
    {
        /* @var \App\User $user */
        $user = FactoryHelpers::factory('users')->create([
            'active' => $active,
        ]);

        $this
            ->withResourceType('users')
            ->doRead($user->getKey())
            ->assertOk()
            ->assertFetchedOne($user)
            ->assertJsonSchema('schemas/user.show.json');
    }

    public function activeDataProvider(): iterable
    {
        yield 'Active' => [1];
        yield 'Inactive' => [0];
        yield 'Null' => [null];
    }
}
