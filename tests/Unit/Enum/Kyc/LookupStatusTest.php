<?php

namespace Tests\Unit\Enum\Kyc;

use App\Nodifi\Enum\Kyc\LookupStatus;
use Tests\TestCase;

class LookupStatusTest extends TestCase
{
    public static function lookupStatusProvider(): array
    {
        return [
            'Pending' => [LookupStatus::Pending, false],
            'In Progress' => [LookupStatus::InProgress, false],
            'Complete' => [LookupStatus::Complete, true],
            'Failed' => [LookupStatus::Failed, true],
            'Expired' => [LookupStatus::Expired, true],
        ];
    }

    /**
     * @test
     *
     * @dataProvider lookupStatusProvider
     */
    public function it_identifies_final_lookup_status(
        LookupStatus $status,
        bool $isFinal,
    ) {
        $this->assertSame($isFinal, $status->isFinal());
    }
}
