<?php

namespace Tests\Unit\Enum;

use App\Nodifi\Enum\Values\State;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TestCase;

class StateTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider stateAbbreviationProvider
     */
    public function it_loads_state_from_abbreviation(string $abbreviation, string $state)
    {
        EnumAssertions::assertSameEnum(
            State::fromAbbreviation($abbreviation),
            State::from($state)
        );
    }

    public function stateAbbreviationProvider(): iterable
    {
        yield 'ACT' => ['ACT',  'Australian Capital Territory'];
        yield 'NSW' => ['NSW',  'New South Wales'];
        yield 'NT' => ['NT',  'Northern Territory'];
        yield 'QLD' => ['QLD',  'Queensland'];
        yield 'SA' => ['SA',  'South Australia'];
        yield 'TAS' => ['TAS',  'Tasmania'];
        yield 'VIC' => ['VIC',  'Victoria'];
        yield 'WA' => ['WA',  'Western Australia'];
    }
}
