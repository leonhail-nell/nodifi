<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    public function setUp(): void
    {
        parent::setUp();

        \Artisan::call('config:clear'); // ensures values from phpunit.xml are used
    }

    public function fixture(string $fixture): array
    {
        $path = base_path("tests/fixtures/{$fixture}.json");

        if (file_exists($path)) {
            return json_decode(file_get_contents($path), true);
        }
    }
}
