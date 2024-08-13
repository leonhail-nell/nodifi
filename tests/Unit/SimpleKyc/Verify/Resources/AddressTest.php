<?php

namespace Tests\Unit\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Verify\Resources\Address;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class AddressTest extends TestCase
{
    public static function emptySuburbProvider(): array
    {
        return [
            'Null' => [null],
            'Empty' => [''],
            'Spaces' => ['    '],
        ];
    }

    /** @test */
    public function it_uses_suburb_when_present()
    {
        $address = new Address([
            'lines' => [],
            'number' => '111',
            'street' => 'Eagle',
            'suburb' => 'Brisbane',
            'city' => 'Adelaide',
            'postalCode' => '4000',
            'state' => 'QLD',
            'country' => 'AU',
            'countryName' => 'AUSTRALIA',
            'level' => 'level 26',
            'main' => true,
            'formatted' => false,
            'raw' => [],
        ]);

        $this->assertSame('Brisbane', $address->sanitisedSuburb());
    }

    /**
     * @test
     *
     * @dataProvider emptySuburbProvider
     */
    public function it_falls_back_to_city_on_empty_suburb(?string $suburb)
    {
        $address = new Address([
            'lines' => [],
            'number' => '111',
            'street' => 'Eagle',
            'suburb' => $suburb,
            'city' => 'Brisbane',
            'postalCode' => '4000',
            'state' => 'QLD',
            'country' => 'AU',
            'countryName' => 'AUSTRALIA',
            'level' => 'level 26',
            'main' => true,
            'formatted' => false,
            'raw' => [],
        ]);

        $this->assertSame('Brisbane', $address->sanitisedSuburb());
    }

    /** @test */
    public function it_allows_empty_suburb_and_state()
    {
        $address = new Address([
            'lines' => [],
            'number' => '111',
            'street' => 'Eagle',
            'suburb' => null,
            'city' => null,
            'postalCode' => '4000',
            'state' => 'QLD',
            'country' => 'AU',
            'countryName' => 'AUSTRALIA',
            'level' => 'level 26',
            'main' => true,
            'formatted' => false,
            'raw' => [],
        ]);

        $this->assertSame('', $address->sanitisedSuburb());
    }
}
