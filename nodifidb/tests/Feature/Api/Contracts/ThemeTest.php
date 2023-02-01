<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Theme;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class ThemeTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_themes()
    {
        $this
            ->withResourceType('themes')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/theme.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_theme()
    {
        /** @var \App\Models\Application\Theme $theme */
        $theme = factory(Theme::class)->create();

        $this
            ->withResourceType('themes')
            ->doRead($theme->getKey())
            ->assertOk()
            ->assertFetchedOne($theme)
            ->assertJsonSchema('schemas/theme.show.json');
    }
}
