<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\BusinessData;
use App\Models\Application\Business;
use Tests\TenantedTestCase;

class BusinessDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_business_data()
    {
        $business = Business::factory()->primaryCompanyBusiness()->withApplication()->create([
            'abn_number' => null,
            'date_registered_abn' => null,
            'date_registered_gst' => null,
        ]);

        $businessTest = BusinessData::from($business);

        $this->assertInstanceOf(BusinessData::class, $businessTest);
    }
}
