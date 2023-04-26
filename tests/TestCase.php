<?php

namespace Tests;

use App\Nodifi\Facades\NodifiData;
use App\User;
use Exception;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Testing\Assert;
use Illuminate\Testing\TestResponse;
use PHPUnit\Util\Annotation\Registry;
use Tests\Concerns\CreatesApplication;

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
            /** @var \Illuminate\Testing\TestResponse $this */
            Assert::assertTrue($this->isRedirect());

            Assert::assertTrue(
                Str::contains($this->headers->get('Location'), $uri),
                "Redirect location [{$this->headers->get('Location')}] does not contain [{$uri}]."
            );
        });

        config(['tenancy.filesystem.disks' => ['local']]);
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        gc_collect_cycles();

        /**
         * Backport memory leak fix from Laravel 9.x
         *
         * @link https://github.com/laravel/framework/pull/44307
         *
         * @todo Remove this when we get to Laravel 9.x
         */
        $this->originalExceptionHandler = null;
    }

    public static function tearDownAfterClass(): void
    {
        parent::tearDownAfterClass();

        /**
         * Backport memory leak fix from Laravel 9.x
         *
         * @link https://github.com/laravel/framework/pull/44324
         *
         * @todo Remove this when we get to Laravel 9.33
         */
        (fn () => true)->call(Registry::getInstance());
    }

    public function centralUser(): User
    {
        return tap(User::factory()->make(), function (User $user): void {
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

    public function assertSignedRoute(string $actual, string $name = null, array $parameters = []): self
    {
        $request = Request::create($actual);

        $this->assertTrue($request->hasValidSignature(), 'The URL is not a valid signed route.');

        $this->assertSame(
            app('url')->to(route($name, $parameters)),
            $request->fullUrlWithoutQuery([
                'signature',
                'expires',
            ])
        );

        return $this;
    }

    public function simulateProduction(): void
    {
        NodifiData::shouldReceive('isInProduction')->andReturn(true);
    }
}
