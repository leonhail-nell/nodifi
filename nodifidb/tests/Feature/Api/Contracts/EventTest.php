<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class EventTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_events()
    {
        $this
            ->withResourceType('events')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/event.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_event()
    {
        /* @var \App\Models\Application\Event $event */
        $event = FactoryHelpers::factory('events')->create();

        $this
            ->withResourceType('events')
            ->doRead($event->getKey())
            ->assertOk()
            ->assertFetchedOne($event)
            ->assertJsonSchema('schemas/event.show.json');
    }
}
