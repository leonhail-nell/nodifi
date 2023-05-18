<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\NotificationType;
use Exception;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

class InertiaExceptionHandlerTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // We're testing an error handler that is only present in
        // production environments, so...
        config()->set('app.env', 'production');
    }

    /** @test */
    public function it_displays_error_page_on_error()
    {
        Route::get('/whoopsie-doopsie', fn () => throw new Exception('Bang!'));

        $this
            ->get('/whoopsie-doopsie')
            ->assertServerError()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('ErrorPage')
            );
    }

    /** @test */
    public function it_displays_error_notification_on_partial_reload()
    {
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
    }

    /** @test */
    public function it_redirects_on_partial_reload_error()
    {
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
    }
}
