<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Enum\AddressType;
use App\Nodifi\Lixi\Resources\Types\Address;
use App\Nodifi\Lixi\Resources\Types\Address\AddressDetails;
use App\Nodifi\Lixi\Resources\Types\Address\DXBox;
use App\Nodifi\Lixi\Resources\Types\Address\NonStandard;
use App\Nodifi\Lixi\Resources\Types\Address\POBox;
use App\Nodifi\Lixi\Resources\Types\Address\Standard;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class AddressTest extends Mapping
{
    /**
     * @test
     *
     * @dataProvider addressDetailsProvider
     *
     * @param  class-string  $detailsClass
     */
    public function it_identifies_the_address_details(AddressType $type, string $detailsClass): void
    {
        $address = new Address([
            '@Type' => $type->value,
            'DXBox' => [],
            'NonStandard' => [],
            'POBox' => [],
            'Standard' => [],
        ]);

        $this->assertInstanceOf(AddressDetails::class, $address->details());
        $this->assertSame($detailsClass, get_class($address->details()));
    }

    /**
     * @test
     *
     * @dataProvider validAddressProvider
     * */
    public function it_identifies_valid_address(string $address, bool $valid): void
    {
        $address = new Address($this->fixture($address));

        $this->assertSame($valid, $address->isValid());
    }

    /**
     * @test
     *
     * @dataProvider addressDetailsProvider
     */
    public function it_supports_no_address_details(AddressType $type): void
    {
        $address = new Address();

        $this->assertNull($address->details());
    }

    public static function addressDetailsProvider(): iterable
    {
        yield 'DXBox' => [AddressType::DXBox(), DXBox::class];
        yield 'Non-standard' => [AddressType::nonStandard(), NonStandard::class];
        yield 'PO Box or Bag' => [AddressType::POBoxOrBag(), POBox::class];
        yield 'Standard' => [AddressType::standard(), Standard::class];
    }

    public static function validAddressProvider(): iterable
    {
        yield 'Standard - Valid' => ['address/standard-address-valid', true];
        yield 'Standard - Missing street number' => ['address/standard-address-missing-street-number', false];
        yield 'Standard - Missing street name' => ['address/standard-address-missing-street-name', false];
        yield 'Standard - Missing street type' => ['address/standard-address-missing-street-type', false];
        yield 'Standard - Missing details' => ['address/standard-address-missing-details', false];
    }
}
