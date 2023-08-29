<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\DataTransferObjects\PersonApplicantType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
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
class PersonApplicantTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedScenario(IndividualPartnershipWithPrivateToolsOfTradeSale::class, LenderSlug::Westpac);
    }

    /** @test */
    public function it_correctly_maps_person_applicant()
    {
        $dto = PersonApplicantType::fromPerson($person = Person::first());

        $this->assertSame(ModelStore::get($person), $dto->UniqueID);
        $this->assertSame(Enum\ApplicantType::Individual, $dto->applicantType);
        $this->assertSame(Enum\ApplicantRole::Guarantor, $dto->applicantRole);
        $this->assertSame(YesNo::Yes, $dto->hasAssetsLiabilities);
        $this->assertSame(YesNo::No, $dto->hasFinancialAnalysis);
        $this->assertSame(YesNo::No, $dto->isPropertyOwner);
        $this->assertEquals(Money::make(0), $dto->propertyValue);
        $this->assertEquals(Money::make(0), $dto->mortgageBalance);
        $this->assertSame('Squid Jigging', $dto->currentOccupation);
        $this->assertSame('0414Q', $dto->industry);
        $this->assertTrue(Date::parse('2003-05-17')->equalTo($dto->dateOfBirth));
        $this->assertSame(Enum\Sex::Female, $dto->sex);

        $this->assertMatchesXmlSnapshot($this->xmlWithoutKeys($dto->toArray(), [
            'UniqueID',
            'Reference',
            'PartnershipReference',
        ]));
    }

    /** @test */
    public function it_correctly_serialises_person_applicant()
    {
        $person = Person::first();

        tap(PersonApplicantType::fromPerson($person)->toArray(), function (array $dto) use ($person) {
            $this->assertSame(ModelStore::get($person), $dto['_attributes']['UniqueID']);
            $this->assertSame('Individual', $dto['ApplicantType']);
            $this->assertSame('Guarantor', $dto['ApplicantRole']);
            $this->assertSame('Yes', $dto['HasAssetsLiabilities']);
            $this->assertSame('No', $dto['HasFinancialAnalysis']);
            $this->assertSame('No', $dto['IsPropertyOwner']);
            $this->assertArrayNotHasKey('PropertyValue', $dto);
            $this->assertArrayNotHasKey('MortgageBalance', $dto);
            $this->assertSame('Squid Jigging', $dto['CurrentOccupation']);
            $this->assertSame('0414Q', $dto['Industry']);
            $this->assertSame('17/5/2003', $dto['DateOfBirth']);
            $this->assertSame('Female', $dto['Sex']);
            $this->assertArrayNotHasKey('CurrentIndustryStartDate', $dto);
        });
    }

    /** @test */
    public function it_includes_partnership_reference_if_person_is_a_partner()
    {
        $application = Application::first();
        $business = $application->businesses->first();

        foreach ($application->people as $person) {
            $dto = PersonApplicantType::fromPerson($person);

            $this->assertSame(ModelStore::get($business), $dto->partnershipReference);
        }
    }
}
