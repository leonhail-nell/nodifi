<?php

namespace Tests\Unit\Models;

use App\Models\Application\Address;
use Tests\TenantedTestCase;

/**
 * @group Models
 */
class AddressTest extends TenantedTestCase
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

    /**
     * @test
     *
     * @dataProvider unitStreetNumberProvider
     */
    public function it_splits_unit_number_and_street_number(
        Address $address,
        ?string $expectedUnitNumber,
        ?string $expectedStreetNumber
    ) {
        $this->assertSame($expectedUnitNumber, $address->unit_number);
        $this->assertSame($expectedStreetNumber, $address->street_number);
    }

    /** @test */
    public function it_handles_unit_number_for_line_one()
    {
        $this->assertSame('1A/262 Marion Road', Address::make([
            'street_number' => '1A/262',
            'street_name' => 'Marion',
            'street_type' => 'Road',
        ])->address_line1);
    }

    /** @test */
    public function it_handles_no_unit_number_for_line_one()
    {
        $this->assertSame('262 Marion Road', Address::make([
            'street_number' => '262',
            'street_name' => 'Marion',
            'street_type' => 'Road',
        ])->address_line1);
    }

    /** @test */
    public function it_handles_no_street_number_for_line_one()
    {
        $this->assertSame('1A/ Marion Road', Address::make([
            'street_number' => '1A/',
            'street_name' => 'Marion',
            'street_type' => 'Road',
        ])->address_line1);
    }

    /**
     * @test
     *
     * @dataProvider stateCountryProvider
     */
    public function it_identifies_outside_australia(
        ?string $state,
        ?string $country,
        bool $expected
    ): void {
        $this->assertSame($expected, Address::make([
            'state' => $state,
            'country' => $country,
        ])->isOutsideAustralia());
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

    public function unitStreetNumberProvider(): iterable
    {
        yield 'Valid - no spaces' => [
            new Address([
                'street_number' => '5/266',
            ]),
            '5',
            '266',
        ];

        yield 'Valid - spaces' => [
            new Address([
                'street_number' => '5 / 266',
            ]),
            '5',
            '266',
        ];

        yield 'Valid - spaces after unit number' => [
            new Address([
                'street_number' => '5 /266',
            ]),
            '5',
            '266',
        ];

        yield 'Valid - spaces before street number' => [
            new Address([
                'street_number' => '5/ 266',
            ]),
            '5',
            '266',
        ];

        yield 'Empty unit number' => [
            new Address([
                'street_number' => '262',
            ]),
            null,
            '262',
        ];

        yield 'Empty street number' => [
            new Address([
                'street_number' => '',
            ]),
            null,
            '',
        ];

        yield 'No address data' => [
            new Address(),
            null,
            null,
        ];
    }

    public function stateCountryProvider(): iterable
    {
        yield 'Australian Capital Territory' => ['Australian Capital Territory', null, false];
        yield 'New South Wales' => ['New South Wales', null, false];
        yield 'Northern Territory' => ['Northern Territory', null, false];
        yield 'Queensland' => ['Queensland', null, false];
        yield 'South Australia' => ['South Australia', null, false];
        yield 'Tasmania' => ['Tasmania', null, false];
        yield 'Victoria' => ['Victoria', null, false];
        yield 'Western Australia' => ['Western Australia', null, false];
        yield 'Florida' => ['Florida', null, true];
        yield 'Outside Australia (Country)' => ['Outside Australia', null, true];
        yield 'Outside Australia (State)' => [null, 'Outside Australia', true];
        yield 'Null' => [null, null, true];
    }
}
