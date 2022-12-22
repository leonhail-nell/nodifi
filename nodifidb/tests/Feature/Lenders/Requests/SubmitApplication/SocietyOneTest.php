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
        $application = Application::firstWhere('guid', '49cadf1d-cf58-41cf-8b12-b2ff2d734bc2');
        $application->loan->loan_type = 'Unsecured';
        $application->loan->save();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_secured()
    {
        $application = Application::firstWhere('guid', '49cadf1d-cf58-41cf-8b12-b2ff2d734bc2');
        $application->loan->loan_type = 'Asset Finance';
        $application->loan->save();
        $person = $application->getPrimaryPerson();
        $person->number_of_dependants = 12;
        $person->save();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_business()
    {
        $application = Application::firstWhere('guid', '49cadf1d-cf58-41cf-8b12-b2ff2d734bc2');
        $application->businesses()->delete();
        $application->save();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_primary_business()
    {
        $application = Application::firstWhere('guid', '49cadf1d-cf58-41cf-8b12-b2ff2d734bc2');
        $application->primaryBusiness()->delete();
        $application->save();

        $this->applicationRequestFromApplication($application);
        $this->applicationQuoteRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_liabilities()
    {
        $application = Application::firstWhere('guid', '8a96dbf7-0b21-41c3-a51f-233d6c6f4802');
        $application->liabilities()->delete();
        $application->save();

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
}
