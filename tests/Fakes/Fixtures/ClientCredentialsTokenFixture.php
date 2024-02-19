<?php

declare(strict_types=1);

namespace Tests\Fakes\Fixtures;

use Saloon\Http\Faking\Fixture;

class ClientCredentialsTokenFixture extends Fixture
{
    protected function defineSensitiveJsonParameters(): array
    {
        return [
            'access_token' => 'REDACTED',
        ];
    }
}
