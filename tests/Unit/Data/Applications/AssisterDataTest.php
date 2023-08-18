<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\AssisterData;
use App\Models\Application\Assister;
use Tests\TenantedTestCase;

/**
 * @group Data
 */
class AssisterDataTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_creates_the_data_object(): void
    {
        $this->assertInstanceOf(
            AssisterData::class,
            AssisterData::from(
                Assister::first()
            )
        );
    }
}
