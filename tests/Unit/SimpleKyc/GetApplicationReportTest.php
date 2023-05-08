<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Enum\ApplicationReportType;
use App\Nodifi\SimpleKyc\FakeSimpleKycClient;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationReportResponse;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class GetApplicationReportTest extends TestCase
{
    protected FakeSimpleKycClient $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->singleton(Client::class, FakeSimpleKycClient::class);

        $this->client = App::make(Client::class);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_transforms_a_get_application_report_response(): void
    {
        $response = $this->client->getApplicationReport(
            $application = Application::forId('8200-2396-7882-4078'),
            '22c6201c95171783fab988d70c74a96973362488',
            ApplicationReportType::url()
        );

        $this->assertInstanceOf(GetApplicationReportResponse::class, $response);

        $this->assertTrue($response->response);
        $this->assertSame('OK. report by hash sucessfully', $response->message);
        $this->assertSame($application->applicationId, $response->applicationId);
        $this->assertSame('SKYC-200', $response->responseCode);
        $this->assertSame('SKYC_MainReport_PositiveLendingSolutions-Nodifi-61e4a0112d7de_20220117_0946.pdf', $response->data->report);
    }
}
