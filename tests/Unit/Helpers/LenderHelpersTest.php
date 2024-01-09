<?php

namespace Tests\Unit\Helpers;

use App\Http\Helpers\LenderHelpers;
use Tests\TestCase;

class LenderHelpersTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider flowSlugProvider
     */
    public function it_can_get_base_flow_slug_correctly($flowSlug, $expected): void
    {
        $this->assertSame($expected, LenderHelpers::getBaseFlowSlug($flowSlug));
    }

    public static function flowSlugProvider(): iterable
    {
        yield 'Now Finance' => [
            'lender-submission-now-finance-4', 'lender-submission-now-finance',
            'lender-submission-now-finance-2', 'lender-submission-now-finance',
        ];

        yield 'Plenti' => [
            'lender-submission-plenti-3', 'lender-submission-plenti',
            'lender-submission-plenti-2', 'lender-submission-plenti',
        ];

        yield 'Society One' => [
            'lender-submission-society-one-3', 'lender-submission-society-one',
            'lender-submission-society-one-2', 'lender-submission-society-one',
        ];

        yield 'Not existing flow' => [
            'this-is-not-exisiting-flow', null,
            'lender-submission-flow-version-2', null,
        ];
    }
}
