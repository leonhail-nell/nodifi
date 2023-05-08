<?php

namespace Tests\Unit\Models;

use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use Tests\TenantedTestCase;

class BidLenderTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_the_application_for_a_bid_lender(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        /** @var \App\Models\Application\Bid $bid */
        $bid = Bid::factory()->create();

        /** @var \App\Models\Application\BidLender $bidLender */
        $bidLender = BidLender::factory()->create();

        $bid->application()->associate($application)->save();
        $bidLender->bid()->associate($bid)->save();

        $this->assertTrue($bid->fresh()->application->is($application));
    }
}
