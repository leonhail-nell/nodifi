<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\Plenti\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Spatie\Snapshots\MatchesSnapshots;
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

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2022-11-01');

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        Storage::fake();
    }

    /** @test */
    public function it_builds_request_from_application_personal(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_asset(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->getPrimaryPerson()->update([
            'number_of_dependants' => 12,
        ]);

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_employment(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);

        tap($application->getPrimaryPerson(), function (Person $person) {
            $person->incomes()->sync([]);
            $person->update([
                'number_of_dependants' => 2,
            ]);
        });

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_business(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->businesses()->delete();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_primary_business(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->primaryBusiness()->delete();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_previous_address(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application
            ->getPrimaryPerson()
            ->occupancies
            ->sortBy('start_date')
            ->firstWhere('occupancy_situation', '<>', 'Current')
            ->delete();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_expenses(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->expenses()->delete();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_forsee_repayment(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->getPrimaryPerson()->update([
            'lender_plenti_forsee_repayment' => 1,
        ]);

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_personal_no_properties(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->getPrimaryPerson()->occupancies->first->isCurrent()->update([
            'residential_situation' => (string) ResidentialSituation::renterAgent(),
        ]);

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_asset_previous_employment(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application
            ->getPrimaryPerson()
            ->incomes()
            ->firstWhere('income_situation', '=', 'Secondary')
            ->delete();

        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_adds_submission_notes_to_an_application(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);

        $request = new SubmitApplicationRequest($application);

        $this->assertEquals('Factory consumer application', data_get($request->defaultData(), 'Application.termsAndConditions.additionalComments'));
    }

    /** @test */
    public function it_excludes_bank_account_if_bsb_is_not_provided_for_secured(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => 'ABC123']);

        $request = new SubmitApplicationRequest($application);

        $this->assertEmpty(data_get($request->defaultData(), 'Application.bank.accountNumber'));
        $this->assertEmpty(data_get($request->defaultData(), 'Application.bank.bsb.inputString'));
    }

    /** @test */
    public function it_excludes_bank_account_if_bsb_is_not_provided_for_unsecured(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => 'ABC123']);

        $request = new SubmitApplicationRequest($application);

        $this->assertEmpty('', data_get($request->defaultData(), 'Application.bank.accountNumber'));
        $this->assertEmpty('', data_get($request->defaultData(), 'Application.bank.bsb.inputString'));
    }

    /** @test */
    public function it_removes_the_bsb_if_it_is_000000()
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->loan->update(['bank_bsb_number' => '000000', 'bank_account_number' => 'ABC123']);

        $request = new SubmitApplicationRequest($application);

        $this->assertEmpty('', data_get($request->defaultData(), 'Application.bank.accountNumber'));
        $this->assertEmpty('', data_get($request->defaultData(), 'Application.bank.bsb.inputString'));
    }

    /** @test */
    public function it_sets_the_bank_details_to_null_if_its_not_provided_for_secured(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI);
        $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => null]);

        $request = new SubmitApplicationRequest($application);

        $this->assertNull(data_get($request->defaultData(), 'Application.bank'));
    }

    /** @test */
    public function it_sets_the_bank_details_to_null_if_its_not_provided_for_unsecured(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->loan->update(['bank_bsb_number' => null, 'bank_account_number' => null]);

        $request = new SubmitApplicationRequest($application);

        $this->assertNull(data_get($request->defaultData(), 'Application.bank'));
    }

    private function requestFromApplication($application)
    {
        $request = new SubmitApplicationRequest($application);

        $this->assertMatchesJsonSnapshot($request->defaultData());
    }
}
