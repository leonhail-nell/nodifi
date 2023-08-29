<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\DataTransferObjects\VerificationType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class VerificationTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_verification()
    {
        $dto = VerificationType::fromPerson(Person::factory()->create());

        $this->assertValidUlid($dto->UniqueID);
        $this->assertSame(YesNo::No, $dto->businessCustomer);

        $this->assertValidUlid($dto->privacyConsent->UniqueID);
        $this->assertEquals(Enum\PrivacyConsentType::Electronic, $dto->privacyConsent->privacyConsentType);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutUniqueIdentifiers($dto->toArray())
        );
    }

    /** @test */
    public function it_correctly_serialises_verification()
    {
        $dto = VerificationType::fromPerson(Person::factory()->create());

        tap($dto->toArray(), function (array $dto) {
            $this->assertValidUlid($dto['_attributes']['UniqueID']);
            $this->assertSame('No', $dto['BusinessCustomer']);
            $this->assertValidUlid($dto['PrivacyConsent']['_attributes']['UniqueID']);
            $this->assertSame('Electronic', $dto['PrivacyConsent']['PrivacyConsentType']);
        });
    }
}
