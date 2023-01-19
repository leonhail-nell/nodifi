<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Models\Application\Application;
use App\Nodifi\Lenders\Requests\SocietyOne\SubmitApplicationQuoteRequest;
use App\Nodifi\Lenders\Requests\SocietyOne\SubmitApplicationRequest as SocietyOneSubmitApplicationRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Spatie\Snapshots\MatchesSnapshots;
use SubmittableApplicationsTestSeeder;
use Tests\Concerns\HasPayloads;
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

    public function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2022-11-01');

        $this->seed(SubmittableApplicationsTestSeeder::class);

        Storage::fake();
    }

    /** @test */
    public function it_builds_request_from_application_unsecured()
    {
        $application = Application::firstWhere('guid', SubmittableApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_secured()
    {
        $application = Application::firstWhere('guid', SubmittableApplicationsTestSeeder::APPLICATION_SECURED_SOCIETY_ONE);
        $application->getPrimaryPerson()->update([
            'number_of_dependants' => 12,
        ]);

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_business()
    {
        $application = Application::firstWhere('guid', SubmittableApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
        $application->businesses()->delete();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_primary_business()
    {
        $application = Application::firstWhere('guid', SubmittableApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
        $application->primaryBusiness()->delete();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_liabilities()
    {
        $application = Application::firstWhere('guid', SubmittableApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
        $application->liabilities()->delete();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    private function applicationRequestFromApplication($application)
    {
        $request = new SocietyOneSubmitApplicationRequest(
            $application,
            'test-quote-id'
        );

        $this->assertMatchesSnapshot($request->defaultData());
    }

    private function applicationQuoteRequestFromApplication($application)
    {
        $request = new SubmitApplicationQuoteRequest(
            $application
        );

        $this->assertMatchesSnapshot($request->defaultData());
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_previous_address()
    {
        $application = Application::firstWhere('guid', SubmittableApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

        $application
            ->getPrimaryPerson()
            ->occupancies()
            ->where('occupancy_situation', '<>', 'Current')
            ->delete();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }
}
