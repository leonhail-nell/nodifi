<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Theme;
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

it('returns the paginated list of themes', function (): void {
    $this
        ->withResourceType('themes')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/theme.index.json');
});

it('checks the schema format of a single theme', function (): void {
    /** @var \App\Models\Application\Theme $theme */
    $theme = Theme::factory()->create();

    $this
        ->withResourceType('themes')
        ->doRead($theme->getKey())
        ->assertOk()
        ->assertFetchedOne($theme)
        ->assertJsonSchema('schemas/theme.show.json');
});
