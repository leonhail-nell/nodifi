<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('GroupSettings');

it('returns ok response', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.settings.user'))
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Settings/UserSettingsPage')
        );
});

it('renders the correct page for afx', function () {
    config(['app.afx_domains' => ['nodifi.testing.localhost']]);

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.settings.user'))
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Afx/Settings/UserSettingsPage')
        );
});
