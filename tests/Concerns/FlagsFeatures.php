<?php

namespace Tests\Concerns;

use Illuminate\Http\Response;

trait FlagsFeatures
{
    public static function featureFlagProvider(): iterable
    {
        yield 'Enabled' => [true, Response::HTTP_OK];

        yield 'Disabled' => [false, Response::HTTP_NOT_FOUND];
    }
}
