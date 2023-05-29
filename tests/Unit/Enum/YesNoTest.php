<?php

namespace Tests\Unit\Enum;

use App\Enums\YesNo;
use Tests\TestCase;

class YesNoTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider booleanYesNoProvider
     */
    public function it_resolves_enum_from_boolean(?YesNo $enum, mixed $boolean)
    {
        $this->assertSame($enum, YesNo::fromBoolean($boolean));
    }

    public function booleanYesNoProvider(): iterable
    {
        yield 'True' => [YesNo::Yes, true];
        yield 'False' => [YesNo::No, false];
        yield 'Null' => [null, null];
        yield 'Empty' => [null, ''];
        yield 'Empty-ish' => [null, '   '];
        yield 'String' => [null, 'not a boolean']; // We don't want implicit casting
    }
}
