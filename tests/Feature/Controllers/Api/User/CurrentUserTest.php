<?php

declare(strict_types=1);

use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns_the_user', function () {
    $user = $this->resolveActor('user');

    $this
        ->getJson(route('api.v2.users.current-user'), $this->authenticateAs($user))
        ->assertOk()
        ->assertJsonFragment([
            'id' => $user->id,
            'features' => [
                'applications' => false,
                'tickAndFlicks' => false,
                'quotes' => false,
                'scenarios' => false,
                'applicationForms' => false,
                'equifax' => false,
                'integrations' => false,
                'internalUserFeatures' => true,
            ],
        ]);
});

it('is_authenticated', function () {
    $this
        ->getJson(route('api.v2.users.current-user'))
        ->assertUnauthorized();
});
