<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\FakeSimpleKycClient;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Report;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationReportsResponse;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class GetAllApplicationReportsTest extends TestCase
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
    public function it_transforms_get_application_reports_responses(): void
    {
        $response = $this->client->getApplicationReports(
            Application::forId('8200-2396-7882-4078')
        );

        $this->assertInstanceOf(GetApplicationReportsResponse::class, $response);
        $this->assertContainsOnlyInstancesOf(Report::class, $response->reports);

        $this->assertTrue($response->response);
        $this->assertSame('OK. report list sucessfully', $response->message);
        $this->assertSame('8200-2396-7882-4078', $response->applicationId);
        $this->assertSame('SKYC-200', $response->responseCode);

        tap($response->reports[0], function (Report $report) {
            $this->assertSame('SKYC_MainReport_PositiveLendingSolutions-Nodifi-61e4a0112d7de_20220117_0946.pdf', $report->name);
            $this->assertSame('22c6201c95171783fab988d70c74a96973362488', $report->hash);
            $this->assertSame('Main Report', $report->documentType);
        });
    }
}
