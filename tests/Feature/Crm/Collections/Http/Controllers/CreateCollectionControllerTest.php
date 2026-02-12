<?php

declare(strict_types=1);

use App\Models\Application\Group;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    actingAs($this->broker);
});

it('requires a name', function () {
    postJson(
        uri: route('api.v2.groups.store'),
        data: []
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors('name');
});

it('creates a new collection', function () {
    postJson(
        uri: route('api.v2.groups.store'),
        data: [
            'name' => 'Test Collection',
            'groupSummary' => 'Some summary',
        ]
    )
        ->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('id')
        );

    expect($this->broker->defaultGroup->collections)
        ->toHaveCount(1)
        ->and($this->broker->defaultGroup->collections->first())
        ->name->toBe('Test Collection')
        ->summary->toBe('Some summary')
        ->owning_user_id->toBe($this->broker->id);
});
