<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Types\Address;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class AddressTest extends Mapping
{
    /** @test */
    public function it_correctly_maps_a_standard_address(): void
    {
        $address = new Address($this->fixture('standard-address'));

        $this->assertSame([
            'street_number' => '46',
            'street_name' => 'Longwood',
            'street_type' => 'Road',
            'suburb' => 'Stirling',
            'state' => 'South Australia',
            'country' => 'Australia',
            'postcode' => '5152',
        ], $address->toNodifi());
    }

    /** @test */
    public function it_correctly_maps_a_standard_unit_address(): void
    {
        $address = new Address($this->fixture('standard-unit-address'));

        $this->assertSame([
            'street_number' => 'Unit 1, 46',
            'street_name' => 'Longwood',
            'street_type' => 'Road',
            'suburb' => 'Stirling',
            'state' => 'South Australia',
            'country' => 'Australia',
            'postcode' => '5152',
        ], $address->toNodifi());
    }

    /** @test */
    public function it_handles_empty_values(): void
    {
        $fixture = $this->fixture('standard-address');

        // Set the entire array null
        array_walk_recursive($fixture, function (&$value) {
            $value = null;
        });

        $address = new Address($fixture);

        $this->assertSame([
            'street_number' => null,
            'street_name' => null,
            'street_type' => null,
            'suburb' => null,
            'state' => null,
            'country' => null,
            'postcode' => null,
        ], $address->toNodifi());
    }

    /** @test */
    public function it_handles_situations_where_street_type_is_null_when_formatting_the_address(): void
    {
        $address = new Address([
            '@AustralianPostCode' => '5037',
            '@AustralianState' => 'SA',
            '@Country' => 'AU',
            'Standard' => [
                '@Level' => '1',
                '@StreetNumber' => '262',
                '@StreetName' => 'Marion',
            ],
            '@Suburb' => 'Netley',
            '@Type' => 'Standard',
        ]);

        Assert::assertArraySubset([
            'street_name' => 'Marion',
            'street_type' => null,
        ], $address->toNodifi());
    }

    /** @test */
    public function it_handles_situations_where_level_type_is_null_when_formatting_the_address(): void
    {
        $address = new Address([
            '@AustralianPostCode' => '5037',
            '@AustralianState' => 'SA',
            '@Country' => 'AU',
            'Standard' => [
                '@Level' => '1',
                '@StreetNumber' => '262',
                '@StreetName' => 'Marion',
            ],
            '@Suburb' => 'Netley',
            '@Type' => 'Standard',
        ]);

        Assert::assertArraySubset([
            'street_number' => "1\n262",
        ], $address->toNodifi());
    }
}
