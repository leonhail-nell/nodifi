<?php

namespace Tests\Feature\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Enum\ApplicationReportType;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Report;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationReportResponse;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationReportsResponse;
use App\Nodifi\SimpleKyc\SimpleKycError;
use Illuminate\Support\Facades\App;
use Spatie\Snapshots\MatchesSnapshots;

/**
 * @group SimpleKyc
 */
class ApplicationReportsTest extends SimpleKyc
{
    use MatchesSnapshots;

    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = App::make(Client::class);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_fetch_all_reports_for_an_application(): void
    {
        $report = $this->client->getApplicationReports(
            $application = Application::forId('3929-1272-4948-3539')
        );

        $this->assertTrue($this->client->isOk());

        $this->assertInstanceOf(GetApplicationReportsResponse::class, $report);
        $this->assertEquals($application->applicationId, $report->applicationId);
        $this->assertTrue($report->response);
        $this->assertEquals('SKYC-200', $report->responseCode);

        $this->assertNotEmpty($report->reports);
        $this->assertContainsOnlyInstancesOf(Report::class, $report->reports);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_handles_fetching_a_report_for_an_application_that_does_not_exist(): void
    {
        $this->expectException(SimpleKycClientException::class);
        $this->expectExceptionCode(SimpleKycError::CODE_NOT_FOUND);

        $this->client->getApplicationReports(
            Application::forId('this-app-is-invalid')
        );

        $this->assertTrue($this->client->notFound());
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_fetch_an_individual_application_report(): void
    {
        $response = $this->client->getApplicationReport(
            $application = Application::forId('3929-1272-4948-3539'),
            '10293c121e7d627da34c8f4fac82cd9570d6cfc0',
            ApplicationReportType::url()
        );

        $this->assertTrue($this->client->isOk());

        $this->assertInstanceOf(GetApplicationReportResponse::class, $response);

        $this->assertTrue($response->response);
        $this->assertSame($application->applicationId, $response->applicationId);
        $this->assertSame('SKYC-200', $response->responseCode);
        $this->assertSame('SKYC_MainReport_PGA-NodifiTest-CreateNewApplication-61dcf799574b2_20220111_1421.pdf', $response->data->report);
    }
}
