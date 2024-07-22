<?php

declare(strict_types=1);

use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('should forbid access to api docs when not logged in', function (): void {
    $this->getJson('api/docs/v1/introduction')
        ->assertStatus(401);
});

it('should forbid access to api docs when logged in but not admin', function (): void {
    $this->actingAs($this->resolveActor('user'));

    $this->getJson('api/docs/v1/introduction')
        ->assertStatus(302)
        ->assertRedirectToRoute('login');
});

it('should allow access when an admin user is logged in', function (): void {
    $this->actingAs($this->resolveActor('admin'));

    $this->getJson('api/docs/v1/introduction')
        ->assertStatus(200);
});
