<?php

namespace Tests\Concerns;

use PHPUnit\Framework\Assert;

trait HasPayloads
{
    public function fixture(string $fixture): array
    {
        $path = base_path("tests/fixtures/{$fixture}.json");

        if (! file_exists($path)) {
            Assert::markTestIncomplete("Please check that the `{$fixture}` fixture exists at `{$path}`.");
        }

        $fixture = cache()->rememberForever(sha1($path), fn () => file_get_contents($path));

        return json_decode($fixture, true);
    }

    public function payload(string $fixture, array $replacements = [])
    {
        $payload = [];

        $path = base_path("tests/fixtures/payloads/{$fixture}.json");

        if (! file_exists($path)) {
            Assert::markTestIncomplete("Please check that the `{$fixture}` payload exists at `{$path}`.");
        }

        $payload = cache()->rememberForever(sha1($path), fn () => file_get_contents($path));

        foreach ($replacements as $key => $value) {
            $payload = str_replace(sprintf('{%s}', $key), $value, $payload);
        }

        $payload = json_decode($payload);

        return $payload;
    }
}
