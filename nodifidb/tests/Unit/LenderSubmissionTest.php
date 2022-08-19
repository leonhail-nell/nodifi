<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LenderSubmissionTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_active_lender_submissions()
    {
        $active = FactoryHelpers::factory('lender-submissions')->state('active')->create();
        $inactive = FactoryHelpers::factory('lender-submissions')->state('inactive')->create();
        
        $this->assertSame(1, Resources::getModel('lender-submissions')->active()->count());
        $this->assertSame($active->id, Resources::getModel('lender-submissions')->active()->first()->id);
    }
}
