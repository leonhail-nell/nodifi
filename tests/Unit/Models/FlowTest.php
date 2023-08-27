<?php

namespace Tests\Unit\Models;

use App\Models\Flex\Flow;
use Tests\TenantedTestCase;

/**
 * @group Models
 */
class FlowTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider flowsProvider
     */
    public function it_identifies_b2c_flows(string $flow, bool $expected): void
    {
        $flow = Flow::factory()->make([
            'slug' => $flow,
        ]);

        $this->assertSame($expected, $flow->isB2CFlow());
    }

    public function flowsProvider(): iterable
    {
        yield 'B2C correct flow' => ['b2c-test-flow', true];
        yield 'B2C incorrect flow' => ['test-b2c-flow', false];
        yield 'B2B Flow' => ['b2b-test-flow', false];
        yield 'Lender Submission Flow' => ['lender-submission-test-flow', false];
    }
}
