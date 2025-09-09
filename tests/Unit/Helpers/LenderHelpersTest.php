<?php

namespace Tests\Unit\Helpers;

use App\Http\Helpers\LenderHelpers;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LenderHelpersTest extends TestCase
{
    public static function flowSlugProvider(): iterable
    {
        return [
            'Now Finance - Flow 4' => ['lender-submission-now-finance-4', 'lender-submission-now-finance'],
            'Plenti - Flow 3' => ['lender-submission-plenti-3', 'lender-submission-plenti'],
            'Society One - Flow 3' => ['lender-submission-society-one-3', 'lender-submission-society-one'],
            'Non-existent flow' => ['this-is-not-exisiting-flow', null],
            'Non-existent versioned flow' => ['lender-submission-flow-version-2', null],
        ];
    }

    #[DataProvider('flowSlugProvider')]
    #[Test]
    public function it_can_get_base_flow_slug_correctly($flowSlug, $expected): void
    {
        $this->assertSame($expected, LenderHelpers::getBaseFlowSlug($flowSlug));
    }
}
