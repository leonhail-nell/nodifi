<?php

declare(strict_types=1);

use App\Models\Application\ReferralHubAgreement;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

it('redirects to the home page when trying to access with authenticated Nodifi User', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.index'))
        ->assertRedirect('/home');
});

it('redirects to the create referral page when trying to access with authenticated AFX User with an active agreement', function () {
    config(['app.afx_domains' => ['nodifi.testing.localhost']]);

    ReferralHubAgreement::factory()->create([
        'group_id' => $this->resolveActor('admin')->defaultGroup->id,
        'executed_by_id' => $this->resolveActor('admin')->id,
    ]);

    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.index'))
        ->assertRedirect('/create-referral');
});

it('redirects to the marketplace when trying to access with authenticated AFX User with an inactive agreement', function () {
    config(['app.afx_domains' => ['nodifi.testing.localhost']]);

    ReferralHubAgreement::factory()->create([
        'group_id' => $this->resolveActor('admin')->defaultGroup->id,
        'executed_by_id' => $this->resolveActor('admin')->id,
        'terminated_at' => now(),
    ]);

    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.index'))
        ->assertRedirect('/marketplace');
});
