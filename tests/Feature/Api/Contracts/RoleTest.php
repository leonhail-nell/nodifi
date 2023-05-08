<?php

namespace Tests\Feature\Api\Contracts;

use App\Role;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

/**
 * Tests for Create, Update and Delete is not implemented.
 * Testing Listing, Showing only.
 */
class RoleTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_list_role_resource(): void
    {
        Role::factory()->times(20)->create();

        $this
            ->withResourceType('roles')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/role.index.json');
    }

    /** @test */
    public function it_can_show_role_resource(): void
    {
        /** @var \App\Models\Application\Role */
        $role = Role::factory()->create();

        $this
            ->withResourceType('roles')
            ->doRead($role->getKey())
            ->assertOk()
            ->assertFetchedOne($role)
            ->assertJsonSchema('schemas/role.show.json');
    }

    /**
     * @test
     *
     * @dataProvider activeDataProvider
     */
    public function it_sets_valid_active_enum_values(int $active): void
    {
        /** @var \App\Models\Application\Role */
        $role = Role::factory()->create([
            'active' => $active,
        ]);

        $this
            ->withResourceType('roles')
            ->doRead($role->getKey())
            ->assertOk()
            ->assertFetchedOne($role)
            ->assertJsonSchema('schemas/role.show.json');
    }

    public function activeDataProvider(): iterable
    {
        yield 'Active' => [1];
        yield 'Inactive' => [0];
    }
}
