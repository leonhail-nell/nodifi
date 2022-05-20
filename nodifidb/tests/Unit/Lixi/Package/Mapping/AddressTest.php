<?php

namespace Tests\Unit\Lixi\Package\Mapping;

use App\Nodifi\Lixi\Resources\Types\Address;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

class AddressTest extends TestCase
{
    use HasPayloads;

    /** @test */
    public function it_correctly_maps_a_standard_address()
    {
        $address = new Address($this->fixture('lixi/standard-address'));

        $this->assertSame([
            'street_number' => '46',
            'street_name' => 'Longwood',
            'street_type' => 'Road',
            'suburb' => 'Stirling',
            'state' => 'South Australia',
            'country' => 'AU',
            'postcode' => '5152',
        ], $address->toNodifi());
    }

    /** @test */
    public function it_correctly_maps_a_standard_unit_address()
    {
        $address = new Address($this->fixture('lixi/standard-unit-address'));

        $this->assertSame([
            'street_number' => 'Unit 1, 46',
            'street_name' => 'Longwood',
            'street_type' => 'Road',
            'suburb' => 'Stirling',
            'state' => 'South Australia',
            'country' => 'AU',
            'postcode' => '5152',
        ], $address->toNodifi());
    }

    /** @test */
    public function it_handles_empty_values()
    {
        $fixture = $this->fixture('lixi/standard-address');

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
}
