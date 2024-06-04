<?php

declare(strict_types=1);

use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Ppsr\Data\ObtainSearchCertificateBodyData;
use App\Equifax\Ppsr\Data\RegistrationNumberBodyData;
use App\Equifax\Ppsr\Data\Responses\SearchResultData;
use App\Equifax\Ppsr\Data\RetrieveSearchCertificateBodyData;
use App\Equifax\Ppsr\Data\SerialNumberBodyData;
use App\Equifax\SaloonRequests\PpsrObtainSearchCertificateRequest;
use App\Equifax\SaloonRequests\PpsrRegistrationNumberRequest;
use App\Equifax\SaloonRequests\PpsrRetrieveSearchCertificateRequest;
use App\Equifax\SaloonRequests\PpsrSerialNumberRequest;
use App\Models\Application\EquifaxReport;
use App\Models\Application\PpsrDetail;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Fakes\Equifax\FakePpsrRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-SaloonRequest');

it('can search by serial number', function () {
    Saloon::fake([
        PpsrSerialNumberRequest::class => MockResponse::fixture('equifax/ppsr-serial-number-response'),
    ]);

    $request = new PpsrSerialNumberRequest(
        SerialNumberBodyData::fromPpsrFormRequest(new FakePpsrRequest([
            'searchTerm' => 'test-serial-number',
        ])),
        EquifaxReport::factory()->create(['id' => '920851622443114496'])
    );

    expect($request->body())
        ->toMatchSnapshot()
        ->and($request->send()->dto())
        ->toBeInstanceOf(SearchResultData::class)
        ->searchNumber->not->toBeEmpty()
        ->searchCertificateFile->not->toBeEmpty()
        ->searchCertificateNumber->not->toBeEmpty();
});

it('can search by registration number', function () {
    Saloon::fake([
        PpsrRegistrationNumberRequest::class => MockResponse::fixture('equifax/ppsr-registration-number-response'),
    ]);

    $request = new PpsrRegistrationNumberRequest(
        RegistrationNumberBodyData::fromPpsrFormRequest(new FakePpsrRequest([
            'searchTerm' => 'test-registration-number',
            'searchMethod' => SearchMethod::RegistrationNumber->value,
        ])),
        EquifaxReport::factory()->create(['id' => '920851623269249024'])
    );

    expect($request->body())
        ->toMatchSnapshot()
        ->and($request->send()->dto())
        ->toBeInstanceOf(SearchResultData::class)
        ->searchNumber->not->toBeEmpty()
        ->searchCertificateFile->not->toBeEmpty()
        ->searchCertificateNumber->not->toBeEmpty();
});

it('can retrieve search certificate', function () {
    Saloon::fake([
        PpsrRetrieveSearchCertificateRequest::class => MockResponse::fixture('equifax/ppsr-retrieve-search-cert-response'),
    ]);

    $ppsr = PpsrDetail::factory()->withEquifaxReport()->create([
        'search_certificate_number' => 'test-search-certificate',
    ])->first();

    $ppsr->equifaxReport->update([
        'id' => '916211498125385728',
    ]);

    $request = new PpsrRetrieveSearchCertificateRequest(
        RetrieveSearchCertificateBodyData::fromPpsrDetailModel($ppsr->refresh()),
        $ppsr->equifaxReport
    );

    expect($request->body())
        ->toMatchSnapshot()
        ->and($response = $request->send()->dto())
        ->toBeInstanceOf(SearchResultData::class)
        ->searchCertificateFile->not->toBeEmpty()
        ->searchCertificateNumber->not->toBeEmpty();
});

it('can obtain search certificate', function () {
    Saloon::fake([
        PpsrObtainSearchCertificateRequest::class => MockResponse::fixture('equifax/ppsr-obtain-search-cert-response'),
    ]);

    $ppsr = PpsrDetail::factory()->withEquifaxReport()->create([
        'search_number' => 'test-search-number',
    ])->first();

    $ppsr->equifaxReport->update([
        'id' => '916211498125385729',
    ]);

    $request = new PpsrObtainSearchCertificateRequest(
        ObtainSearchCertificateBodyData::fromPpsrDetailModel($ppsr->refresh()),
        $ppsr->equifaxReport
    );

    expect($request->body())
        ->toMatchSnapshot()
        ->and($response = $request->send()->dto())
        ->toBeInstanceOf(SearchResultData::class)
        ->searchCertificateFile->not->toBeEmpty()
        ->searchCertificateNumber->not->toBeEmpty();
});

it('ensures it uses the correct credentials', function (
    string $email,
    array $expected,
) {
    $equifaxReport = EquifaxReport::factory()->create();
    $equifaxReport->user->update([
        'email' => $email,
    ]);

    $request = new PpsrSerialNumberRequest(
        SerialNumberBodyData::fromPpsrFormRequest(new FakePpsrRequest([
            'searchTerm' => 'test-serial-number',
        ])),
        $equifaxReport
    );

    expect($request->soapHeaders()['wsse:Security']['wsse:UsernameToken'])
        ->toMatchArray($expected);
})->with([
    'Internal User' => [
        'test@nodifi.com.au',
        [
            'wsse:Username' => 'equifaxInternalUsername',
            'wsse:Password' => 'equifaxInternalPassword',
        ],
    ],
    'External User' => [
        'test@test.com',
        [
            'wsse:Username' => 'equifaxUsername',
            'wsse:Password' => 'equifaxPassword',
        ],
    ],
]);

it('throws error if invalid search term', function () {
    Saloon::fake([
        PpsrSerialNumberRequest::class => MockResponse::fixture('equifax/ppsr-validation-error-response'),
    ]);
    (new PpsrSerialNumberRequest(
        SerialNumberBodyData::fromPpsrFormRequest(new FakePpsrRequest([
            'searchTerm' => 'KP',
            'searchMethod' => SearchMethod::SerialNumber->value,
            'numberType' => SerialNumberType::Vin->value,
        ])),
        EquifaxReport::factory()->create()
    ))->send()->dto();
})->throws(RequestException::class);
