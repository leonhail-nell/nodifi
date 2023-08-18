<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\LenderData;
use App\Models\Application\Lender;
use Tests\TenantedTestCase;

/**
 * @group Data
 */
class LenderDataTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_creates_the_data_object(): void
    {
        $this->assertInstanceOf(
            LenderData::class,
            LenderData::from(
                Lender::first()
            )
        );
    }
}
