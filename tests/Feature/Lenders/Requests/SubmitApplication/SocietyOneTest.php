<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\SocietyOne\Requests\SubmitApplicationQuoteRequest;
use App\Lenders\Integrations\SocietyOne\Requests\SubmitApplicationRequest as SocietyOneSubmitApplicationRequest;
use App\Models\Application\Application;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Support\Facades\Storage;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group SubmitApplication
 * @group SubmitApplicationRequests
 */
class SocietyOneTest extends TenantedTestCase
{
    use HasPayloads;
    use MatchesSnapshots;
    use MocksSnowflakes;

    protected function setUp(): void
    {
        $this->travelTo('2022-11-01');

        parent::setUp();

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        Storage::fake();
    }

    /** @test */
    public function it_builds_request_from_application_unsecured(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_business(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
        $application->businesses()->delete();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_primary_business(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
        $application->lenderSubmission->application->primaryBusiness()->delete();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_liabilities(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
        $application->liabilities()->delete();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_previous_address(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

        $application
            ->getPrimaryPerson()
            ->occupancies()
            ->where('occupancy_situation', '<>', 'Current')
            ->delete();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    private function applicationRequestFromApplication(Application $application)
    {
        $request = new SocietyOneSubmitApplicationRequest(
            $application->lenderSubmission,
            'test-quote-id'
        );

        $this->assertMatchesJsonSnapshot($request->body()->all());
    }

    private function applicationQuoteRequestFromApplication(Application $application)
    {
        $request = new SubmitApplicationQuoteRequest(
            $application->lenderSubmission
        );

        $this->assertMatchesJsonSnapshot($request->body()->all());
    }
}
