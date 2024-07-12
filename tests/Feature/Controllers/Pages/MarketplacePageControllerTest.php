<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');
});

it('returns ok response when trying to access with authenticated Nodifi User', function () {
    $this
        ->actingAs($this->actor)
        ->get(route('inertia.marketplace'))
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Afx/MarketplacePage')
        );
});

it('returns ok response when trying to access with authenticated AFX User', function () {
    config(['app.afx_domains' => ['nodifi.testing.localhost']]);
    $this->actor->defaultGroup()->update(['crm' => null]);

    $this
        ->actingAs($this->actor)
        ->get(route('inertia.marketplace'))
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Afx/MarketplacePage')
        );
});
