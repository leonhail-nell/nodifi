<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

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

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class ContactDetailsTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);
    }

    /** @test */
    public function it_correctly_maps_business_contact_details()
    {
        $dto = ContactDetailsType::fromBusiness(Business::first());

        $this->assertValidUlid($dto->UniqueID);
        $this->assertValidUlid($dto->workPhone->UniqueID);
        $this->assertSame('61', $dto->workPhone->countryCode);
        $this->assertSame('08', $dto->workPhone->areaCode);
        $this->assertSame('80000000', $dto->workPhone->phoneNumber);
        $this->assertSame('61', $dto->mobilePhone->countryCode);
        $this->assertSame('433333333', $dto->mobilePhone->phoneNumber);
        $this->assertSame('john.test+scenario1@nodifi.test', $dto->email->emailAddress);
        $this->assertSame('2/262 Marion Road', $dto->addresses->address[0]->nonStdAddress->nonStdAddressDetail);
        $this->assertSame('Netley', $dto->addresses->address[0]->townCity);
        $this->assertSame(State::SA, $dto->addresses->address[0]->state);
        $this->assertSame('5037', $dto->addresses->address[0]->postcode);
    }

    /** @test */
    public function it_correctly_serialises_company_contact_details()
    {
        $dto = tap(ContactDetailsType::fromBusiness(Business::first()), function (ContactDetailsType $dto) {
            $dto = $dto->toArray();

            $this->assertValidUlid($dto['WorkPhone']['_attributes']['UniqueID']);
            $this->assertSame('61', $dto['WorkPhone']['CountryCode']);
            $this->assertSame('08', $dto['WorkPhone']['AreaCode']);
            $this->assertSame('80000000', $dto['WorkPhone']['PhoneNumber']);
            $this->assertSame('61', $dto['MobilePhone']['CountryCode']);
            $this->assertSame('433333333', $dto['MobilePhone']['PhoneNumber']);
            $this->assertSame('john.test+scenario1@nodifi.test', $dto['Email']['EmailAddress']);
            $this->assertSame('2/262 Marion Road', $dto['Addresses']['Address'][0]['NonStdAddress']['NonStdAddressDetail']);
            $this->assertSame('Netley', $dto['Addresses']['Address'][0]['TownCity']);
            $this->assertSame('SA', $dto['Addresses']['Address'][0]['State']);
            $this->assertSame('5037', $dto['Addresses']['Address'][0]['Postcode']);
            $this->assertSame('1/2/2015', $dto['Addresses']['Address'][0]['StartAndEndDates']['StartDate']);
            $this->assertSame('Yes', $dto['Addresses']['Address'][0]['StartAndEndDates']['CurrentDate']);
        });

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_maps_sole_trader_contact_details()
    {
        $dto = ContactDetailsType::fromPerson(Person::first());

        $this->assertValidUlid($dto->addresses->UniqueID);
        $this->assertCount(1, $dto->addresses->address);

        tap($dto->addresses->address[0], function (AddressType $address) {
            $this->assertValidUlid($address->UniqueID);
            $this->assertSame(Enum\Address\AddressPurposeType::Residential, $address->addressPurposeType);
            $this->assertSame(Enum\Address\ResidentialStatus::LivesWithParents, $address->residentialStatus);
            $this->assertValidUlid($address->nonStdAddress->UniqueID);
            $this->assertSame('Level 19, Unit 1, 123 Washington Drive', $address->nonStdAddress->nonStdAddressDetail);
            $this->assertSame('Netley', $address->townCity);
            $this->assertSame(Enum\State::SA, $address->state);
            $this->assertSame('5000', $address->postcode);
            $this->assertSame(Enum\Country::AU, $address->country);
            $this->assertValidUlid($address->startAndEndDates->UniqueID);
            $this->assertTrue(Date::parse('2016-01-01')->equalTo($address->startAndEndDates->startDate));
        });

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_sole_trader_contact_details()
    {
        tap(ContactDetailsType::fromPerson(Person::first())->toArray(), function (array $dto) {
            $this->assertValidUlid($dto['Addresses']['_attributes']['UniqueID']);
            $this->assertCount(1, $dto['Addresses']['Address']);
            $this->assertValidUlid($dto['Addresses']['Address'][0]['_attributes']['UniqueID']);
            $this->assertSame('Residential', $dto['Addresses']['Address'][0]['AddressPurposeType']);
            $this->assertSame('LivesWithParents', $dto['Addresses']['Address'][0]['ResidentialStatus']);
            $this->assertValidUlid($dto['Addresses']['Address'][0]['NonStdAddress']['_attributes']['UniqueID']);
            $this->assertSame('Level 19, Unit 1, 123 Washington Drive', $dto['Addresses']['Address'][0]['NonStdAddress']['NonStdAddressDetail']);
            $this->assertSame('Netley', $dto['Addresses']['Address'][0]['TownCity']);
            $this->assertSame('SA', $dto['Addresses']['Address'][0]['State']);
            $this->assertSame('5000', $dto['Addresses']['Address'][0]['Postcode']);
            $this->assertSame('AU', $dto['Addresses']['Address'][0]['Country']);
            $this->assertValidUlid($dto['Addresses']['Address'][0]['StartAndEndDates']['_attributes']['UniqueID']);
            $this->assertSame('1/1/2016', $dto['Addresses']['Address'][0]['StartAndEndDates']['StartDate']);
            $this->assertArrayNotHasKey('CurrentDate', $dto['Addresses']['Address'][0]['StartAndEndDates']);
        });
    }

    /** @test */
    public function it_correctly_maps_a_business_person()
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->create([
            'mobile_phone' => '0488992185',
            'other_phone' => '0877200526',
            'email' => 'ari.goodwin@nodifi.test',
        ]);

        tap(ContactDetailsType::fromBusinessPerson($person)->toArray(), function (array $dto) {
            $this->assertArrayNotHasKey('HomePhone', $dto);
            $this->assertSame('61', $dto['MobilePhone']['CountryCode']);
            $this->assertSame('488992185', $dto['MobilePhone']['PhoneNumber']);
            $this->assertSame('61', $dto['WorkPhone']['CountryCode']);
            $this->assertSame('08', $dto['WorkPhone']['AreaCode']);
            $this->assertSame('77200526', $dto['WorkPhone']['PhoneNumber']);
            $this->assertSame('ari.goodwin@nodifi.test', $dto['Email']['EmailAddress']);
            $this->assertSame('ari.goodwin@nodifi.test', $dto['Email']['ConfirmEmailAddress']);
        });
    }
}
