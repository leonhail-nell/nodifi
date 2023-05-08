<?php

namespace Tests\Unit\Models;

use App\Models\Application\Address;
use PHPUnit\Framework\TestCase;

/**
 * @group Models
 */
class AddressTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider itReturnsStreetProvider
     */
    public function it_returns_street(Address $address, string $expected): void
    {
        $this->assertEquals($expected, $address->street);
    }

    public function itReturnsStreetProvider(): iterable
    {
        yield 'Happy path' => [
            new Address([
                'street_name' => 'Fake',
                'street_type' => 'Street',
            ]),
            'Fake Street',
        ];

        yield 'Empty street type' => [
            new Address([
                'street_name' => 'Fake',
                'street_type' => '    ',
            ]),
            'Fake',
        ];

        yield 'Empty street name' => [
            new Address([
                'street_name' => '    ',
                'street_type' => 'Road',
            ]),
            'Road',
        ];

        yield 'Empty everything' => [
            new Address([
                'street_name' => '    ',
                'street_type' => '    ',
            ]),
            '',
        ];

        yield 'Null everything' => [
            new Address(), '',
        ];

        yield 'Null street name' => [
            new Address([
                'street_type' => 'Avenue',
            ]),
            'Avenue',
        ];
    }
}
