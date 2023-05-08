<?php

namespace Tests\Feature\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\OperationalStatus;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationStatusResponse;
use App\Nodifi\SimpleKyc\SimpleKycError;
use Spatie\Snapshots\MatchesSnapshots;

/**
 * @group SimpleKyc
 */
class ApplicationStatusTest extends SimpleKyc
{
    use MatchesSnapshots;

    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = app(Client::class);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_retrieve_an_application_status(): void
    {
        $response = $this->client->getApplicationStatus(
            Application::forId('3929-1272-4948-3539')
        );

        $this->assertTrue($this->client->isOk());

        $this->assertInstanceOf(GetApplicationStatusResponse::class, $response);
        $this->assertTrue($response->applicationComplete());
        $this->assertTrue($response->overallComplete());
        $this->assertTrue($response->isOk());

        $this->assertNotEmpty($response->operationalStatus);
        $this->assertContainsOnlyInstancesOf(OperationalStatus::class, $response->operationalStatus);

        $this->assertMatchesObjectSnapshot($response);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_handles_a_missing_application(): void
    {
        $this->expectException(SimpleKycClientException::class);
        $this->expectExceptionCode(SimpleKycError::CODE_NOT_FOUND);

        $this->client->getApplicationStatus(
            new Application([
                'id' => '1111-1111-1111-1111',
                'referenceId' => __METHOD__.'-Nodifi',
            ])
        );
    }
}
