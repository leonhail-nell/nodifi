<?php

declare(strict_types=1);

namespace Tests\Unit\Data;

use App\Data\Data;
use Tests\TenantedTestCase;

class DataTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_an_instance_of_data()
    {
        $this->assertInstanceOf(TestData::class, TestData::tryFrom(['id' => 'foo', 'name' => 'bar']));
    }

    /** @test */
    public function it_handles_null_argument()
    {
        $this->assertNull(TestData::tryFrom(null));
    }
}

class TestData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
    ) {
    }
}
