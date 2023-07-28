<?php

declare(strict_types=1);

use App\Http\Middleware\InitializeTenancyByWidgetSecret;
use Illuminate\Support\Facades\Route;
use Tests\TenantedTestCase;

class InitializeTenantsByWidgetSecretTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_runs_in_central_context(): void
    {
        $secret = Crypt::encryptString(implode('.', [
            tenant()->id,
            $this->resolveActor('admin')->groups->first()->id,
            $this->resolveActor('admin')->id,
        ]));

        Tenancy::central(function () use ($secret) {
            Route::post('initialize-tenancy-by-widget-secret-test', function () {
                return response('ok', 200);
            })
                ->middleware(InitializeTenancyByWidgetSecret::class)
                ->name('test-route');

            $this->postJson('initialize-tenancy-by-widget-secret-test', [], [
                'Authorization' => 'Bearer '.$secret,
            ])->assertOk();
        });
    }
}
