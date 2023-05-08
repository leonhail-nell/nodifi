<?php

namespace Tests\Unit\Lixi\Resource;

use Tests\Concerns\HasPayloads;
use Tests\TestCase;

abstract class Mapping extends TestCase
{
    use HasPayloads {
        fixture as baseFixture;
    }

    public function fixture(string $fixture, bool $asArray = true)
    {
        return $this->baseFixture("lixi/{$fixture}", $asArray);
    }
}
