<?php

namespace Tests\Unit\Helpers;

use App\Http\Helpers\DataHelpers;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DataHelpersTest extends TestCase
{
    public static function emptyItemsArrayProvider(): iterable
    {
        yield 'All empty items' => [
            ['first' => ' ', 'second' => '', 'third' => null],
            [],
        ];

        yield 'Trims non-empty items' => [
            ['first' => ' item', 'second' => '', 'third' => "\titem ", 'fourth' => "\nitem\n"],
            ['first' => ' item', 'third' => "\titem ", 'fourth' => "\nitem\n"],
        ];

        yield 'Empty in, empty out' => [
            [],
            [],
        ];

        yield 'Not an array' => [
            'something',
            'something',
        ];

        yield 'Null' => [
            null,
            null,
        ];

        yield 'Empty-ish' => [
            ['first' => ' ', 'second' => false, 'third' => 0, 'fourth' => true, 'fifth' => 1, 'sixth' => '       '],
            ['second' => false, 'third' => 0, 'fourth' => true, 'fifth' => 1],
        ];
    }

    #[DataProvider('emptyItemsArrayProvider')]
    #[Test]
    public function it_removes_empty_items_from_an_array($input, $expected): void
    {
        $this->assertEqualsCanonicalizing($expected, DataHelpers::removeEmptyItemsFromArray($input));
    }
}
