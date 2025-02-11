<?php

namespace Tests\Unit\Models;

use App\Models\Application\Application;
use App\Models\Flex\FlowStatus;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('Models')]
class FlowStatusTest extends TenantedTestCase
{
    #[Test]
    public function it_identifies_completed_scope(): void
    {
        FlowStatus::factory()->create([
            'completed' => 1,
        ]);

        $this->assertCount(1, FlowStatus::completed()->get());
    }

    #[Test]
    public function it_identifies_not_b2c_scope(): void
    {
        $application = Application::factory()
            ->withFlowStatusesMarketingFlow()
            ->create();

        $this->assertSame('flow-marketing', $application->flowStatuses->first()->flow->slug);
        $this->assertCount(1, FlowStatus::notb2c()->get());
    }

    #[Test]
    public function it_identifies_not_b2c_scope_with_b2c_flow(): void
    {
        $this->withoutEvents();

        $application = Application::factory()
            ->withFlowStatusesInviteFlowTag()
            ->create();

        $this->assertSame('b2c-consumer-asset-4', $application->flowStatuses->first()->flow->slug);
        $this->assertCount(0, FlowStatus::notb2c()->get());
    }
}
