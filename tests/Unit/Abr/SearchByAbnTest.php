<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Nodifi\Abr\Data\BusinessEntity;
use App\Nodifi\Abr\Enums\EntityStatusCode;
use App\Nodifi\Abr\Requests\SearchByAbn;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Unit\Abr\AbrTestCase;

uses(AbrTestCase::class);

it('can search by abn', function () {
    Saloon::fake([
        SearchByAbn::class => MockResponse::fixture('abr/abn-search-85661663681'),
    ]);

    $response = $this->client->searchByAbn('85661663681');

    tap($response->results[0], function (BusinessEntity $entity) {
        expect(Date::parse('2022-08-12')->equalTo($entity->recordLastUpdatedDate))->toBeTrue();

        expect($entity->ABN)->toHaveCount(1);
        expect($entity->ABN[0]->identifierValue)->toBe('85661663681');
        expect($entity->ABN[0]->isCurrentIndicator)->toBe(YesNo::Yes);
        expect($entity->ABN[0]->replacedIdentifierValue)->toBeNull();
        expect($entity->ABN[0]->replacedFrom)->toBeNull();

        expect($entity->entityStatus)->toHaveCount(1);
        expect($entity->entityStatus[0]->entityStatusCode)->toBe(EntityStatusCode::Active);
        expect(Date::parse('2022-08-12')->equalTo($entity->entityStatus[0]->effectiveFrom))->toBeTrue();
        expect($entity->entityStatus[0]->effectiveTo)->toBeNull();

        expect($entity->ASICNumber)->toBe('661663681');

        expect($entity->entityType->entityTypeCode)->toBe('PRV');
        expect($entity->entityType->entityDescription)->toBe('Australian Private Company');

        expect($entity->goodsAndServicesTax)->toHaveCount(1);
        expect(Date::parse('2022-08-12')->equalTo($entity->goodsAndServicesTax[0]->effectiveFrom))->toBeTrue();
        expect($entity->goodsAndServicesTax[0]->effectiveTo)->toBeNull();

        // Applies only to individuals / sole traders
        expect($entity->legalName)->toBeEmpty();

        expect($entity->mainName)->toHaveCount(1);
        expect($entity->mainName[0]->organisationName)->toBe('ELEGANT BRICKWORX PTY LTD');
        expect(Date::parse('2022-08-12')->equalTo($entity->mainName[0]->effectiveFrom))->toBeTrue();
        expect($entity->mainName[0]->effectiveTo)->toBeNull();
        expect($entity->mainName[0]->effectiveToBlank)->toBeNull();

        expect($entity->mainTradingName)->toBeEmpty();
        expect($entity->otherTradingName)->toBeEmpty();

        expect($entity->mainBusinessPhysicalAddress)->toHaveCount(1);
        expect($entity->mainBusinessPhysicalAddress[0]->stateCode)->toBe('NSW');
        expect($entity->mainBusinessPhysicalAddress[0]->postcode)->toBe('2163');
        expect(Date::parse('2022-08-12')->equalTo($entity->mainBusinessPhysicalAddress[0]->effectiveFrom))->toBeTrue();
        expect($entity->mainBusinessPhysicalAddress[0]->effectiveTo)->toBeNull();

        expect($entity->mainPostalPhysicalAddress)->toBeNull();
        expect($entity->businessName)->toBeEmpty();
        expect($entity->ACNCRegistration)->toBeEmpty();
    });
});

it('searches for business abn entity', function () {
    Saloon::fake([
        SearchByAbn::class => MockResponse::fixture('abr/abn-search-19619419028'),
    ]);

    $response = $this->client->searchByAbn('19619419028');

    tap($response->results[0], function (BusinessEntity $entity) {
        expect(Date::parse('2023-01-11')->equalTo($entity->recordLastUpdatedDate))->toBeTrue();

        expect($entity->ABN)->toHaveCount(1);
        expect($entity->ABN[0]->identifierValue)->toBe('19619419028');
        expect($entity->ABN[0]->isCurrentIndicator)->toBe(YesNo::Yes);
        expect($entity->ABN[0]->replacedIdentifierValue)->toBeNull();
        expect($entity->ABN[0]->replacedFrom)->toBeNull();

        expect($entity->entityStatus)->toHaveCount(1);
        expect($entity->entityStatus[0]->entityStatusCode)->toBe(EntityStatusCode::Active);
        expect(Date::parse('2018-12-18')->equalTo($entity->entityStatus[0]->effectiveFrom))->toBeTrue();
        expect($entity->entityStatus[0]->effectiveTo)->toBeNull();

        expect($entity->ASICNumber)->toBe('619419028');

        expect($entity->entityType->entityTypeCode)->toBe('PRV');
        expect($entity->entityType->entityDescription)->toBe('Australian Private Company');

        expect($entity->goodsAndServicesTax)->toHaveCount(1);
        expect(Date::parse('2019-04-01')->equalTo($entity->goodsAndServicesTax[0]->effectiveFrom))->toBeTrue();
        expect($entity->goodsAndServicesTax[0]->effectiveTo)->toBeNull();

        expect($entity->legalName)->toBeEmpty();

        expect($entity->mainName)->toHaveCount(2);
        expect($entity->mainName[0]->organisationName)->toBe('NODIFI PTY LTD');
        expect(Date::parse('2018-12-20')->equalTo($entity->mainName[0]->effectiveFrom))->toBeTrue();
        expect($entity->mainName[0]->effectiveTo)->toBeNull();
        expect($entity->mainName[0]->effectiveToBlank)->toBeNull();

        expect($entity->mainTradingName)->toBeEmpty();
        expect($entity->otherTradingName)->toBeEmpty();

        expect($entity->mainBusinessPhysicalAddress)->toHaveCount(2);
        expect($entity->mainBusinessPhysicalAddress[0]->stateCode)->toBe('SA');
        expect($entity->mainBusinessPhysicalAddress[0]->postcode)->toBe('5037');
        expect(Date::parse('2022-12-05')->equalTo($entity->mainBusinessPhysicalAddress[0]->effectiveFrom))->toBeTrue();
        expect($entity->mainBusinessPhysicalAddress[0]->effectiveTo)->toBeNull();

        expect($entity->mainPostalPhysicalAddress)->toBeNull();

        expect($entity->businessName)->toHaveCount(2);
        expect($entity->businessName[0]->organisationName)->toBe('Nodifi');
        expect(Date::parse('2023-01-11')->equalTo($entity->businessName[0]->effectiveFrom))->toBeTrue();
        expect($entity->businessName[0]->effectiveTo)->toBeNull();
        expect($entity->businessName[0]->effectiveToBlank)->toBeNull();

        expect($entity->ACNCRegistration)->toBeEmpty();
    });
});
