<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Group;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class GroupTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_groups(): void
    {
        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->times(2)->create();

        $this
            ->withResourceType('groups')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/group.index.json');
    }

    /**
     * @test
     *
     * @dataProvider groupTypeProvider
     */
    public function it_sets_valid_group_type_enum_values(?string $groupType): void
    {
        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->create([
            'group_type' => $groupType,
        ]);

        $this
            ->withResourceType('groups')
            ->doRead($group->getKey())
            ->assertOk()
            ->assertFetchedOne($group)
            ->assertJsonSchema('schemas/group.show.json');
    }

    public function groupTypeProvider(): iterable
    {
        yield 'Organisation' => ['Organisation'];
        yield 'Business Group' => ['Business Group'];
        yield 'Site' => ['Site'];
        yield 'Null' => [null];
    }
}
