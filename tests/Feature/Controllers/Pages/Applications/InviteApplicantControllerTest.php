<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('can invite an applicant', function () {
    $application = Application::factory()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->followingRedirects()
        ->put(route('inertia.applications.invite', [
            'application' => $application->guid,
        ]), [
            'email' => 'test@email.com',
        ])
        ->assertOk();
});

it('fails when inviting an applicant without permissions', function () {
    $application = Application::factory()->create();

    $this->actingAs($this->resolveActor('user'))
        ->followingRedirects()
        ->put(route('inertia.applications.invite', [
            'application' => $application->guid,
        ]), [
            'email' => 'test@email.com',
        ])
        ->assertForbidden();
});
