<?php

declare(strict_types=1);

namespace Tests\Unit\Data;

use App\Data\Data;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

class DataTest extends TenantedTestCase
{
    #[Test]
    public function it_returns_an_instance_of_data(): void
    {
        $this->assertInstanceOf(TestData::class, TestData::tryFrom(['id' => 'foo', 'name' => 'bar']));
    }

    #[Test]
    public function it_handles_null_argument(): void
    {
        $this->assertNull(TestData::tryFrom(null));
    }
}

class TestData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
    ) {}
}
