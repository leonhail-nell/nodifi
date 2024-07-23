<?php

declare(strict_types=1);

use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

it('redirects to the home page when trying to access with authenticated Nodifi User', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.index'))
        ->assertRedirect('/home');
});

it('redirects to the dashboard when trying to access with authenticated AFX User', function () {
    config(['app.afx_domains' => ['nodifi.testing.localhost']]);

    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.index'))
        ->assertRedirect('/create-referral');
});
