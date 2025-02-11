<?php

namespace Tests\Unit\Rules;

use App\Rules\AustralianPhone;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase as TestsTestCase;

class AustralianPhoneTest extends TestsTestCase
{
    public static function australianPhoneProvider(): array
    {
        return [
            'Too short' => [
                '123',
                false,
                fn () => __(AustralianPhone::TOO_SHORT, ['attribute' => 'phone']),
            ],
            'Too Long' => [
                '0484371495353',
                false,
                fn () => __(AustralianPhone::TOO_LONG, ['attribute' => 'phone']),
            ],
            'NSW' => [
                '0266123456',
                true,
                null,
            ],
            'QLD' => [
                '0730101111',
                true,
                null,
            ],
            'VIC/TAS' => [
                '0345678901',
                true,
                null,
            ],
            'SA/NT/WA' => [
                '0881234567',
                true,
                null,
            ],
            'Has space' => [
                '04 843 71 494',
                true,
                null,
            ],
            'Has dash' => [
                '04-843-71-494',
                true,
                null,
            ],
            'Not a string' => [
                null,
                true,
                null,
            ],
            'Valid' => [
                '0484371494 mobile',
                true,
                null,
            ],
        ];
    }

    #[DataProvider('australianPhoneProvider')]
    #[Test]
    public function it_requires_a_valid_australian_phone(?string $phone, bool $passes, ?callable $failure = null): void
    {
        $rule = Validator::make(['phone' => $phone], ['phone' => new AustralianPhone()]);

        $this->assertSame($passes, $rule->passes());

        if ($rule->fails()) {
            $this->assertSame($failure(), $rule->errors()->get('phone')[0]);
        }
    }
}
