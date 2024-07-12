<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;

use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');
});

it('rejects the route when trying to access with authenticated Nodifi User', function () {
    $this
        ->actingAs($this->actor)
        ->get(route('inertia.dashboard'))
        ->assertNotFound();
});

it('returns ok response when trying to access with authenticated AFX User', function () {
    config(['app.afx_domains' => ['nodifi.testing.localhost']]);
    $this->actor->defaultGroup()->update(['crm' => null]);

    $this
        ->actingAs($this->actor)
        ->get(route('inertia.dashboard'), ['HOST' => 'afx.test'])
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Afx/DashboardPage')
        );
});
