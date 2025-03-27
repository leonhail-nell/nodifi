<?php

declare(strict_types=1);

namespace Tests;

use Saloon\Http\Faking\Fixture;

class SalesforceFixture extends Fixture
{
    protected function defineSensitiveJsonParameters(): array
    {
        return [
            'instance_url' => 'https://nodifi.test',
            'access_token' => 'REDACTED',
        ];
    }
}
