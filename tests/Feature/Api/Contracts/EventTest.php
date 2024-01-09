<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Event;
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

it('returns the paginated list of events', function (): void {
    $this
        ->withResourceType('events')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/event.index.json');
});

it('checks the schema format of a single event', function (): void {
    /** @var \App\Models\Application\Event $event */
    $event = Event::factory()->create();

    $this
        ->withResourceType('events')
        ->doRead($event->getKey())
        ->assertOk()
        ->assertFetchedOne($event)
        ->assertJsonSchema('schemas/event.show.json');
});
