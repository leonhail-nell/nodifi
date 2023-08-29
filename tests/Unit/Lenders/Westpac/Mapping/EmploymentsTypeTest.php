<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\EmploymentsType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\EmploymentType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use App\Nodifi\ModelStore;
use Database\Seeders\Scenarios\IndividualPartnershipWithPrivateToolsOfTradeSale;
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
class EmploymentsTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedScenario(IndividualPartnershipWithPrivateToolsOfTradeSale::class, LenderSlug::Westpac);
    }

    /** @test */
    public function it_correctly_maps_employments()
    {

        $dto = EmploymentsType::fromPerson(
            $person = Person::first()
        );

        $this->assertValidUlid($dto->UniqueID);
        $this->assertCount(1, $dto->employment);

        tap($dto->employment[0], function (EmploymentType $employment) use ($person) {
            $this->assertSame(ModelStore::get($person->incomes->first()), $employment->UniqueID);
            $this->assertSame(Enum\EmploymentType::SelfEmployed, $employment->employmentType);
            $this->assertSame('Jane Doe and John Doe', $employment->employerName);
            $this->assertNull($employment->employerABN);
            $this->assertValidUlid($employment->employerAddress->UniqueID);
            $this->assertNull($employment->employerAddress->addressPurposeType);
            $this->assertValidUlid($employment->employerAddress->nonStdAddress->UniqueID);
            $this->assertSame('1/2A Marion Road', $employment->employerAddress->nonStdAddress->nonStdAddressDetail);
            $this->assertSame('Netley', $employment->employerAddress->townCity);
            $this->assertSame(Enum\State::SA, $employment->employerAddress->state);
            $this->assertSame('5037', $employment->employerAddress->postcode);
            $this->assertSame(Enum\Country::AU, $employment->employerAddress->country);
            $this->assertNull($employment->employerAddress->startAndEndDates);
            $this->assertTrue(Date::parse('2020-01-01')->equalTo($employment->startAndEndDates->startDate));
            $this->assertNull($employment->startAndEndDates->endDate);
        });

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_employments()
    {
        $person = Person::first();

        tap(EmploymentsType::fromPerson($person)->toArray(), function (array $dto) use ($person) {
            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertCount(1, $dto['Employment']);
            $this->assertSame(ModelStore::get($person->incomes->first()), $dto['Employment'][0]['_attributes']['UniqueID']);
            $this->assertSame('SelfEmployed', $dto['Employment'][0]['EmploymentType']);
            $this->assertSame('Jane Doe and John Doe', $dto['Employment'][0]['EmployerName']);
            $this->assertArrayNotHasKey('EmployerABN', $dto['Employment'][0]);
            $this->assertValidUlid($dto['Employment'][0]['EmployerAddress']['_attributes']['UniqueID']);
            $this->assertValidUlid($dto['Employment'][0]['EmployerAddress']['NonStdAddress']['_attributes']['UniqueID']);
            $this->assertValidUlid($dto['Employment'][0]['EmployerAddress']['NonStdAddress']['_attributes']['UniqueID']);
            $this->assertSame('1/2A Marion Road', $dto['Employment'][0]['EmployerAddress']['NonStdAddress']['NonStdAddressDetail']);
            $this->assertSame('Netley', $dto['Employment'][0]['EmployerAddress']['TownCity']);
            $this->assertSame('SA', $dto['Employment'][0]['EmployerAddress']['State']);
            $this->assertSame('5037', $dto['Employment'][0]['EmployerAddress']['Postcode']);
            $this->assertSame('AU', $dto['Employment'][0]['EmployerAddress']['Country']);
            $this->assertSame('1/1/2020', $dto['Employment'][0]['StartAndEndDates']['StartDate']);
            $this->assertArrayNotHasKey('EndDate', $dto['Employment'][0]['StartAndEndDates']);
        });
    }
}
