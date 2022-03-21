<?php

namespace Tests\Concerns;

use RuntimeException;

trait HasPayloads
{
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

        if (! file_exists($path)) {
            throw new RuntimeException("Could not locate payload fixture `{$path}`");
        }

        $payload = file_get_contents($path);

        foreach ($replacements as $key => $value) {
            $payload = str_replace(sprintf('{%s}', $key), $value, $payload);
        }

        $payload = json_decode($payload);

        return $payload;
    }
}
