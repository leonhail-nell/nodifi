<?php

declare(strict_types=1);

use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Ppsr\Data\ObtainSearchCertificateBodyData;
use App\Equifax\Ppsr\Data\RegistrationNumberBodyData;
use App\Equifax\Ppsr\Data\Responses\SearchResultData;
use App\Equifax\Ppsr\Data\RetrieveSearchCertificateBodyData;
use App\Equifax\Ppsr\Data\SerialNumberBodyData;
use App\Equifax\SaloonRequests\PpsrSoapRequest;
use App\Models\Application\EquifaxReport;
use App\Models\Application\PpsrDetail;
use App\User;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-SaloonRequest');

it('can search by serial number', function () {
    Saloon::fake([
        PpsrSoapRequest::class => MockResponse::fixture('equifax/ppsr-serial-number-response'),
    ]);

    $report = EquifaxReport::factory()
        ->for($user = User::factory()->withDefaultGroup()->create())
        ->for($user->defaultGroup)
        ->create([
            'id' => 920851622443114496,
            'form_request' => [
                'searchTerm' => 'test-serial-number',
                'numberType' => SerialNumberType::MotorVehicleManufacturersNumber->value,
                'searchMethod' => SearchMethod::SerialNumber->value,
                'collateralClass' => CollateralClass::MotorVehicle->value,
                'validateVIN' => false,
            ],
        ]);

    $request = new PpsrSoapRequest(
        SerialNumberBodyData::fromEquifaxReport($report),
        $report->id,
        $user
    );

    expect($request->body())
        ->toMatchSnapshot();

    expect($request->send()->dto())
        ->toBeInstanceOf(SearchResultData::class)
        ->searchNumber->not->toBeEmpty()
        ->searchCertificateFile->not->toBeEmpty()
        ->searchCertificateNumber->not->toBeEmpty();
});

it('can search by registration number', function () {
    Saloon::fake([
        PpsrSoapRequest::class => MockResponse::fixture('equifax/ppsr-registration-number-response'),
    ]);

    $report = EquifaxReport::factory()
        ->for($user = User::factory()->withDefaultGroup()->create())
        ->for($user->defaultGroup)
        ->create([
            'id' => 920851623269249024,
            'form_request' => [
                'searchTerm' => 'test-registration-number',
                'searchMethod' => SearchMethod::RegistrationNumber->value,
            ],
        ]);

    $request = new PpsrSoapRequest(
        RegistrationNumberBodyData::fromEquifaxReport($report),
        $report->id,
        $user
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
        PpsrSoapRequest::class => MockResponse::fixture('equifax/ppsr-retrieve-search-cert-response'),
    ]);

    $ppsr = PpsrDetail::factory()->withEquifaxReport()->create([
        'search_certificate_number' => 'test-search-certificate',
    ])->first();

    $ppsr->equifaxReport->update([
        'id' => '916211498125385728',
    ]);

    $request = new PpsrSoapRequest(
        RetrieveSearchCertificateBodyData::fromPpsrDetailModel($ppsr->refresh()),
        $ppsr->equifaxReport->id,
        $ppsr->equifaxReport->user
    );

    expect($request->body())
        ->toMatchSnapshot()
        ->and($request->send()->dto())
        ->toBeInstanceOf(SearchResultData::class)
        ->searchCertificateFile->not->toBeEmpty()
        ->searchCertificateNumber->not->toBeEmpty();
});

it('can obtain search certificate', function () {
    Saloon::fake([
        PpsrSoapRequest::class => MockResponse::fixture('equifax/ppsr-obtain-search-cert-response'),
    ]);

    $ppsr = PpsrDetail::factory()->withEquifaxReport()->create([
        'search_number' => 'test-search-number',
    ])->first();

    $ppsr->equifaxReport->update([
        'id' => '916211498125385729',
    ]);

    $request = new PpsrSoapRequest(
        ObtainSearchCertificateBodyData::fromPpsrDetailModel($ppsr->refresh()),
        $ppsr->equifaxReport->id,
        $ppsr->equifaxReport->user
    );

    expect($request->body())
        ->toMatchSnapshot()
        ->and($response = $request->send()->dto())
        ->toBeInstanceOf(SearchResultData::class)
        ->searchCertificateFile->not->toBeEmpty()
        ->searchCertificateNumber->not->toBeEmpty();
});

it('ensures it uses the correct credentials', function (
    User $user,
    array $expected,
) {
    $report = EquifaxReport::factory()
        ->for($user)
        ->for($user->defaultGroup)
        ->create([
            'id' => 123,
            'form_request' => [
                'searchTerm' => 'test-serial-number',
                'numberType' => SerialNumberType::MotorVehicleManufacturersNumber->value,
                'searchMethod' => SearchMethod::SerialNumber->value,
                'collateralClass' => CollateralClass::MotorVehicle->value,
                'validateVIN' => false,
            ],
        ]);

    $request = new PpsrSoapRequest(
        SerialNumberBodyData::fromEquifaxReport($report),
        $report->id,
        $user
    );

    expect($request->soapHeaders()['wsse:Security']['wsse:UsernameToken'])
        ->toMatchArray($expected);
})->with([
    'Internal User' => [
        fn () => $this->resolveActor('group_app_manager'),
        [
            'wsse:Username' => 'equifaxInternalUsername',
            'wsse:Password' => 'equifaxInternalPassword',
        ],
    ],
    'External User' => [
        fn () => User::factory()->withDefaultGroup()->create(),
        [
            'wsse:Username' => 'equifaxUsername',
            'wsse:Password' => 'equifaxPassword',
        ],
    ],
]);

it('throws error if invalid search term', function () {
    Saloon::fake([
        PpsrSoapRequest::class => MockResponse::fixture('equifax/ppsr-validation-error-response'),
    ]);

    $report = EquifaxReport::factory()
        ->for($user = $this->resolveActor('group_app_manager'))
        ->for($user->defaultGroup)
        ->create([
            'id' => 123,
            'form_request' => [
                'searchTerm' => 'KP',
                'searchMethod' => SearchMethod::SerialNumber->value,
                'numberType' => SerialNumberType::Vin->value,
                'collateralClass' => CollateralClass::MotorVehicle->value,
                'validateVIN' => false,
            ],
        ]);

    new PpsrSoapRequest(
        SerialNumberBodyData::fromEquifaxReport($report),
        $report->id,
        $user
    )->send()->dto();
})->throws(RequestException::class);
