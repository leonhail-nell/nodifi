<?php

namespace Tests\Unit\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Verify\Resources\Address;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[Group('SimpleKyc')]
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

    #[Test]
    public function it_uses_suburb_when_present(): void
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

    #[DataProvider('emptySuburbProvider')]
    #[Test]
    public function it_falls_back_to_city_on_empty_suburb(?string $suburb): void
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

    #[Test]
    public function it_allows_empty_suburb_and_state(): void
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
