<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\Pepper\Requests\Consumer\SubmitApplicationRequest;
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
class PepperTest extends TenantedTestCase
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
    public function it_builds_request_from_application_asset(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PEPPER);

        $this->applicationRequestFromApplication($application);
    }

    private function applicationRequestFromApplication(Application $application)
    {
        $request = new SubmitApplicationRequest($application->lenderSubmission);

        $data = Arr::except(
            $request->body()->all(),
            [
                'additionalIndividualApplicant.addresses.currentAddress.addressId',
                'additionalIndividualApplicant.addresses.previousAddress.0.addressId',
                'additionalIndividualApplicant.applicantId',
                'additionalIndividualApplicant.employments.0.employmentId',
                'additionalIndividualApplicant.employments.0.employer.address.addressId',
                'primaryIndividualApplicant.addresses.currentAddress.addressId',
                'primaryIndividualApplicant.addresses.previousAddress.0.addressId',
                'primaryIndividualApplicant.applicantId',
                'primaryIndividualApplicant.employments.0.employmentId',
                'primaryIndividualApplicant.employments.1.employmentId',
                'primaryIndividualApplicant.employments.2.employmentId',
                'primaryIndividualApplicant.employments.0.employer.address.addressId',
                'primaryIndividualApplicant.employments.1.employer.address.addressId',
                'primaryIndividualApplicant.employments.2.employer.address.addressId',
                'serviceability.income.0.incomeId',
                'serviceability.income.1.incomeId',
                'serviceability.income.2.incomeId',
                'serviceability.applicantAssets.0.applicantAssetId',
            ]
        );

        $this->assertMatchesJsonSnapshot($data);
    }
}
