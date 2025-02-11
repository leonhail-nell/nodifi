<?php

namespace Tests\Unit\Enum;

use App\Nodifi\Enum\Values\State;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TestCase;

class StateTest extends TestCase
{
    public static function stateAbbreviationProvider(): iterable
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

    public static function emptyStateAbbreviationProvider(): iterable
    {
        yield 'Null' => [null];

        yield 'Empty' => [' '];

        yield 'Spaces' => ['    '];
    }

    #[DataProvider('stateAbbreviationProvider')]
    #[Test]
    public function it_loads_state_from_abbreviation(string $abbreviation, string $state): void
    {
        EnumAssertions::assertSameEnum(
            State::fromAbbreviation($abbreviation),
            State::from($state)
        );
    }

    #[DataProvider('emptyStateAbbreviationProvider')]
    #[Test]
    public function it_handles_empty_state(?string $abbreviation): void
    {
        $this->assertNull(State::fromAbbreviation($abbreviation));
    }
}
