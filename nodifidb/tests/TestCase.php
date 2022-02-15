<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    public function fixture(string $fixture): array
    {
        $path = base_path("tests/fixtures/{$fixture}.json");

        return file_exists($path)
            ? json_decode(file_get_contents($path), true)
            : [];
    }

    public function centralUser(): User
    {
        // Create a user without attaching any tenanted resources
        return tap(factory(User::class)->make(), function (User $user): void {
            // Central user does not use updated_at; disable timestamps and set created_at manually
            $user->timestamps = false;
            $user->created_at = now();

            // Central user does not have email_verified_at
            unset($user->email_verified_at);

            $user->save();
        });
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
