<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Address;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Address as AddressModel;
use Illuminate\Support\Str;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

/**
 * @group Lenders
 * @group Lenders-Pepper
 * @group Lenders-PepperCommercial
 */
class AddressTest extends TestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_maps_business_address()
    {
        $address = AddressModel::factory()->business()->make();

        tap(Address::fromAddress($address), function (Address $address) {
            $this->assertTrue($address->postalAddressSameAsTrading);
            $this->assertTrue($address->registeredAddressSameAsTrading);
            $this->assertTrue(Str::of('Australia')->toCountryCode()->is($address->countryCode));

            EnumAssertions::assertSameEnum(State::SA(), $address->state);

            $this->assertMatchesJsonSnapshot($address->toArray());
        });
    }

    /** @test */
    public function it_handles_explicit_country()
    {
        $address = AddressModel::factory()->newZealand()->make();

        tap(Address::fromAddress($address), function (Address $address) {
            $this->assertTrue(Str::of('New Zealand')->toCountryCode()->is($address->countryCode));

            EnumAssertions::assertSameEnum(State::INT(), $address->state);

            $this->assertMatchesJsonSnapshot($address->toArray());
        });
    }

    /** @test */
    public function it_handles_implicit_country()
    {
        $address = AddressModel::factory()->business()->make([
            'country' => null,
        ]);

        $this->assertNull($address->country);

        tap(Address::fromAddress($address), function (Address $address) {
            $this->assertTrue(Str::of('Australia')->toCountryCode()->is($address->countryCode));

            $this->assertMatchesJsonSnapshot($address->toArray());
        });
    }
}
