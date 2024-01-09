<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Address;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Address as AddressModel;
use App\Models\Application\Application;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('maps business address', function () {
    $addressModel = AddressModel::factory()->for(Application::factory())->business()->create();

    tap(Address::fromAddress($addressModel), function (Address $address) {
        expect($address->addressId)->not->toBeEmpty();
        expect($address->postalAddressSameAsTrading)->toBeTrue();
        expect($address->registeredAddressSameAsTrading)->toBeTrue();
        expect(Str::of('Australia')->toCountryCode()->is($address->countryCode))->toBeTrue();

        EnumAssertions::assertSameEnum(State::SA(), $address->state);

        expect(Arr::except($address->toArray(), [
            'addressId',
        ]))->toMatchSnapshot();
    });
});

it('handles explicit country', function () {
    $addressModel = AddressModel::factory()->for(Application::factory())->newZealand()->create();

    tap(Address::fromAddress($addressModel), function (Address $address) {
        expect($address->addressId)->not->toBeEmpty();
        expect(Str::of('New Zealand')->toCountryCode()->is($address->countryCode))->toBeTrue();

        EnumAssertions::assertSameEnum(State::INT(), $address->state);

        expect(Arr::except($address->toArray(), [
            'addressId',
        ]))->toMatchSnapshot();
    });
});

it('handles implicit country', function () {
    $addressModel = AddressModel::factory()->for(Application::factory())->business()->create([
        'country' => null,
    ]);

    expect($addressModel->country)->toBeNull();

    tap(Address::fromAddress($addressModel), function (Address $address) {
        expect($address->addressId)->not->toBeEmpty();
        expect(Str::of('Australia')->toCountryCode()->is($address->countryCode))->toBeTrue();

        expect(Arr::except($address->toArray(), [
            'addressId',
        ]))->toMatchSnapshot();
    });
});
