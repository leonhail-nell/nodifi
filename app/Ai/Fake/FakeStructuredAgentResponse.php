<?php

declare(strict_types=1);

namespace App\Ai\Fake;

use Illuminate\Support\Str;
use Laravel\Ai\Responses\Data\Meta;
use Laravel\Ai\Responses\Data\Usage;
use Laravel\Ai\Responses\StructuredAgentResponse;

class FakeStructuredAgentResponse extends StructuredAgentResponse
{
    public static function fromFixture(string $path): self
    {
        $fixture = file_get_contents(base_path($path));

        throw_if(
            $fixture === false,
            "No fixture found for path `{$path}`.",
        );

        return new self(
            'mocked-'.Str::uuid(),
            json_decode($fixture, true),
            $fixture,
            new Usage(),
            new Meta()
        );
    }
}
