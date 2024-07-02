<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

it('returns ok response', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.dashboard'))
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Afx/DashboardPage')
        );
});
