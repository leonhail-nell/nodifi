<?php

declare(strict_types=1);

namespace Tests\Unit\Data;

use App\Data\Applications\AddressData;
use App\Data\LenderData;
use App\Models\Application\Address;
use App\Models\Application\Lender;
use Tests\TenantedTestCase;

/**
 * @group Data
 */
class LenderDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_the_data_object(): void
    {
        $this->assertInstanceOf(
            LenderData::class,
            LenderData::from(
                Lender::first()
            )
        );
    }

    /** @test */
    public function it_creates_lender_with_address(): void
    {
        $lender = Lender::factory()->create();
        $lender->address()->associate(Address::factory()->create());

        $this->assertInstanceOf(
            AddressData::class,
            LenderData::from(
                $lender
            )->address
        );
    }

    /** @test */
    public function it_creates_lender_without_address(): void
    {
        $this->assertNull(LenderData::from(Lender::first())->address);
    }
}
