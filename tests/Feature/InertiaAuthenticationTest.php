<?php

declare(strict_types=1);

use App\Enums\Crm;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Inertia');

beforeEach(function () {
    $this->resolveActor('admin')->defaultGroup->forceFill([
        'crm' => Crm::NodifiCRM,
    ])->save();
});

it('should redirect to login if unauthenticated', function () {
    $this
        ->get(route('inertia.home'))
        ->assertRedirect(route('login'));
});

it('should show an error if the Nodifi user default group is set to null', function () {
    $this->resolveActor('admin')->defaultGroup()->update(['crm' => null]);

    $this
        ->post(route('login'), [
            'email' => 'testing.admin@nodifi.com.au',
            'password' => 'secret',
        ])
        ->assertSessionHas('errors')
        ->assertRedirect(route('inertia.index'));
});

it('should redirect to home after successful login', function () {
    $this
        ->post(route('login'), [
            'email' => 'testing.admin@nodifi.com.au',
            'password' => 'secret',
        ])
        ->assertSessionMissing('errors')
        ->assertRedirect(route('inertia.index'));
});

it('should fail on unsuccessful login', function () {
    $this
        ->post(route('login'), [
            'email' => 'testing.admin@nodifi.com.au',
            'password' => 'you-didnt-say-the-magic-word',
        ])
        ->assertSessionHas('errors')
        ->assertRedirect(route('inertia.index'));
});

it('should redirect with passport token if requested', function () {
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
});

it('should redirect with passport token if already logged in', function () {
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
});

it('should fail on unsuccessful passport token login', function () {
    $this
        ->post(route('login'), [
            'email' => 'testing.admin@nodifi.com.au',
            'password' => 'you-didnt-say-the-magic-word',
            'type' => 'token',
            'redirect' => 'https://another-service.com',
        ])
        ->assertSessionHas('errors')
        ->assertRedirect(route('inertia.index'));
});

describe(('Asset Finance Exchange Authentication'), function () {
    beforeEach(function () {
        config(['app.afx_domains' => ['nodifi.testing.localhost']]);
    });

    it('should show an error if the users default group crm is set', function () {
        $this
            ->post(route('login'), [
                'email' => 'testing.admin@nodifi.com.au',
                'password' => 'secret',
            ])
            ->assertSessionHas('errors')
            ->assertRedirect(route('inertia.index'));
    });

    it('should redirect to dashboard after successful login', function () {
        $this->resolveActor('admin')->defaultGroup()->update(['crm' => null]);

        $this
            ->post(route('login'), [
                'email' => 'testing.admin@nodifi.com.au',
                'password' => 'secret',
            ])
            ->assertSessionMissing('errors')
            ->assertRedirect(route('inertia.index'));
    });
});
