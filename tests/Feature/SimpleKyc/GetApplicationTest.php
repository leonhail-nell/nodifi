<?php

namespace Tests\Feature\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\SimpleKycError;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;
use Spatie\Snapshots\MatchesSnapshots;

/**
 * @group SimpleKyc
 */
class GetApplicationTest extends SimpleKyc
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
    public function it_can_fetch_an_existing_application(): void
    {
        $response = $this->client->getApplication(
            Application::forId('3929-1272-4948-3539')
        );

        $this->assertTrue($this->client->isOk());
        $this->assertEquals('done', data_get($response, 'status'));
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_handles_a_missing_application(): void
    {
        $this->expectException(SimpleKycClientException::class);
        $this->expectExceptionCode(SimpleKycError::CODE_BAD_REQUEST);

        $this->client->getApplication(
            Application::forId('1111-1111-1111-1111')
        );
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_fetch_all_applications_created_between_two_dates(): void
    {
        Carbon::setTestNow('2022-01-13');

        // This application was already created
        $applicationId = '1466-6978-9524-7798';
        $referenceId = 'PositiveLendingSolutions-Nodifi-61dfb91cac870';

        $response = $this->client->getApplications(Date::now(), Date::now());

        $this->assertTrue($this->client->isOk());
        $this->assertFalse($this->client->hasClientError());

        $this->assertTrue(
            Collection::make($response->applications)
                ->where('applicationId', $applicationId)
                ->where('referenceId', $referenceId)
                ->isNotEmpty()
        );
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_ommit_the_created_to_argument(): void
    {
        Carbon::setTestNow('2022-01-13');

        // This application was already created
        $applicationId = '8964-3913-8956-8409';
        $referenceId = 'PositiveLendingSolutions-Nodifi-61dfb8d0c5c47';

        $response = $this->client->getApplications(Date::now());
        $this->assertTrue($this->client->isOk());

        $this->assertTrue(
            Collection::make($response->applications)
                ->where('applicationId', $applicationId)
                ->where('referenceId', $referenceId)
                ->isNotEmpty()
        );
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_get_application_data(): void
    {
        $response = $this->client->getApplicationData(
            Application::forId('8964-3913-8956-8409')
        );

        $this->assertTrue($this->client->isOk());
        $this->assertEquals('8964-3913-8956-8409', data_get($response, 'applicationId'));
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_handles_a_missing_application_when_fetching_application_data(): void
    {
        $this->expectException(SimpleKycClientException::class);
        $this->expectExceptionCode(SimpleKycError::CODE_NOT_FOUND);

        $this->client->getApplicationData(
            Application::forId('1111-1111-1111-1111')
        );
    }
}
