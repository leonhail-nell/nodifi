<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class EventLogTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_event_logs()
    {
        /** @var \App\Models\Application\EventLog $eventLog */
        $eventLog = FactoryHelpers::factory('event-logs', 2)->create();

        $this
            ->withResourceType('event-logs')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($eventLog)
            ->assertJsonSchema('schemas/event-log.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_event_log()
    {
        /* @var \App\Models\Application\EventLog $eventLog */
        $eventLog = FactoryHelpers::factory('event-logs')->create();

        $this
            ->withResourceType('event-logs')
            ->doRead($eventLog->getKey())
            ->assertOk()
            ->assertFetchedOne($eventLog)
            ->assertJsonSchema('schemas/event-log.show.json');
    }
}
