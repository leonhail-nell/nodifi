<?php

namespace Tests\Unit\Enum;

use App\Enums\YesNo;
use Tests\TestCase;

class YesNoTest extends TestCase
{
    public static function booleanYesNoProvider(): iterable
    {
        yield 'True' => [YesNo::Yes, true];

        yield 'False' => [YesNo::No, false];

        yield 'Yes' => [YesNo::Yes, 'Yes'];

        yield 'No' => [YesNo::No, 'No'];

        yield 'One' => [YesNo::Yes, 1];

        yield 'Zero' => [YesNo::No, 0];

        yield 'Numeric' => [null, 12];

        yield 'Null' => [null, null];

        yield 'Empty' => [null, ''];

        yield 'Empty-ish' => [null, '   '];

        yield 'String' => [null, 'not a boolean']; // We don't want implicit casting
    }

    /**
     * @test
     *
     * @dataProvider booleanYesNoProvider
     */
    public function it_resolves_enum_from_boolean(?YesNo $enum, mixed $boolean)
    {
        $this->assertSame($enum, YesNo::fromBooleanValue($boolean));
    }

    /** @test */
    public function it_resolves_enum_to_boolean()
    {
        $this->assertTrue(YesNo::Yes->toBoolean());
        $this->assertFalse(YesNo::No->toBoolean());
    }
}
