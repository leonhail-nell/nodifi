<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Document;

use App\Data\Document\CustomerData;
use App\Models\Application\Business;
use App\Models\Application\Person;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('Data')]
class CustomerDataTest extends TenantedTestCase
{
    #[Test]
    public function it_creates_customer_data_from_person(): void
    {
        $this->assertInstanceOf(
            CustomerData::class,
            CustomerData::from(
                Person::factory()->withCurrentOccupancy()->create()
            )
        );
    }

    #[Test]
    public function it_creates_customer_data_from_business(): void
    {
        $this->assertInstanceOf(
            CustomerData::class,
            CustomerData::from(
                Business::factory()->withAddress()->create()
            )
        );
    }

    #[Test]
    public function it_creates_customer_data_from_person_without_address(): void
    {
        $this->assertInstanceOf(
            CustomerData::class,
            CustomerData::from(
                Person::factory()->create()
            )
        );
    }

    #[Test]
    public function it_creates_customer_data_from_business_without_address(): void
    {
        $this->assertInstanceOf(
            CustomerData::class,
            CustomerData::from(
                Business::factory()->create()
            )
        );
    }
}
