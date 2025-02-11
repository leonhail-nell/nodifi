<?php

namespace Tests\Unit\Enum\Kyc;

use App\Nodifi\Enum\Kyc\LookupStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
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

    #[DataProvider('lookupStatusProvider')]
    #[Test]
    public function it_identifies_final_lookup_status(
        LookupStatus $status,
        bool $isFinal,
    ): void {
        $this->assertSame($isFinal, $status->isFinal());
    }
}
