<?php

declare(strict_types=1);

namespace Tests\Unit\Abr;

use App\Enums\YesNo;
use App\Nodifi\Abr\Data\BusinessEntity;
use App\Nodifi\Abr\Enums\EntityStatusCode;
use App\Nodifi\Abr\Requests\SearchByAbn;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;

/**
 * @group Abr
 * @group Abr-Integration
 */
class SearchByAbnTest extends AbrTestCase
{
    /** @test */
    public function it_can_search_by_abn()
    {
        Saloon::fake([
            SearchByAbn::class => MockResponse::fixture('abr/abn-search-85661663681'),
        ]);

        $response = $this->client->searchByAbn('85661663681');

        tap($response->results[0], function (BusinessEntity $entity) {
            $this->assertTrue(Date::parse('2022-08-12')->equalTo($entity->recordLastUpdatedDate));

            $this->assertCount(1, $entity->ABN);
            $this->assertSame('85661663681', $entity->ABN[0]->identifierValue);
            $this->assertSame(YesNo::Yes, $entity->ABN[0]->isCurrentIndicator);
            $this->assertNull($entity->ABN[0]->replacedIdentifierValue);
            $this->assertNull($entity->ABN[0]->replacedFrom);

            $this->assertCount(1, $entity->entityStatus);
            $this->assertSame(EntityStatusCode::Active, $entity->entityStatus[0]->entityStatusCode);
            $this->assertTrue(Date::parse('2022-08-12')->equalTo($entity->entityStatus[0]->effectiveFrom));
            $this->assertNull($entity->entityStatus[0]->effectiveTo);

            $this->assertSame('661663681', $entity->ASICNumber);

            $this->assertSame('PRV', $entity->entityType->entityTypeCode);
            $this->assertSame('Australian Private Company', $entity->entityType->entityDescription);

            $this->assertCount(1, $entity->goodsAndServicesTax);
            $this->assertTrue(Date::parse('2022-08-12')->equalTo($entity->goodsAndServicesTax[0]->effectiveFrom));
            $this->assertNull($entity->goodsAndServicesTax[0]->effectiveTo);

            // Applies only to individuals / sole traders
            $this->assertEmpty($entity->legalName);

            $this->assertCount(1, $entity->mainName);
            $this->assertSame('ELEGANT BRICKWORX PTY LTD', $entity->mainName[0]->organisationName);
            $this->assertTrue(Date::parse('2022-08-12')->equalTo($entity->mainName[0]->effectiveFrom));
            $this->assertNull($entity->mainName[0]->effectiveTo);
            $this->assertNull($entity->mainName[0]->effectiveToBlank);

            $this->assertEmpty($entity->mainTradingName);
            $this->assertEmpty($entity->otherTradingName);

            $this->assertCount(1, $entity->mainBusinessPhysicalAddress);
            $this->assertSame('NSW', $entity->mainBusinessPhysicalAddress[0]->stateCode);
            $this->assertSame('2163', $entity->mainBusinessPhysicalAddress[0]->postcode);
            $this->assertTrue(Date::parse('2022-08-12')->equalTo($entity->mainBusinessPhysicalAddress[0]->effectiveFrom));
            $this->assertNull($entity->mainBusinessPhysicalAddress[0]->effectiveTo);

            $this->assertNull($entity->mainPostalPhysicalAddress);
            $this->assertEmpty($entity->businessName);
            $this->assertEmpty($entity->ACNCRegistration);
        });
    }

    /** @test */
    public function it_searches_for_business_abn_entity()
    {
        Saloon::fake([
            SearchByAbn::class => MockResponse::fixture('abr/abn-search-19619419028'),
        ]);

        $response = $this->client->searchByAbn('19619419028');

        tap($response->results[0], function (BusinessEntity $entity) {
            $this->assertTrue(Date::parse('2023-01-11')->equalTo($entity->recordLastUpdatedDate));

            $this->assertCount(1, $entity->ABN);
            $this->assertSame('19619419028', $entity->ABN[0]->identifierValue);
            $this->assertSame(YesNo::Yes, $entity->ABN[0]->isCurrentIndicator);
            $this->assertNull($entity->ABN[0]->replacedIdentifierValue);
            $this->assertNull($entity->ABN[0]->replacedFrom);

            $this->assertCount(1, $entity->entityStatus);
            $this->assertSame(EntityStatusCode::Active, $entity->entityStatus[0]->entityStatusCode);
            $this->assertTrue(Date::parse('2018-12-18')->equalTo($entity->entityStatus[0]->effectiveFrom));
            $this->assertNull($entity->entityStatus[0]->effectiveTo);

            $this->assertSame('619419028', $entity->ASICNumber);

            $this->assertSame('PRV', $entity->entityType->entityTypeCode);
            $this->assertSame('Australian Private Company', $entity->entityType->entityDescription);

            $this->assertCount(1, $entity->goodsAndServicesTax);
            $this->assertTrue(Date::parse('2019-04-01')->equalTo($entity->goodsAndServicesTax[0]->effectiveFrom));
            $this->assertNull($entity->goodsAndServicesTax[0]->effectiveTo);

            $this->assertEmpty($entity->legalName);

            $this->assertCount(2, $entity->mainName);
            $this->assertSame('NODIFI PTY LTD', $entity->mainName[0]->organisationName);
            $this->assertTrue(Date::parse('2018-12-20')->equalTo($entity->mainName[0]->effectiveFrom));
            $this->assertNull($entity->mainName[0]->effectiveTo);
            $this->assertNull($entity->mainName[0]->effectiveToBlank);

            $this->assertEmpty($entity->mainTradingName);
            $this->assertEmpty($entity->otherTradingName);

            $this->assertCount(2, $entity->mainBusinessPhysicalAddress);
            $this->assertSame('SA', $entity->mainBusinessPhysicalAddress[0]->stateCode);
            $this->assertSame('5037', $entity->mainBusinessPhysicalAddress[0]->postcode);
            $this->assertTrue(Date::parse('2022-12-05')->equalTo($entity->mainBusinessPhysicalAddress[0]->effectiveFrom));
            $this->assertNull($entity->mainBusinessPhysicalAddress[0]->effectiveTo);

            $this->assertNull($entity->mainPostalPhysicalAddress);

            $this->assertCount(2, $entity->businessName);
            $this->assertSame('Nodifi', $entity->businessName[0]->organisationName);
            $this->assertTrue(Date::parse('2023-01-11')->equalTo($entity->businessName[0]->effectiveFrom));
            $this->assertNull($entity->businessName[0]->effectiveTo);
            $this->assertNull($entity->businessName[0]->effectiveToBlank);

            $this->assertEmpty($entity->ACNCRegistration);
        });
    }
}
