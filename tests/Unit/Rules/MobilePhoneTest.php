<?php

namespace Tests\Unit\Rules;

use App\Rules\MobilePhone;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase as TestsTestCase;

class MobilePhoneTest extends TestsTestCase
{
    /**
     * @test
     *
     * @dataProvider mobilePhoneProvider
     */
    public function it_requires_a_valid_mobile_phone(?string $mobile, bool $passes): void
    {
        $this->assertSame(
            $passes,
            Validator::make(['mobile-phone' => $mobile], ['mobile-phone' => new MobilePhone])->passes()
        );
    }

    public function mobilePhoneProvider(): array
    {
        return [
            'Too short' => ['048437149', false],
            'Too Long' => ['0484371495353', false],
            'Not starts with 04' => ['058437149', false],
            'Has space' => ['04 843 71 494', true],
            'Has dash' => ['04-843-71-494', true],
            'Not a string' => [null, false],
            'Valid' => ['0484371494', true],
        ];
    }
}
