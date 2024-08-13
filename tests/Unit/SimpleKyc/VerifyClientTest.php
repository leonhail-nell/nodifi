<?php

declare(strict_types=1);

namespace Tests\Unit\SimpleKyc;

use App\Lenders\Integrations\SimpleKyc\Credentials\SimpleKyc;
use App\Nodifi\Enum\Kyc\SimpleKyc\ApplicationResponseType;
use App\Nodifi\Enum\Kyc\SimpleKyc\ReportType;
use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use App\Nodifi\SimpleKyc\Verify\Resources\CreateApplicationApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\GetAllReportsResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\GetApplicationDataApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\GetReportResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\SearchApiResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(
    TestCase::class,
    HasPayloads::class,
)->group('SimpleKyc', 'SimpleKyc-Integration');

beforeEach(function () {
    Cache::clear();

    $this->client = App::make(Client::class);
});

it('can hit the search endpoint', function () {
    Saloon::fake([
        MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        MockResponse::make($this->fixture('simplekyc-verify-api-response-search-nodifi'), 200),
    ]);

    $response = $this->client->search('Simple KYC');

    $this->assertInstanceOf(SearchApiResponse::class, $response);
});

it('can hit the create application endpoint', function () {
    Saloon::fake([
        MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        MockResponse::make($this->fixture('simplekyc-verify-api-response-createApplication-punch-drunk-love'), 200),
    ]);

    // This ABN is for the test business entity "Punch Drunk Love PTY LTD".
    $response = $this->client->createApplication('17603167157', '');

    $this->assertInstanceOf(CreateApplicationApiResponse::class, $response);
});

it('can hit the create application endpoint for simple responses', function () {
    Saloon::fake([
        MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        MockResponse::make($this->fixture('simplekyc-verify-api-response-createApplication-simple-punch-drunk-love'), 200),
    ]);

    // This ABN is for the test business entity "Punch Drunk Love PTY LTD".
    $response = $this->client->createApplication('17603167157', '', ApplicationResponseType::Simple);

    $this->assertInstanceOf(CreateApplicationApiResponse::class, $response);

    // These fields won't be returned for a simple lookup
    $this->assertNull($response->data->businessOverview);
    $this->assertNull($response->data->persons);
    $this->assertNull($response->data->nonPersons);
    $this->assertNull($response->data->flagsToInvestigate);
});

it('can hit the get application endpoint', function () {
    Saloon::fake([
        MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        MockResponse::make($this->fixture('simplekyc-verify-api-response-getApplicationData-punch-drunk-love'), 200),
    ]);

    $response = $this->client->getApplicationData('2979-1302-9443-3692');

    $this->assertInstanceOf(GetApplicationDataApiResponse::class, $response);
});

it('can hit the get all reports endpoint', function () {
    Saloon::fake([
        MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        MockResponse::make($this->fixture('simplekyc-verify-api-response-getAllReports-example'), 200),
    ]);

    $response = $this->client->getAllReports('2979-1302-9443-3692');

    $this->assertInstanceOf(GetAllReportsResponse::class, $response);
});

it('can hit the get report endpoint for url', function () {
    Saloon::fake([
        MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        MockResponse::make($this->fixture('simplekyc-verify-api-response-getReport-with-url'), 200),
    ]);

    $response = $this->client->getReport(
        '2979-1302-9443-3692',
        '707b6ece6bdb2d4c63fbf451059dab43c44f5f05',
        ReportType::Url,
    );

    $this->assertInstanceOf(GetReportResponse::class, $response);
    $this->assertTrue(filter_var($response->file, FILTER_VALIDATE_URL) !== false);
});

it('can hit the get report endpoint for base64', function () {
    Saloon::fake([
        MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        MockResponse::make($this->fixture('simplekyc-verify-api-response-getReport-example'), 200),
    ]);

    $response = $this->client->getReport(
        '2979-1302-9443-3692',
        '707b6ece6bdb2d4c63fbf451059dab43c44f5f05',
        ReportType::Base64,
    );

    $this->assertInstanceOf(GetReportResponse::class, $response);
    $this->assertTrue(filter_var($response->file, FILTER_VALIDATE_URL) === false);
});

it('can transform create application endpoint dto', function ($fixture) {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture(sprintf('simplekyc-verify-api-response-createApplication-%s', $fixture)), 200),
    ]);

    $response = $this->client->createApplication('17603167157', '');

    $this->assertInstanceOf(CreateApplicationApiResponse::class, $response);
})->with('itCanTransformGetDataRequestProvider');

it('can transform get application request', function (string $fixture) {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture(sprintf('simplekyc-verify-api-response-getApplicationData-%s', $fixture)), 200),
    ]);

    $response = $this->client->getApplicationData('0000-0000-0000-0000');

    $this->assertInstanceOf(GetApplicationDataApiResponse::class, $response);
})->with('itCanTransformGetDataRequestProvider');

it('can transform search endpoint dto', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-search-nodifi'), 200),
    ]);

    $response = $this->client->search('Simple KYC');

    $this->assertInstanceOf(SearchApiResponse::class, $response);
});

it('handles invalid credentials', function () {
    $this->expectException(LoginFailedException::class);

    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-credentials'), 200),
    ]);

    $this->client->search('Simple KYC');
});

it('handles invalid subscription key', function () {
    $this->expectException(LoginFailedException::class);

    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-subscription-key'), 401),
    ]);

    $this->client->search('Simple KYC');
});

it('handles server errors', function () {
    $this->expectException(SimpleKycClientException::class);

    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-error'), 500),
    ]);

    $this->client->search('Simple KYC');
});

it('retries on unauthorised response', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-unauthorised'), 401),
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-search-nodifi'), 200),
    ]);

    $response = $this->client->search('Simple KYC');

    $this->assertInstanceOf(SearchApiResponse::class, $response);
});

it('handles invalid user credentials', function () {
    Saloon::fake([
        '*' => MockResponse::fixture('handles-invalid-skyc-credentials'),
    ]);

    $this->client->setCredentials(SimpleKyc::make([
        'username' => 'i-dont-work',
        'password' => 'hunter2',
        'subscription-key' => 'the-subscription-key',
    ]));

    $this->assertFalse($this->client->test());
});

it('handles valid user credentials', function () {
    Saloon::fake([
        '*' => MockResponse::fixture('handles-valid-skyc-credentials'),
    ]);

    $this->client->setCredentials(SimpleKyc::default());

    $this->assertTrue($this->client->test());
});

dataset('itCanTransformGetDataRequestProvider', function () {
    yield 'Example from Docs' => ['example'];

    yield 'Punch Drunk Love (Private Company)' => ['punch-drunk-love'];

    yield 'A Fine Balance (Private Company)' => ['a-fine-balance'];

    yield 'American Express (Private Company)' => ['american-express'];

    yield 'Artay (Private Company)' => ['artay'];

    yield 'Illion Risk Solutions (Huge Private Company)' => ['illion-risk-solutions'];

    yield 'AK Attenborough (Partnership)' => ['ak-attenborough'];

    yield 'Australian Federation of Business... (Registered Body)' => ['australian-federation-of-business'];

    yield 'Department of Justice (Trust)' => ['department-of-justice'];

    yield 'Department of Defence (Government Body)' => ['dod'];

    yield 'Heartbeat Centre (Charity)' => ['heartbeat-center'];

    yield 'Rosa Veritas (Not for Profit Charity)' => ['rosa-veritas'];
});
