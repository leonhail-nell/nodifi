<?php

namespace Tests\Unit;

use App\Models\Application\Business;
use Tests\TenantedTestCase;

class BusinessTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_primary_business()
    {
        /** @var \App\Models\Application\Business */
        $business = factory(Business::class)->state('primary-company-business')->create();

        $this->assertTrue($business->isPrimaryBusiness());

        $this->assertTrue(
            Business::primaryBusiness()->firstWhere('id', $business->id)->is($business)
        );
    }

    /** @test */
    public function it_identifies_non_primary_business()
    {
        /** @var \App\Models\Application\Business */
        $business = factory(Business::class)->state('company-trustee')->create();

        $this->assertFalse($business->isPrimaryBusiness());

        $this->assertNull(
            Business::primaryBusiness()->firstWhere('id', $business->id)
        );
    }
}
