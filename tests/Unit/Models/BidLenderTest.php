<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies the application for a bid lender', function (): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    /** @var \App\Models\Application\Bid $bid */
    $bid = Bid::factory()->create();

    /** @var \App\Models\Application\BidLender $bidLender */
    $bidLender = BidLender::factory()->create();

    $bid->application()->associate($application)->save();
    $bidLender->bid()->associate($bid)->save();

    $this->assertTrue($bid->fresh()->application->is($application));
});
