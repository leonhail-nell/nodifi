<?php

namespace Tests\Feature\Api\Contracts;

use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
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
    public function it_returns_the_paginated_list_of_users(): void
    {
        $this
            ->withResourceType('users')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/user.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_user(): void
    {
        /** @var \App\User $user */
        $user = User::factory()->create();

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
    public function it_sets_valid_active_enum_values(?int $active): void
    {
        /** @var \App\User $user */
        $user = User::factory()->create([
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
