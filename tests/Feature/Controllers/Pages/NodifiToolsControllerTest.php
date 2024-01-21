<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

it('returns the correct page data', function () {
    $this->actingAs($this->resolveActor('admin'))
        ->get('/tools')
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('NodifiToolsPage')
            ->has('nodifiCloudAccessToken')
        );
});
