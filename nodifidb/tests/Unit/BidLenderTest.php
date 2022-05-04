<?php

namespace Tests\Unit;

use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class BidLenderTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_the_application_for_a_bid_lender()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Bid $bid */
        $bid = FactoryHelpers::factory('bids')->create();

        /** @var \App\Models\Application\BidLender $bidLender */
        $bidLender = FactoryHelpers::factory('bid-lenders')->create();

        $bid->application()->associate($application)->save();
        $bidLender->bid()->associate($bid)->save();

        $this->assertTrue($bid->fresh()->application->is($application));
    }
}
