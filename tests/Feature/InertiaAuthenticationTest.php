<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TenantedTestCase;

/**
 * @group Inertia
 */
class InertiaAuthenticationTest extends TenantedTestCase
{
    /** @test */
    public function it_should_redirect_to_login_if_unauthenticated()
    {
        $this
            ->get(route('inertia.home'))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function it_should_redirect_to_home_after_successful_login()
    {
        $this
            ->post(route('login'), [
                'email' => 'testing.admin@nodifi.com.au',
                'password' => 'secret',
            ])
            ->assertSessionMissing('errors')
            ->assertRedirect(route('inertia.index'));
    }

    /** @test */
    public function it_should_fail_on_unsuccessful_login()
    {
        $this
            ->post(route('login'), [
                'email' => 'testing.admin@nodifi.com.au',
                'password' => 'you-didnt-say-the-magic-word',
            ])
            ->assertSessionHas('errors')
            ->assertRedirect(route('inertia.index'));
    }

    /** @test */
    public function it_should_redirect_with_passport_token_if_requested()
    {
        $this
            ->post(route('login'), [
                'email' => 'testing.admin@nodifi.com.au',
                'password' => 'secret',
                'type' => 'token',
                'redirect' => 'https://another-service.com',
            ])
            ->assertSessionMissing('errors')
            ->assertRedirectContains('https://another-service.com')
            ->assertRedirectContains('access_token')
            ->assertRedirectContains('expires_at');
    }

    /** @test */
    public function it_should_redirect_with_passport_token_if_already_logged_in()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('login', [
                'type' => 'token',
                'redirect' => 'https://another-service.com',
            ]))
            ->assertSessionMissing('errors')
            ->assertRedirectContains('https://another-service.com')
            ->assertRedirectContains('access_token')
            ->assertRedirectContains('expires_at');
    }

    /** @test */
    public function it_should_fail_on_unsuccessful_passport_token_login()
    {
        $this
            ->post(route('login'), [
                'email' => 'testing.admin@nodifi.com.au',
                'password' => 'you-didnt-say-the-magic-word',
                'type' => 'token',
                'redirect' => 'https://another-service.com',
            ])
            ->assertSessionHas('errors')
            ->assertRedirect(route('inertia.index'));
    }
}
