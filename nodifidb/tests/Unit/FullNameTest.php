<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Nodifi\Support\FullName;
use PHPUnit\Framework\TestCase;

class FullNameTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider itResolvesNamesFromFullNameDataProvider
     */
    public function it_resolves_names_from_full_name(string $name, string $first, string $middle, string $last)
    {
        $value = FullName::make($name);

        $this->assertEquals($first, $value->firstName());
        $this->assertEquals($middle, $value->middleNames());
        $this->assertEquals($last, $value->lastName());
    }

    /**
     * @test
     *
     * @dataProvider itResolvesNameFromSplitNameDataProvider
     */
    public function it_resolves_name_from_split_name(
        string $first,
        string $middle,
        string $last,
        string $expectedFirst,
        string $expectedMiddle,
        string $expectedLast
    ) {
        $value = FullName::make($first, $middle, $last);

        $this->assertEquals($expectedFirst, $value->firstName());
        $this->assertEquals($expectedMiddle, $value->middleNames());
        $this->assertEquals($expectedLast, $value->lastName());
    }

    public function itResolvesNamesFromFullNameDataProvider(): iterable
    {
        yield [
            'foo bar baz',
            'foo',
            'bar',
            'baz',
        ];

        yield [
            'foo bar',
            'foo',
            '',
            'bar',
        ];

        yield [
            'foo',
            'foo',
            '',
            '',
        ];

        yield [
            'lorem ipsum dolor sit amet',
            'lorem',
            'ipsum dolor sit',
            'amet',
        ];

        yield [
            'lorem-ipsum dolor sit amet',
            'lorem-ipsum',
            'dolor sit',
            'amet',
        ];

        yield [
            'lorem ipsum-dolor sit-amet',
            'lorem',
            'ipsum-dolor',
            'sit-amet',
        ];

        yield [
            '   lorem-ipsum   dolor   sit   amet   ',
            'lorem-ipsum',
            'dolor sit',
            'amet',
        ];
    }

    public function itResolvesNameFromSplitNameDataProvider(): iterable
    {
        yield [
            'lorem',
            'ipsum',
            'dolor',
            'lorem',
            'ipsum',
            'dolor',
        ];

        yield [
            'lorem-ipsum',
            'dolor-sit',
            'amet-consec',
            'lorem-ipsum',
            'dolor-sit',
            'amet-consec',
        ];

        yield [
            'lorem-ipsum',
            '',
            'amet-consec',
            'lorem-ipsum',
            '',
            'amet-consec',
        ];

        yield [
            '   lorem  ipsum    ',
            ' dolor      sit  ',
            '     ',
            'lorem ipsum',
            'dolor sit',
            '',
        ];

        yield [
            '   lorem  ipsum    ',
            ' dolor      sit  ',
            '',
            'lorem ipsum',
            'dolor sit',
            '',
        ];

        yield [
            '  lorem  ipsum  ',
            '     ',
            '  dolor  sit  ',
            'lorem ipsum',
            '',
            'dolor sit',
        ];

        yield [
            '  lorem  ipsum  ',
            '',
            '  dolor  sit  ',
            'lorem ipsum',
            '',
            'dolor sit',
        ];

        yield [
            '     ',
            '  lorem   ipsum  ',
            '  dolor   sit  ',
            '',
            'lorem ipsum',
            'dolor sit',
        ];

        yield [
            '',
            '  lorem   ipsum  ',
            '  dolor   sit  ',
            '',
            'lorem ipsum',
            'dolor sit',
        ];

        yield [
            '    lorem   ipsum    ',
            '   dolor   sit   ',
            '  amet   consec   ',
            'lorem ipsum',
            'dolor sit',
            'amet consec',
        ];
    }
}
