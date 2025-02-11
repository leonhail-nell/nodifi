<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Nodifi\Abr\Data\SearchResult;
use App\Nodifi\Abr\Enums\EntityStatusCode;
use App\Nodifi\Abr\Requests\SearchByName;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Unit\Abr\AbrTestCase;

uses(AbrTestCase::class);

it('can search by abn', function () {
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
        expect($entity->ABN)->toHaveCount(1);
        expect($entity->ABN[0]->identifierValue)->toBe('19619419028');
        expect($entity->ABN[0]->identifierStatus)->toBe(EntityStatusCode::Active);

        expect($entity->mainName)->toHaveCount(1);
        expect($entity->mainName[0]->organisationName)->toBe('NODIFI PTY LTD');
        expect($entity->mainName[0]->score)->toBe(100);
        expect($entity->mainName[0]->isCurrentIndicator)->toBe(YesNo::Yes);

        expect($entity->legalName)->toBeEmpty();
        expect($entity->mainTradingName)->toBeEmpty();
        expect($entity->otherTradingName)->toBeEmpty();
        expect($entity->PBIEName)->toBeEmpty();
        expect($entity->AWEFName)->toBeEmpty();
        expect($entity->businessName)->toBeEmpty();
        expect($entity->dgrFundName)->toBeEmpty();

        expect($entity->mainBusinessPhysicalAddress)->toHaveCount(1);
        expect($entity->mainBusinessPhysicalAddress[0]->isCurrentIndicator)->toBe(YesNo::Yes);
        expect($entity->mainBusinessPhysicalAddress[0]->stateCode)->toBe('SA');
        expect($entity->mainBusinessPhysicalAddress[0]->postcode)->toBe('5037');
    });
});
it('searches for business abn entity', function () {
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
        expect($entity->ABN)->toHaveCount(1);
        expect($entity->ABN[0]->identifierValue)->toBe('83453536834');
        expect($entity->ABN[0]->identifierStatus)->toBe(EntityStatusCode::Active);

        expect($entity->legalName)->toHaveCount(1);
        expect($entity->legalName[0]->fullName)->toBe('MICHAEL RICHARD DYRYNDA');
        expect($entity->legalName[0]->givenName)->toBeNull();
        expect($entity->legalName[0]->otherGivenName)->toBeNull();
        expect($entity->legalName[0]->familyName)->toBeNull();
        expect($entity->legalName[0]->score)->toBe(97);
        expect($entity->legalName[0]->isCurrentIndicator)->toBe(YesNo::Yes);

        expect($entity->mainName)->toBeEmpty();
        expect($entity->mainTradingName)->toBeEmpty();
        expect($entity->otherTradingName)->toBeEmpty();
        expect($entity->PBIEName)->toBeEmpty();
        expect($entity->AWEFName)->toBeEmpty();
        expect($entity->businessName)->toBeEmpty();
        expect($entity->dgrFundName)->toBeEmpty();

        expect($entity->mainBusinessPhysicalAddress)->toHaveCount(1);
        expect($entity->mainBusinessPhysicalAddress[0]->isCurrentIndicator)->toBe(YesNo::Yes);
        expect($entity->mainBusinessPhysicalAddress[0]->stateCode)->toBe('SA');
        expect($entity->mainBusinessPhysicalAddress[0]->postcode)->toBe('5019');
    });
});
