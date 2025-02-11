<?php

declare(strict_types=1);

namespace Tests\Unit\Data;

use App\Data\Applications\AddressData;
use App\Data\LenderData;
use App\Models\Application\Address;
use App\Models\Application\Lender;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('Data')]
class LenderDataTest extends TenantedTestCase
{
    #[Test]
    public function it_creates_the_data_object(): void
    {
        $this->assertInstanceOf(
            LenderData::class,
            LenderData::from(
                Lender::first()
            )
        );
    }

    #[Test]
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

    #[Test]
    public function it_creates_lender_without_address(): void
    {
        $this->assertNull(LenderData::from(Lender::first())->address);
    }
}
