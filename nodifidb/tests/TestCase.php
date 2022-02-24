<?php

namespace Tests;

use App\Nodifi\Facades\Flex;
use App\User;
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
        parent::setUp();

        // This was added in Laravel 8.65.0, so can be removed later.
        TestResponse::macro('assertRedirectContains', function ($uri) {
            Assert::assertTrue($this->isRedirect());

            Assert::assertTrue(
                Str::contains($this->headers->get('Location'), $uri),
                "Redirect location [{$this->headers->get('Location')}] does not contain [{$uri}]."
            );
        });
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

    public function fixture(string $fixture): array
    {
        $path = base_path("tests/fixtures/{$fixture}.json");

        return file_exists($path)
            ? json_decode(file_get_contents($path), true)
            : [];
    }

    public function payload(string $fixture, array $replacements = [])
    {
        $payload = [];

        $path = base_path("tests/fixtures/payloads/{$fixture}.json");

        if (file_exists($path)) {
            $payload = file_get_contents($path);

            foreach ($replacements as $key => $value) {
                $payload = str_replace(sprintf('{%s}', $key), $value, $payload);
            }

            $payload = json_decode($payload);
        }

        return $payload;
    }

    public function simulateProduction(): void
    {
        Flex::shouldReceive('isInProduction')->andReturn(true);
    }
}
