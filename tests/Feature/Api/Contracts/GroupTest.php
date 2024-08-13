<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Group;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('returns the paginated list of groups', function (): void {
    /** @var \App\Models\Application\Group $group */
    $group = Group::factory()->times(2)->create();

    $this
        ->withResourceType('groups')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/group.index.json');
});

it('sets valid group type enum values', function (?string $groupType): void {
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
})->with('groupTypeProvider');

dataset('groupTypeProvider', function () {
    yield 'Organisation' => ['Organisation'];

    yield 'Business Group' => ['Business Group'];

    yield 'Site' => ['Site'];

    yield 'Null' => [null];
});
