<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Lenders\Requests\Plenti\SubmitApplicationRequest;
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
class PlentiTest extends TenantedTestCase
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
    public function it_builds_request_from_application_personal()
    {
        $application = Application::firstWhere('guid', '8a96dbf7-0b21-41c3-a51f-233d6c6f4802');

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_asset()
    {
        $application = Application::firstWhere('guid', '8a96dbf7-0b21-41c3-a51f-233d6c6f4802');
        $application->loan->selected_lender_quote_algorithm_slug = 'nod-asset-plenti';
        $application->loan->save();
        $person = $application->getPrimaryPerson();
        $person->number_of_dependants = 12;
        $person->save();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_employment()
    {
        $application = Application::firstWhere('guid', '8a96dbf7-0b21-41c3-a51f-233d6c6f4802');
        $person = $application->getPrimaryPerson();
        $person->incomes()->sync([]);
        $person = $application->getPrimaryPerson();
        $person->number_of_dependants = 2;
        $person->save();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_business()
    {
        $application = Application::firstWhere('guid', '8a96dbf7-0b21-41c3-a51f-233d6c6f4802');
        $application->businesses()->delete();
        $application->save();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_primary_business()
    {
        $application = Application::firstWhere('guid', '8a96dbf7-0b21-41c3-a51f-233d6c6f4802');
        $application->primaryBusiness()->delete();
        $application->save();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_previous_address()
    {
        $application = Application::firstWhere('guid', '8a96dbf7-0b21-41c3-a51f-233d6c6f4802');
        $application->getPrimaryPerson()->occupancies->sortBy('start_date')->firstWhere('occupancy_situation', '<>', 'Current')->delete();
        $application->save();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_expenses()
    {
        $application = Application::firstWhere('guid', '8a96dbf7-0b21-41c3-a51f-233d6c6f4802');
        $application->expenses()->delete();
        $application->save();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_forsee_repayment()
    {
        $application = Application::firstWhere('guid', '8a96dbf7-0b21-41c3-a51f-233d6c6f4802');
        $person = $application->getPrimaryPerson();
        $person->lender_plenti_forsee_repayment = 1;
        $person->save();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_properties()
    {
        $application = Application::firstWhere('guid', '8a96dbf7-0b21-41c3-a51f-233d6c6f4802');
        $occupancy = $application->getPrimaryPerson()->occupancies->firstWhere('occupancy_situation', 'Current');
        $occupancy->residential_situation = ResidentialSituation::renterAgent()->value;
        $occupancy->save();

        $this->requestFromApplication($application);
    }

    private function requestFromApplication($application)
    {
        $request = new SubmitApplicationRequest($application);

        $this->assertMatchesSnapshot($request->defaultData());
    }
}
