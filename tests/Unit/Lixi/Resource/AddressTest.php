<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Enum\AddressType;
use App\Nodifi\Lixi\Resources\Types\Address;
use App\Nodifi\Lixi\Resources\Types\Address\AddressDetails;
use App\Nodifi\Lixi\Resources\Types\Address\DXBox;
use App\Nodifi\Lixi\Resources\Types\Address\NonStandard;
use App\Nodifi\Lixi\Resources\Types\Address\POBox;
use App\Nodifi\Lixi\Resources\Types\Address\Standard;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Resource');

it('identifies the address details', function (AddressType $type, string $detailsClass) {
    $address = new Address([
        '@Type' => $type->value,
        'DXBox' => [],
        'NonStandard' => [],
        'POBox' => [],
        'Standard' => [],
    ]);

    expect($address->details())->toBeInstanceOf(AddressDetails::class);
    expect(get_class($address->details()))->toBe($detailsClass);
})->with('addressDetailsProvider');

it('supports no address details', function (AddressType $type) {
    $address = new Address();

    expect($address->details())->toBeNull();
})->with('addressDetailsProvider');

it('identifies valid address', function (string $address, bool $valid) {
    $address = new Address($this->fixture($address));

    expect($address->isValid())->toBe($valid);
})->with([
    'Standard - Valid' => ['address/standard-address-valid', true],
    'Standard - Missing street number' => ['address/standard-address-missing-street-number', false],
    'Standard - Missing street name' => ['address/standard-address-missing-street-name', false],
    'Standard - Missing street type' => ['address/standard-address-missing-street-type', false],
    'Standard - Missing details' => ['address/standard-address-missing-details', false],
]);

dataset('addressDetailsProvider', function () {
    yield 'DXBox' => [AddressType::DXBox(), DXBox::class];

    yield 'Non-standard' => [AddressType::nonStandard(), NonStandard::class];

    yield 'PO Box or Bag' => [AddressType::POBoxOrBag(), POBox::class];

    yield 'Standard' => [AddressType::standard(), Standard::class];
});
