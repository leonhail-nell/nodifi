<?php

declare(strict_types=1);

namespace Tests\Feature\Middleware;

use App\Http\Controllers\Auth\ProviderLoginController;
use App\Http\Middleware\HandleEmbedding;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Tests\TenantedTestCase;

/**
 * @group Middleware
 */
class HandleEmbeddingTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_redirects_to_sso_when_conditions_are_met(): void
    {
        Route::get('/test-route', fn () => 'All good!')
            ->middleware(HandleEmbedding::class);

        config(['features.login_with_mycrm.enabled' => true]);

        $this
            ->get('/test-route?embed=mycrm')
            ->assertRedirectToRoute('sso-login', [
                'okta',
            ]);
    }

    /**
     * @test
     */
    public function it_redirects_to_sso_when_autheticated_flag_is_not_set(): void
    {
        Route::get('/test-route', fn () => 'All good!')
            ->middleware(HandleEmbedding::class);

        config(['features.login_with_mycrm.enabled' => true]);
        config(['features.login_with_mycrm_session_flag.enabled' => true]);

        $this
            ->get('/test-route?embed=mycrm')
            ->assertRedirectToRoute('sso-login', [
                'okta',
            ]);
    }

    /**
     * @test
     */
    public function it_redirects_to_sso_using_full_middleware_stack(): void
    {
        config(['features.login_with_mycrm.enabled' => true]);

        $this
            ->get(route('inertia.home').'?embed=mycrm')
            ->assertRedirectToRoute('sso-login', [
                'okta',
            ]);
    }

    /**
     * @test
     */
    public function it_stores_redirect_url_in_session(): void
    {
        Route::get('/test-route', fn () => 'All good!')
            ->middleware(HandleEmbedding::class);

        config(['features.login_with_mycrm.enabled' => true]);

        $this
            ->get('/test-route?embed=mycrm')
            ->assertRedirectToRoute('sso-login', [
                'okta',
            ]);

        $this->assertEquals('http://nodifi.testing.localhost/test-route?embed=mycrm', Session::get('url.intended'));
    }

    /**
     * @test
     */
    public function it_doesnt_redirect_when_feature_is_disabled(): void
    {
        Route::get('/test-route', fn () => 'All good!')
            ->middleware(HandleEmbedding::class);

        config(['features.login_with_mycrm.enabled' => false]);

        $this
            ->get('/test-route?embed=mycrm')
            ->assertOk()
            ->assertContent('All good!');
    }

    /**
     * @test
     */
    public function it_doesnt_redirect_when_query_parameter_isnt_present(): void
    {
        Route::get('/test-route', fn () => 'All good!')
            ->middleware(HandleEmbedding::class);

        config(['features.login_with_mycrm.enabled' => true]);

        $this
            ->get('/test-route')
            ->assertOk()
            ->assertContent('All good!');
    }

    /**
     * @test
     */
    public function it_doesnt_redirect_when_already_authenticated(): void
    {
        Route::get('/test-route', fn () => 'All good!')
            ->middleware(HandleEmbedding::class);

        config(['features.login_with_mycrm.enabled' => true]);

        $this
            ->actingAs($this->resolveActor('user'))
            ->get('/test-route?embed=mycrm')
            ->assertOk()
            ->assertContent('All good!');
    }

    /**
     * @test
     */
    public function it_doesnt_redirect_when_authenticated_flag_is_set(): void
    {
        Route::get('/test-route', fn () => 'All good!')
            ->middleware(HandleEmbedding::class);

        config(['features.login_with_mycrm.enabled' => true]);
        config(['features.login_with_mycrm_session_flag.enabled' => true]);

        $this
            ->actingAs($this->resolveActor('user'))
            ->withSession([ProviderLoginController::HAS_COMPLETED_OAUTH_FLAG => true])
            ->get('/test-route?embed=mycrm')
            ->assertOk()
            ->assertContent('All good!');
    }

    /**
     * @test
     */
    public function it_redirects_when_a_user_has_not_recently_authenticated()
    {
        Route::get('/test-route', fn () => 'All good!')
            ->middleware(HandleEmbedding::class);

        config(['features.login_with_mycrm.enabled' => true]);
        config(['features.login_with_mycrm_session_flag.enabled' => true]);

        $this
            ->actingAs($this->resolveActor('user'))
            ->get('/test-route?embed=mycrm')
            ->assertRedirectToRoute('sso-login', [
                'okta',
            ]);
    }
}
