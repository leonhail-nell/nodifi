<?php

namespace Tests\Concerns;

use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Assert;

trait HasPayloads
{
    public function fixture(string $fixture, bool $asArray = true)
    {
        $path = base_path("tests/Fixtures/{$fixture}.json");

        if (! file_exists($path)) {
            Assert::markTestIncomplete("Please check that the `{$fixture}` fixture exists at `{$path}`.");
        }

        $fixture = file_get_contents($path);

        return $asArray ? json_decode($fixture, $asArray) : $fixture;
    }

    public function payload(string $fixture, array $replacements = [])
    {
        $path = base_path("tests/Fixtures/payloads/{$fixture}.json");

        if (! file_exists($path)) {
            Assert::markTestIncomplete("Please check that the `{$fixture}` payload exists at `{$path}`.");
        }

        return json_decode((string) Blade::render(file_get_contents($path), $replacements));
    }

    public function xmlFixture(string $fixture)
    {
        $path = base_path("tests/Fixtures/xml/{$fixture}.xml");

        if (! file_exists($path)) {
            Assert::markTestIncomplete("Please check that the `{$fixture}` payload exists at `{$path}`.");
        }

        // Remove formatting when loading fixtures
        return preg_replace("/>[\\s\r\n]*</", '><', file_get_contents($path));
    }
}
