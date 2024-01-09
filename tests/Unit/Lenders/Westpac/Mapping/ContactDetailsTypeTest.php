<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\AddressType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\ContactDetailsType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Lenders\Integrations\Westpac\Enum\State;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

beforeEach(function () {
    $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);
});

it('correctly maps business contact details', function () {
    $dto = ContactDetailsType::fromBusiness(Business::first());

    $this->assertValidUlid($dto->UniqueID);
    $this->assertValidUlid($dto->workPhone->UniqueID);
    expect($dto->workPhone->countryCode)->toBe('61');
    expect($dto->workPhone->areaCode)->toBe('08');
    expect($dto->workPhone->phoneNumber)->toBe('80000000');
    expect($dto->mobilePhone->countryCode)->toBe('61');
    expect($dto->mobilePhone->phoneNumber)->toBe('433333333');
    expect($dto->email->emailAddress)->toBe('john.test+scenario1@nodifi.test');
    expect($dto->addresses->address[0]->nonStdAddress->nonStdAddressDetail)->toBe('2/262 Marion Road');
    expect($dto->addresses->address[0]->townCity)->toBe('Netley');
    expect($dto->addresses->address[0]->state)->toBe(State::SA);
    expect($dto->addresses->address[0]->postcode)->toBe('5037');
});

it('correctly serialises company contact details', function () {
    $dto = tap(ContactDetailsType::fromBusiness(Business::first()), function (ContactDetailsType $dto) {
        $dto = $dto->toArray();

        $this->assertValidUlid($dto['WorkPhone']['_attributes']['UniqueID']);
        expect($dto['WorkPhone']['CountryCode'])->toBe('61');
        expect($dto['WorkPhone']['AreaCode'])->toBe('08');
        expect($dto['WorkPhone']['PhoneNumber'])->toBe('80000000');
        expect($dto['MobilePhone']['CountryCode'])->toBe('61');
        expect($dto['MobilePhone']['PhoneNumber'])->toBe('433333333');
        expect($dto['Email']['EmailAddress'])->toBe('john.test+scenario1@nodifi.test');
        expect($dto['Addresses']['Address'][0]['NonStdAddress']['NonStdAddressDetail'])->toBe('2/262 Marion Road');
        expect($dto['Addresses']['Address'][0]['TownCity'])->toBe('Netley');
        expect($dto['Addresses']['Address'][0]['State'])->toBe('SA');
        expect($dto['Addresses']['Address'][0]['Postcode'])->toBe('5037');
        expect($dto['Addresses']['Address'][0]['StartAndEndDates']['StartDate'])->toBe('1/2/2015');
        expect($dto['Addresses']['Address'][0]['StartAndEndDates']['CurrentDate'])->toBe('Yes');
    });

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly maps sole trader contact details', function () {
    $dto = ContactDetailsType::fromPerson(Person::first());

    $this->assertValidUlid($dto->addresses->UniqueID);
    expect($dto->addresses->address)->toHaveCount(1);

    tap($dto->addresses->address[0], function (AddressType $address) {
        $this->assertValidUlid($address->UniqueID);
        expect($address->addressPurposeType)->toBe(Enum\Address\AddressPurposeType::Residential);
        expect($address->residentialStatus)->toBe(Enum\Address\ResidentialStatus::LivesWithParents);
        $this->assertValidUlid($address->nonStdAddress->UniqueID);
        expect($address->nonStdAddress->nonStdAddressDetail)->toBe('Level 19, Unit 1, 123 Washington Drive');
        expect($address->townCity)->toBe('Netley');
        expect($address->state)->toBe(Enum\State::SA);
        expect($address->postcode)->toBe('5000');
        expect($address->country)->toBe(Enum\Country::AU);
        $this->assertValidUlid($address->startAndEndDates->UniqueID);
        expect(Date::parse('2016-01-01')->equalTo($address->startAndEndDates->startDate))->toBeTrue();
    });

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises sole trader contact details', function () {
    tap(ContactDetailsType::fromPerson(Person::first())->toArray(), function (array $dto) {
        $this->assertValidUlid($dto['Addresses']['_attributes']['UniqueID']);
        expect($dto['Addresses']['Address'])->toHaveCount(1);
        $this->assertValidUlid($dto['Addresses']['Address'][0]['_attributes']['UniqueID']);
        expect($dto['Addresses']['Address'][0]['AddressPurposeType'])->toBe('Residential');
        expect($dto['Addresses']['Address'][0]['ResidentialStatus'])->toBe('LivesWithParents');
        $this->assertValidUlid($dto['Addresses']['Address'][0]['NonStdAddress']['_attributes']['UniqueID']);
        expect($dto['Addresses']['Address'][0]['NonStdAddress']['NonStdAddressDetail'])->toBe('Level 19, Unit 1, 123 Washington Drive');
        expect($dto['Addresses']['Address'][0]['TownCity'])->toBe('Netley');
        expect($dto['Addresses']['Address'][0]['State'])->toBe('SA');
        expect($dto['Addresses']['Address'][0]['Postcode'])->toBe('5000');
        expect($dto['Addresses']['Address'][0]['Country'])->toBe('AU');
        $this->assertValidUlid($dto['Addresses']['Address'][0]['StartAndEndDates']['_attributes']['UniqueID']);
        expect($dto['Addresses']['Address'][0]['StartAndEndDates']['StartDate'])->toBe('1/1/2016');
        $this->assertArrayNotHasKey('CurrentDate', $dto['Addresses']['Address'][0]['StartAndEndDates']);
    });
});

it('correctly maps a business person', function () {
    /** @var \App\Models\Application\Person */
    $person = Person::factory()->create([
        'mobile_phone' => '0488992185',
        'other_phone' => '0877200526',
        'email' => 'ari.goodwin@nodifi.test',
    ]);

    tap(ContactDetailsType::fromBusinessPerson($person)->toArray(), function (array $dto) {
        $this->assertArrayNotHasKey('HomePhone', $dto);
        expect($dto['MobilePhone']['CountryCode'])->toBe('61');
        expect($dto['MobilePhone']['PhoneNumber'])->toBe('488992185');
        expect($dto['WorkPhone']['CountryCode'])->toBe('61');
        expect($dto['WorkPhone']['AreaCode'])->toBe('08');
        expect($dto['WorkPhone']['PhoneNumber'])->toBe('77200526');
        expect($dto['Email']['EmailAddress'])->toBe('ari.goodwin@nodifi.test');
        expect($dto['Email']['ConfirmEmailAddress'])->toBe('ari.goodwin@nodifi.test');
    });
});
