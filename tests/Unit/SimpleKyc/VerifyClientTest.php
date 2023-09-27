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
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

/**
 * @group SimpleKyc
 * @group SimpleKyc-Integration
 */
class VerifyClientTest extends TestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::clear();

        $this->client = App::make(Client::class);
    }

    /** @test */
    public function it_can_hit_the_search_endpoint(): void
    {
        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-search-nodifi'), 200),
        ]);

        $response = $this->client->search('Simple KYC');

        $this->assertInstanceOf(SearchApiResponse::class, $response);
    }

    /** @test */
    public function it_can_hit_the_create_application_endpoint(): void
    {
        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-createApplication-punch-drunk-love'), 200),
        ]);

        // This ABN is for the test business entity "Punch Drunk Love PTY LTD".
        $response = $this->client->createApplication('17603167157', '');

        $this->assertInstanceOf(CreateApplicationApiResponse::class, $response);
    }

    /** @test */
    public function it_can_hit_the_create_application_endpoint_for_simple_responses()
    {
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
    }

    /** @test */
    public function it_can_hit_the_get_application_endpoint()
    {
        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-getApplicationData-punch-drunk-love'), 200),
        ]);

        $response = $this->client->getApplicationData('2979-1302-9443-3692');

        $this->assertInstanceOf(GetApplicationDataApiResponse::class, $response);
    }

    /** @test */
    public function it_can_hit_the_get_all_reports_endpoint()
    {
        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-getAllReports-example'), 200),
        ]);

        $response = $this->client->getAllReports('2979-1302-9443-3692');

        $this->assertInstanceOf(GetAllReportsResponse::class, $response);
    }

    /** @test */
    public function it_can_hit_the_get_report_endpoint_for_url()
    {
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
    }

    /** @test */
    public function it_can_hit_the_get_report_endpoint_for_base64()
    {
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
    }

    /**
     * @test
     *
     * @dataProvider itCanTransformGetDataRequestProvider
     */
    public function it_can_transform_create_application_endpoint_dto($fixture): void
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture(sprintf('simplekyc-verify-api-response-createApplication-%s', $fixture)), 200),
        ]);

        $response = $this->client->createApplication('17603167157', '');

        $this->assertInstanceOf(CreateApplicationApiResponse::class, $response);
    }

    /**
     * @test
     *
     * @dataProvider itCanTransformGetDataRequestProvider
     */
    public function it_can_transform_get_application_request(string $fixture): void
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture(sprintf('simplekyc-verify-api-response-getApplicationData-%s', $fixture)), 200),
        ]);

        $response = $this->client->getApplicationData('0000-0000-0000-0000');

        $this->assertInstanceOf(GetApplicationDataApiResponse::class, $response);
    }

    /** @test */
    public function it_can_transform_search_endpoint_dto(): void
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-search-nodifi'), 200),
        ]);

        $response = $this->client->search('Simple KYC');

        $this->assertInstanceOf(SearchApiResponse::class, $response);
    }

    /** @test */
    public function it_handles_invalid_credentials(): void
    {
        $this->expectException(LoginFailedException::class);

        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-credentials'), 200),
        ]);

        $this->client->search('Simple KYC');
    }

    /** @test */
    public function it_handles_invalid_subscription_key(): void
    {
        $this->expectException(LoginFailedException::class);

        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-subscription-key'), 401),
        ]);

        $this->client->search('Simple KYC');
    }

    /** @test */
    public function it_handles_server_errors(): void
    {
        $this->expectException(SimpleKycClientException::class);

        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-error'), 500),
        ]);

        $this->client->search('Simple KYC');
    }

    /** @test */
    public function it_retries_on_unauthorised_response(): void
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-unauthorised'), 401),
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-search-nodifi'), 200),
        ]);

        $response = $this->client->search('Simple KYC');

        $this->assertInstanceOf(SearchApiResponse::class, $response);
    }

    /** @test */
    public function it_handles_invalid_user_credentials(): void
    {
        $this->client->setCredentials(SimpleKyc::make([
            'username' => 'i-dont-work',
            'password' => 'hunter2',
            'subscription-key' => 'the-subscription-key',
        ]));

        $this->assertFalse($this->client->test());
    }

    /** @test */
    public function it_handles_valid_user_credentials(): void
    {
        $this->client->setCredentials(SimpleKyc::default());

        $this->assertTrue($this->client->test());
    }

    public function itCanTransformGetDataRequestProvider(): iterable
    {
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
    }
}
