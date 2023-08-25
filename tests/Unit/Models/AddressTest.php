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

    /**
     * @test
     *
     * @dataProvider itReturnsFullAddressProvider
     */
    public function it_returns_full_address(Address $address, string $expected): void
    {
        $this->assertEquals($expected, $address->fullAddress());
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

    public function itReturnsFullAddressProvider(): iterable
    {
        yield 'Happy' => [
            new Address([
                'street_number' => '266',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => 'SA',
                'country' => 'Australia',
                'postcode' => '5000',

            ]),
            '266 Marion Road, Netley, SA, Australia, 5000',
        ];

        yield 'Empty street' => [
            new Address([
                'street_number' => '266',
                'suburb' => 'Netley',
                'state' => 'SA',
                'country' => 'Australia',
                'postcode' => '5000',

            ]),
            '266, Netley, SA, Australia, 5000',
        ];

        yield 'Sad' => [
            new Address(), '',
        ];

    }
}
