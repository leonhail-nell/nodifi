<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\Money3\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Support\Arr;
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
class Money3Test extends TenantedTestCase
{
    use HasPayloads;
    use MatchesSnapshots;
    use MocksSnowflakes;

    public function setUp(): void
    {
        $this->travelTo('2022-11-01');

        parent::setUp();

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        Storage::fake();
    }

    /** @test */
    public function it_builds_request_from_application_asset()
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_MONEY_3);

        $this->applicationRequestFromApplication($application);
    }

    private function applicationRequestFromApplication(Application $application)
    {
        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $data = Arr::except(
            $request->body()->all(),
            [
                'brokerLoanReferenceId',
                'applicants.0.id',
                'applicants.1.id',
                'applicants.0.employments.0.id',
                'applicants.0.employments.1.id',
                'applicants.0.employments.2.id',
                'applicants.1.employments.0.id',
                'expenses.0.id', 'expenses.0.owners',
                'expenses.1.id', 'expenses.1.owners',
                'expenses.2.id', 'expenses.2.owners',
                'expenses.3.id', 'expenses.3.owners',
                'expenses.4.id', 'expenses.4.owners',
                'expenses.5.id', 'expenses.5.owners',
                'expenses.6.id', 'expenses.6.owners',
                'expenses.7.id', 'expenses.7.owners',
                'expenses.8.id', 'expenses.8.owners',
                'expenses.9.id', 'expenses.9.owners',
                'expenses.10.id', 'expenses.10.owners',
                'incomes.0.employmentId', 'incomes.0.owners',
                'incomes.1.employmentId', 'incomes.1.owners',
                'incomes.2.employmentId', 'incomes.2.owners',
                'incomes.3.employmentId', 'incomes.3.owners',
                'residentialAssets.0.owners',
            ]
        );

        $this->assertMatchesJsonSnapshot($data);
    }
}
