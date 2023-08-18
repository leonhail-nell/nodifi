<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\AddressData;
use App\Models\Application\Address;
use Tests\TenantedTestCase;

/**
 * @group Data
 */
class AddressDataTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_creates_the_data_object(): void
    {
        $this->assertInstanceOf(
            AddressData::class,
            AddressData::from(
                Address::factory()->create()
            )
        );
    }

    /**
     * @test
     */
    public function it_creates_from_empty_model(): void
    {
        $this->assertInstanceOf(
            AddressData::class,
            AddressData::from(
                Address::make()
            )
        );
    }
}
