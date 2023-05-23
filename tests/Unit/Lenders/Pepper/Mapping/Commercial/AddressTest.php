<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Address;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Address as AddressModel;
use App\Models\Application\Application;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Pepper
 * @group Lenders-PepperCommercial
 */
class AddressTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_maps_business_address()
    {
        $addressModel = AddressModel::factory()->for(Application::factory())->business()->create();

        tap(Address::fromAddress($addressModel), function (Address $address) use ($addressModel) {
            $this->assertSame($addressModel->external_identifier, $address->addressId);
            $this->assertTrue($address->postalAddressSameAsTrading);
            $this->assertTrue($address->registeredAddressSameAsTrading);
            $this->assertTrue(Str::of('Australia')->toCountryCode()->is($address->countryCode));

            EnumAssertions::assertSameEnum(State::SA(), $address->state);

            $this->assertMatchesJsonSnapshot(Arr::except($address->toArray(), [
                'addressId',
            ]));
        });
    }

    /** @test */
    public function it_handles_explicit_country()
    {
        $addressModel = AddressModel::factory()->for(Application::factory())->newZealand()->create();

        tap(Address::fromAddress($addressModel), function (Address $address) use ($addressModel) {
            $this->assertSame($addressModel->external_identifier, $address->addressId);
            $this->assertTrue(Str::of('New Zealand')->toCountryCode()->is($address->countryCode));

            EnumAssertions::assertSameEnum(State::INT(), $address->state);

            $this->assertMatchesJsonSnapshot(Arr::except($address->toArray(), [
                'addressId',
            ]));
        });
    }

    /** @test */
    public function it_handles_implicit_country()
    {
        $addressModel = AddressModel::factory()->for(Application::factory())->business()->create([
            'country' => null,
        ]);

        $this->assertNull($addressModel->country);

        tap(Address::fromAddress($addressModel), function (Address $address) use ($addressModel) {
            $this->assertSame($addressModel->external_identifier, $address->addressId);
            $this->assertTrue(Str::of('Australia')->toCountryCode()->is($address->countryCode));

            $this->assertMatchesJsonSnapshot(Arr::except($address->toArray(), [
                'addressId',
            ]));
        });
    }
}
