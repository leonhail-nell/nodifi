<?php

namespace Tests\Unit\Models;

use App\Models\Application\Business;
use Tests\TenantedTestCase;

class BusinessTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_primary_business(): void
    {
        /** @var \App\Models\Application\Business */
        $business = Business::factory()->primaryCompanyBusiness()->create();

        $this->assertTrue($business->isPrimaryBusiness());

        $this->assertTrue(
            Business::primaryBusiness()->firstWhere('id', $business->id)->is($business)
        );
    }

    /** @test */
    public function it_identifies_non_primary_business(): void
    {
        /** @var \App\Models\Application\Business */
        $business = Business::factory()->companyTrustee()->create();

        $this->assertFalse($business->isPrimaryBusiness());

        $this->assertNull(
            Business::primaryBusiness()->firstWhere('id', $business->id)
        );
    }
}
