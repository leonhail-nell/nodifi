<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\EventLog;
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

it('returns the paginated list of event logs', function (): void {
    /** @var \App\Models\Application\EventLog $eventLog */
    $eventLog = EventLog::factory()->times(2)->create();

    $this
        ->withResourceType('event-logs')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($eventLog)
        ->assertJsonSchema('schemas/event-log.index.json');
});

it('checks the schema format of a single event log', function (): void {
    /** @var \App\Models\Application\EventLog $eventLog */
    $eventLog = EventLog::factory()->create();

    $this
        ->withResourceType('event-logs')
        ->doRead($eventLog->getKey())
        ->assertOk()
        ->assertFetchedOne($eventLog)
        ->assertJsonSchema('schemas/event-log.show.json');
});
