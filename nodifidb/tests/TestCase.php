<?php

namespace Tests;

use App\Nodifi\Facades\NodifiData;
use App\User;
use Exception;
use Illuminate\Foundation\Testing\Assert;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\TestResponse;
use Illuminate\Support\Str;
use Tests\Concerns\CreatesApplication;
use Tests\Concerns\FactoryHelpers;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        if (file_exists(__DIR__.'/../bootstrap/cache/config.php')) {
            throw new Exception('FATAL ERROR: Do not run tests while config is cached. Cached configs can potentially override testing configurations resulting in unexpected results and/or data corruption/deletion. Run command php artisan config:clear and then try testing again.');
        }

        parent::setUp();

        if (
            ! app()->environment('testing')
            || config('database.connections.central.database') === 'dat_central' // local env (not testing env)
            || config('database.connections.central.database') === 'nodifidata_central' // prod env
        ) {
            throw new Exception("FATAL ERROR: Testing can only be run on 'testing' environment. This must be configured correctly through .env.testing or phpunit.xml. DO NOT change your .env APP_ENV to 'testing'. THIS MAY RESULT IN YOUR DATABASES BEING WIPED. DO NOT ever put a phpunit.xml file on production. Tests must never be run on production.");
        }

        // This was added in Laravel 8.65.0, so can be removed later.
        TestResponse::macro('assertRedirectContains', function ($uri) {
            Assert::assertTrue($this->isRedirect());

            Assert::assertTrue(
                Str::contains($this->headers->get('Location'), $uri),
                "Redirect location [{$this->headers->get('Location')}] does not contain [{$uri}]."
            );
        });
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        gc_collect_cycles();
    }

    public function centralUser(): User
    {
        return tap(FactoryHelpers::factory('users')->make(), function (User $user): void {
            $user->setConnection('central');
            $user->makeVisible('password');

            // Central user does not use updated_at; disable timestamps and set created_at manually
            $user->timestamps = false;
            $user->created_at = now();

            // Central user does not have email_verified_at
            unset($user->email_verified_at);

            $user->save();
        });
    }

    public function simulateProduction(): void
    {
        NodifiData::shouldReceive('isInProduction')->andReturn(true);
    }
}
