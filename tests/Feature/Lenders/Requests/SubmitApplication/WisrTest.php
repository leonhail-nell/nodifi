<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\Wisr\Requests\DraftLoanApplicationRequest;
use App\Lenders\Integrations\Wisr\Requests\RequestRateEstimateRequest;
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
class WisrTest extends TenantedTestCase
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
    public function it_builds_request_from_application_personal(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_WISR);
        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
        ]);

        $this->rateEstimateRequestFromApplication($application);
        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_asset(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_WISR);
        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
            'number_of_dependants' => 12,
        ]);

        $this->rateEstimateRequestFromApplication($application);
        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_business(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_WISR);
        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
        ]);
        $application->businesses()->delete();

        $this->rateEstimateRequestFromApplication($application);
        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_primary_business(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_WISR);
        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
        ]);
        $application->primaryBusiness()->delete();

        $this->rateEstimateRequestFromApplication($application);
        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_previous_address(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_WISR);
        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
        ]);
        $application
            ->lenderSubmission
            ->application
            ->getPrimaryPerson()
            ->occupancies
            ->sortBy('start_date')
            ->firstWhere('occupancy_situation', '<>', 'Current')
            ->delete();

        $this->rateEstimateRequestFromApplication($application);
        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_rate_estimate_request_from_application_personal_no_expenses(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_WISR);
        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
        ]);
        $application->expenses()->delete();

        $this->rateEstimateRequestFromApplication($application);
    }

    private function applicationRequestFromApplication(Application $application)
    {
        $request = new DraftLoanApplicationRequest(
            $application->lenderSubmission,
            'test-wisr-application-id',
            'test-offer-id'
        );

        $this->assertMatchesJsonSnapshot($request->body()->all());
    }

    private function rateEstimateRequestFromApplication(Application $application)
    {
        $request = new RequestRateEstimateRequest($application->lenderSubmission);

        $this->assertMatchesJsonSnapshot($request->body()->all());
    }
}
