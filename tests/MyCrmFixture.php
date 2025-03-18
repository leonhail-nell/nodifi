<?php

declare(strict_types=1);

namespace Tests;

use Saloon\Http\Faking\Fixture;

class MyCrmFixture extends Fixture
{
    protected function defineSensitiveJsonParameters(): array
    {
        return [
            'access_token' => 'REDACTED',
        ];
    }
}
