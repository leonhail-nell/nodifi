<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\FakeSimpleKycClient;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\OperationalStatus;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationStatusResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class GetApplicationStatusTest extends TestCase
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
    public function it_transforms_a_get_application_status_response(): void
    {
        $response = $this->client->getApplicationStatus(
            $application = Application::forId('8200-2396-7882-4078')
        );

        $this->assertInstanceOf(GetApplicationStatusResponse::class, $response);

        $this->assertTrue($response->response);
        $this->assertSame('Application status has been retrieved successfully', $response->message);
        $this->assertSame('complete', $response->applicationStatus);
        $this->assertSame('complete', $response->overallStatus);
        $this->assertSame($application->applicationId, $response->applicationId);
        $this->assertSame('SKYC-200', $response->responseCode);

        $this->assertContainsOnlyInstancesOf(OperationalStatus::class, $response->operationalStatus);

        tap($response->operationalStatus[0], function (OperationalStatus $status) {
            $this->assertSame('DataObject', $status->item);
            $this->assertSame('complete', $status->status);
            $this->assertTrue(Date::parse('16-01-2022 22:45:48')->eq($status->dateTime));
        });
    }
}
