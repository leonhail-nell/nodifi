<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\User;

use Tests\TenantedTestCase;

class CurrentUserTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_the_user(): void
    {
        $user = $this->resolveActor('user');

        $this
            ->getJson(route('api.v2.users.current-user'), $this->authenticateAs($user))
            ->assertOk()
            ->assertJsonFragment([
                'id' => $user->id,
            ]);
    }

    /** @test */
    public function it_is_authenticated(): void
    {
        $this
            ->getJson(route('api.v2.users.current-user'))
            ->assertUnauthorized();
    }
}
