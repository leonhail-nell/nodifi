<?php

namespace Tests\Unit\Rules;

use App\Rules\MobilePhone;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase as TestsTestCase;

class MobilePhoneTest extends TestsTestCase
{
    public static function mobilePhoneProvider(): array
    {
        return [
            'Too short' => [
                '048437149',
                false,
                fn () => __(MobilePhone::TOO_SHORT, ['attribute' => 'mobile-phone']),
            ],
            'Too Long' => [
                '0484371495353',
                false,
                fn () => __(MobilePhone::TOO_LONG, ['attribute' => 'mobile-phone']),
            ],
            'Not starts with 04' => [
                '0345678901',
                false,
                fn () => __(MobilePhone::INVALID, ['attribute' => 'mobile-phone']),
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
                false,
                fn () => __(MobilePhone::TOO_SHORT, ['attribute' => 'mobile-phone']),
            ],
            'Valid' => [
                '0484371494',
                true,
                null,
            ],
            'Valid with Australian prefix' => [
                '61484371494',
                true,
                null,
            ],
            'Valid with + Australian prefix' => [
                '+61484371494',
                true,
                null,
            ],
            'Replaces only when starts with Australian prefix' => [
                '0461616161',
                true,
                null,
            ],
            'Not Australian prefix' => [
                '+62484371494',
                false,
                fn () => __(MobilePhone::TOO_LONG, ['attribute' => 'mobile-phone']),
            ],
        ];
    }

    #[DataProvider('mobilePhoneProvider')]
    #[Test]
    public function it_requires_a_valid_mobile_phone(?string $mobile, bool $passes, ?callable $failure = null): void
    {
        $rule = Validator::make(['mobile-phone' => $mobile], ['mobile-phone' => new MobilePhone()]);

        $this->assertSame($passes, $rule->passes());

        if ($rule->fails()) {
            $this->assertSame($failure(), $rule->errors()->get('mobile-phone')[0]);
        }
    }
}
