<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\FakeSimpleKycClient;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationsResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class GetApplicationsTest extends TestCase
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
    public function it_transforms_get_applications_responses(): void
    {
        $response = $this->client->getApplications(Date::now()->subDay(), Date::now());

        $this->assertInstanceOf(GetApplicationsResponse::class, $response);
        $this->assertContainsOnlyInstancesOf(Application::class, $response->applications);

        $this->assertTrue($response->response);

        tap($response->applications[0], function (Application $application) {
            $this->assertSame(2309, $application->id);
            $this->assertSame('6499-8347-5311-2218', $application->applicationId);
            $this->assertSame('PGA-NodifiTest-CreateNewApplication-61dcf74141c74', $application->referenceId);
            $this->assertSame('A FINE BALANCE PTY LTD ', $application->organisationName);
            $this->assertSame('12142682513', $application->abn);
            $this->assertSame('142682513', $application->acn);
            $this->assertSame('company', $application->type);
            $this->assertTrue(Date::parse('2022-01-11T03:19:30.000000Z')->eq($application->createdAt));
            $this->assertSame('positivelendingsolutions user', $application->user);
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_handles_no_applications_found(): void
    {
        $response = $this
            ->client
            ->overrideResponse('simplekyc-api-response-getApplications-empty')
            ->getApplications(Date::now());

        $this->assertInstanceOf(GetApplicationsResponse::class, $response);
        $this->assertFalse($response->response);
        $this->assertSame('Application list empty', $response->message);
        $this->assertEmpty($response->applications);
    }
}
