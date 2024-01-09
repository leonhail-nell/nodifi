<?php

declare(strict_types=1);

use App\Enums\NotificationType;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    // We're testing an error handler that is only present in
    // production environments, so...
    config()->set('app.env', 'production');
});

it('displays error page on error', function () {
    Route::get('/whoopsie-doopsie', fn () => throw new Exception('Bang!'));

    $this
        ->get('/whoopsie-doopsie')
        ->assertServerError()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('ErrorPage')
        );
});

it('displays error notification on partial reload', function () {
    Route::get('/whoopsie-doopsie', fn () => Inertia::render('HomePage', [
        'data' => Inertia::lazy(fn () => throw new Exception('Bang!')),
    ]));

    $this
        ->actingAs($this->resolveActor('admin'))
        ->followingRedirects()
        ->get('/whoopsie-doopsie', [
            'X-Inertia' => true,
            'X-Inertia-Partial-Component' => 'HomePage',
            'X-Inertia-Partial-Data' => 'data',
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('HomePage')
            ->has('notification', fn (AssertableInertia $notification) => $notification
                ->where('type', NotificationType::Error->value)
                ->etc()
            )
        );
});

it('redirects on partial reload error', function () {
    Route::get('/whoopsie-doopsie', fn () => Inertia::render('HomePage', [
        'data' => Inertia::lazy(fn () => throw new Exception('Bang!')),
    ]));

    $this
        ->actingAs($this->resolveActor('admin'))
        ->from('/whoopsie-doopsie')
        ->get('/whoopsie-doopsie', [
            'X-Inertia' => true,
            'X-Inertia-Partial-Component' => 'HomePage',
            'X-Inertia-Partial-Data' => 'data',
        ])
        ->assertRedirect('/whoopsie-doopsie')
        ->assertSessionHas('notification');
});
