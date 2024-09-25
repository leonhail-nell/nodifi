<?php

declare(strict_types=1);

namespace Tests\Unit\Abr;

use App\Enums\YesNo;
use App\Nodifi\Abr\Data\SearchResult;
use App\Nodifi\Abr\Enums\EntityStatusCode;
use App\Nodifi\Abr\Requests\SearchByName;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;

/**
 * @group Abr
 * @group Abr-Integration
 */
class SearchByNameTest extends AbrTestCase
{
    /** @test */
    public function it_can_search_by_abn()
    {
        Saloon::fake([
            SearchByName::class => MockResponse::fixture('abr/name-search-nodifi'),
        ]);

        $response = $this->client->searchByName(
            searchTerm: 'nodifi',
            activeAbn: false,
            state: null,
            postcode: ''
        );

        tap($response->results[0], function (SearchResult $entity) {
            $this->assertCount(1, $entity->ABN);
            $this->assertSame('19619419028', $entity->ABN[0]->identifierValue);
            $this->assertSame(EntityStatusCode::Active, $entity->ABN[0]->identifierStatus);

            $this->assertCount(1, $entity->mainName);
            $this->assertSame('NODIFI PTY LTD', $entity->mainName[0]->organisationName);
            $this->assertSame(100, $entity->mainName[0]->score);
            $this->assertSame(YesNo::Yes, $entity->mainName[0]->isCurrentIndicator);

            $this->assertEmpty($entity->legalName);
            $this->assertEmpty($entity->mainTradingName);
            $this->assertEmpty($entity->otherTradingName);
            $this->assertEmpty($entity->PBIEName);
            $this->assertEmpty($entity->AWEFName);
            $this->assertEmpty($entity->businessName);
            $this->assertEmpty($entity->dgrFundName);

            $this->assertCount(1, $entity->mainBusinessPhysicalAddress);
            $this->assertSame(YesNo::Yes, $entity->mainBusinessPhysicalAddress[0]->isCurrentIndicator);
            $this->assertSame('SA', $entity->mainBusinessPhysicalAddress[0]->stateCode);
            $this->assertSame('5037', $entity->mainBusinessPhysicalAddress[0]->postcode);
        });
    }

    /** @test */
    public function it_searches_for_business_abn_entity()
    {
        Saloon::fake([
            SearchByName::class => MockResponse::fixture('abr/abn-search-dyrynda'),
        ]);

        $response = $this->client->searchByName(
            searchTerm: 'Michael Dyrynda',
            activeAbn: false,
            state: null,
            postcode: ''
        );

        tap($response->results[0], function (SearchResult $entity) {
            $this->assertCount(1, $entity->ABN);
            $this->assertSame('83453536834', $entity->ABN[0]->identifierValue);
            $this->assertSame(EntityStatusCode::Active, $entity->ABN[0]->identifierStatus);

            $this->assertCount(1, $entity->legalName);
            $this->assertSame('MICHAEL RICHARD DYRYNDA', $entity->legalName[0]->fullName);
            $this->assertNull($entity->legalName[0]->givenName);
            $this->assertNull($entity->legalName[0]->otherGivenName);
            $this->assertNull($entity->legalName[0]->familyName);
            $this->assertSame(97, $entity->legalName[0]->score);
            $this->assertSame(YesNo::Yes, $entity->legalName[0]->isCurrentIndicator);

            $this->assertEmpty($entity->mainName);
            $this->assertEmpty($entity->mainTradingName);
            $this->assertEmpty($entity->otherTradingName);
            $this->assertEmpty($entity->PBIEName);
            $this->assertEmpty($entity->AWEFName);
            $this->assertEmpty($entity->businessName);
            $this->assertEmpty($entity->dgrFundName);

            $this->assertCount(1, $entity->mainBusinessPhysicalAddress);
            $this->assertSame(YesNo::Yes, $entity->mainBusinessPhysicalAddress[0]->isCurrentIndicator);
            $this->assertSame('SA', $entity->mainBusinessPhysicalAddress[0]->stateCode);
            $this->assertSame('5019', $entity->mainBusinessPhysicalAddress[0]->postcode);
        });
    }
}
