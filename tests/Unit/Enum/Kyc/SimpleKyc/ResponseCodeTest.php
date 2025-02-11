<?php

namespace Tests\Unit\Enum\Kyc\SimpleKyc;

use App\Nodifi\Enum\Kyc\SimpleKyc\ResponseCode;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[Group('SimpleKyc')]
class ResponseCodeTest extends TestCase
{
    public static function responseCodeProvider(): array
    {
        return [
            'SKYC-200' => ['SKYC-200', ResponseCode::SKYC_200],
            'SK-400-2' => ['SK-400-2', ResponseCode::SK_400_2],
            'SK-400-3' => ['SK-400-3', ResponseCode::SK_400_3],
            'SK-400-4' => ['SK-400-4', ResponseCode::SK_400_4],
            'SK-400-13' => ['SK-400-13', ResponseCode::SK_400_13],
            'SK-400-24' => ['SK-400-24', ResponseCode::SK_400_24],
            'SK-400-26' => ['SK-400-26', ResponseCode::SK_400_26],
            'Unmatched' => ['SK-400-99', null],
        ];
    }

    #[DataProvider('responseCodeProvider')]
    #[Test]
    public function it_resolves_enum_from_response_code_string(
        string $responseCode,
        ?ResponseCode $enum,
    ): void {
        $this->assertSame($enum, ResponseCode::fromResponseCode($responseCode));
    }
}
