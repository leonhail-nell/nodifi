<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Equifax\Enums\OrganisationSearchMethod;
use App\Equifax\OrganisationIdentification\Data\AsicReport;
use App\Equifax\OrganisationIdentification\Data\AustralianBusinessRegisterReport;
use App\Equifax\OrganisationIdentification\Data\OrganisationResult;
use App\Equifax\OrganisationIdentification\Enums\AsicJurisdiction;
use App\Equifax\OrganisationIdentification\Enums\AsicStatus;
use App\Equifax\OrganisationIdentification\Enums\AsicType;
use App\Equifax\OrganisationIdentification\Enums\BusinessRegisterStatus;
use App\Equifax\OrganisationIdentification\Enums\OrganisationNumberType;
use App\Equifax\OrganisationIdentification\Enums\OrganisationType;
use App\Equifax\OrganisationIdentification\SaloonRequests\OrganisationIdentificationRequest;
use Illuminate\Http\Response as HttpResponse;
use Saloon\Exceptions\Request\Statuses\InternalServerErrorException;
use Saloon\Exceptions\Request\Statuses\UnauthorizedException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-SaloonRequest');

it('handles invalid request credentials and logs the error', function () {
    Saloon::fake([
        OrganisationIdentificationRequest::class => MockResponse::fixture('equifax/organisation-identification/invalid-credentials-response'),
    ]);

    withoutExceptionHandling();

    OrganisationIdentificationRequest::make(
        searchMethod: OrganisationSearchMethod::EntityName,
        keyword: 'computer',
    )->send();
})->throws(UnauthorizedException::class);

it('can search for a collection of organisations by name', function () {
    Saloon::fake([
        OrganisationIdentificationRequest::class => MockResponse::fixture('equifax/organisation-identification/response'),
    ]);

    $response = OrganisationIdentificationRequest::make(
        searchMethod: OrganisationSearchMethod::EntityName,
        keyword: 'computer',
    )->send()->dto();

    expect($response)
        ->httpStatusCode->toBe(HttpResponse::HTTP_OK)
        ->organisations
        ->toHaveCount(15)
        ->organisations
        ->first()
        ->toBeInstanceOf(OrganisationResult::class);
});

it('retrieve a full organisation breakdown via ABN', function () {
    Saloon::fake([
        OrganisationIdentificationRequest::class => MockResponse::fixture('equifax/organisation-identification/abn-search-response'),
    ]);

    $response = OrganisationIdentificationRequest::make(
        searchMethod: OrganisationSearchMethod::Abn,
        keyword: '40600819001',
    )->send()->dto();

    expect($response)
        ->httpStatusCode->toBe(HttpResponse::HTTP_OK)
        ->organisations
        ->toHaveCount(1)
        ->and($organisation = $response->organisations->first())
        ->toBeInstanceOf(OrganisationResult::class)
        ->entityName->toBe('BALL BLUE BUTTE COFFEE BUR OAK PTY LTD')
        ->organisationType->toBe(OrganisationType::LimitedLiability)
        ->abn->toBe('40600819001')
        ->organisationNumberType->toBe(OrganisationNumberType::AustralianCompanyNumber)
        ->organisationNumber->toBe('600819001')
        ->state->toBeNull()
        ->and($organisation->australianBusinessRegisterReport)
        ->toBeInstanceOf(AustralianBusinessRegisterReport::class)
        ->tradingName->toBeNull()
        ->asicNumber->toBe('600819001')
        ->asicNumberType->toBe('undetermined')
        ->abn->toBe('40600819001')
        ->abnStatus->toBe(BusinessRegisterStatus::Active)
        ->abnStatusFromDate->toBeInstanceOf(DateTimeImmutable::class)
        ->entityTypeInd->toBe('PUB')
        ->entityTypeText->toBe('Australian Public Company')
        ->individualName->toBeNull()
        ->nonIndividualName->toBeNull()
        ->businessAddressState->toBe(AuState::NSW)
        ->businessAddressPostcode->toBe('2560')
        ->gstStatus->toBe(BusinessRegisterStatus::Active)
        ->gstStatusFromDate->toBeInstanceOf(DateTimeImmutable::class)
        ->and($organisation->asicReport)
        ->name->toBe('BALL BLUE BUTTE COFFEE BUR OAK PTY LTD')
        ->abn->toBe('40600819001')
        ->organisationNumber->toBe('600819001')
        ->organisationNumberType->toBe(OrganisationNumberType::AustralianCompanyNumber)
        ->businessRegistrationNumber->toBeNull()
        ->interestNumber->toBeNull()
        ->undertakingName->toBeNull()
        ->type->toBe(AsicType::APTY)
        ->status->toBe(AsicStatus::EXAD)
        ->jurisdiction->toBe(AsicJurisdiction::ASIC)
        ->locality->toBeNull()
        ->state->toBe(AuState::NSW)
        ->postcode->toBe('2560');
});

it('retrieve a full organisation breakdown via ACN', function () {
    Saloon::fake([
        OrganisationIdentificationRequest::class => MockResponse::fixture('equifax/organisation-identification/acn-search-response'),
    ]);

    $response = OrganisationIdentificationRequest::make(
        searchMethod: OrganisationSearchMethod::Acn,
        keyword: '600818899',
    )->send()->dto();

    expect($response->organisations)
        ->toHaveCount(1)
        ->and($organisation = $response->organisations->first())
        ->toBeInstanceOf(OrganisationResult::class)
        ->entityName->toBe('CELADON BLUE HARBOR ELECTRIC BLUE LEMON LTD')
        ->organisationType->toBe(OrganisationType::LimitedLiability)
        ->abn->toBe('73600818899')
        ->organisationNumberType->toBe(OrganisationNumberType::AustralianCompanyNumber)
        ->organisationNumber->toBe('600818899')
        ->state->toBe(AuState::NSW)
        ->and($organisation->australianBusinessRegisterReport)
        ->toBeInstanceOf(AustralianBusinessRegisterReport::class)
        ->tradingName->toBeNull()
        ->asicNumber->toBe('600818899')
        ->asicNumberType->toBe('undetermined')
        ->abn->toBe('73600818899')
        ->abnStatus->toBe(BusinessRegisterStatus::Active)
        ->abnStatusFromDate->toBeInstanceOf(DateTimeImmutable::class)
        ->entityTypeInd->toBe('PRV')
        ->entityTypeText->toBe('Australian Private Company')
        ->individualName->toBeNull()
        ->nonIndividualName->toBeNull()
        ->businessAddressState->toBe(AuState::NSW)
        ->businessAddressPostcode->toBe('2444')
        ->gstStatus->toBe(BusinessRegisterStatus::Active)
        ->gstStatusFromDate->toBeInstanceOf(DateTimeImmutable::class)
        ->and($organisation->asicReport)
        ->toBeInstanceOf(AsicReport::class)
        ->and($asicReport = $organisation->asicReport)
        ->name->toBe('CELADON BLUE HARBOR ELECTRIC BLUE LEMON LTD')
        ->abn->toBe('73600818899')
        ->organisationNumber->toBe('600818899')
        ->organisationNumberType->toBe(OrganisationNumberType::AustralianCompanyNumber)
        ->businessRegistrationNumber->toBeNull()
        ->interestNumber->toBeNull()
        ->undertakingName->toBeNull()
        ->type->toBe(AsicType::APUB)
        ->status->toBe(AsicStatus::EXAD)
        ->jurisdiction->toBe(AsicJurisdiction::ASIC)
        ->locality->toBeNull()
        ->state->toBe(AuState::NSW)
        ->postcode->toBe('2444');
});

it('handles an ACN sent as an Entity Name', function () {
    Saloon::fake([
        OrganisationIdentificationRequest::class => MockResponse::fixture('equifax/organisation-identification/invalid-entity-name-search-response'),
    ]);

    $response = OrganisationIdentificationRequest::make(
        searchMethod: OrganisationSearchMethod::EntityName,
        keyword: '600818899',
    )->send()->dto();

    expect($response)
        ->httpStatusCode->toBe(HttpResponse::HTTP_OK)
        ->organisations->toBeEmpty();
});

it('handles a 500 response appropriately from the API', function () {
    Saloon::fake([
        OrganisationIdentificationRequest::class => MockResponse::fixture('equifax/organisation-identification/500-response'),
    ]);
    withoutExceptionHandling();

    OrganisationIdentificationRequest::make(
        searchMethod: OrganisationSearchMethod::EntityName,
        keyword: '600818899',
    )->send();
})->throws(InternalServerErrorException::class);

it('handles a 200 response which has no xml body from the API', function () {
    Saloon::fake([
        OrganisationIdentificationRequest::class => MockResponse::fixture('equifax/organisation-identification/200-missing-body-response'),
    ]);
    withoutExceptionHandling();

    OrganisationIdentificationRequest::make(
        searchMethod: OrganisationSearchMethod::Abn,
        keyword: '600818899',
    )->send();
})->throws(InternalServerErrorException::class);
