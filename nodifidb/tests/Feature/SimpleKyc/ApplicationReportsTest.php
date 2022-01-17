<?php

namespace Tests\Feature\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Report;
use App\Nodifi\SimpleKyc\Resources\Response\ApplicationReportsResponse;
use App\Nodifi\SimpleKyc\SimpleKycError;
use Illuminate\Support\Facades\App;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

class ApplicationReportsTest extends TestCase
{
    use MatchesSnapshots;

    protected Client $client;

    public function setUp(): void
    {
        parent::setUp();

        $this->client = App::make(Client::class);
    }

    /**
     * @test
     * @group SimpleKyc-Integration
     */
    public function it_can_fetch_all_reports_for_an_application()
    {
        $report = $this->client->getAllApplicationReports(
            $application = Application::forId('3929-1272-4948-3539')
        );

        $this->assertTrue($this->client->isOk());

        $this->assertInstanceOf(ApplicationReportsResponse::class, $report);
        $this->assertEquals($application->applicationId, $report->applicationId);
        $this->assertTrue($report->response);
        $this->assertEquals('SKYC-200', $report->responseCode);

        $this->assertNotEmpty($report->reports);
        $this->assertContainsOnlyInstancesOf(Report::class, $report->reports);
    }

    /**
     * @test
     * @group SimpleKyc-Integration
     */
    public function it_handles_a_report_that_does_not_exist()
    {
        $this->expectException(SimpleKycClientException::class);
        $this->expectExceptionCode(SimpleKycError::CODE_NOT_FOUND);

        $this->client->getAllApplicationReports(
            Application::forId('this-app-is-invalid')
        );
    }
}
