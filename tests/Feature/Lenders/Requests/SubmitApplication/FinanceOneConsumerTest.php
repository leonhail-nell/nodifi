<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\FinanceOne\Requests\Consumer\SubmitApplicationRequest;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Values\Frequency;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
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
class FinanceOneConsumerTest extends TenantedTestCase
{
    use HasPayloads;
    use MatchesSnapshots;
    use MocksSnowflakes;

    public function setUp(): void
    {
        $this->travelTo('2023-05-08');

        parent::setUp();

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        Storage::fake();
    }

    /** @test */
    public function it_builds_request_from_application_asset()
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
        ]);

        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_with_self_employed_without_payg()
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
        $application->incomes()->delete();

        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
        ]);

        $application->getPrimaryPerson()->incomes()->save(
            Income::factory()->currentSelfEmployed()->create([
                'income_period' => (string) Frequency::monthly(),
                'job_title' => 'Dev',
                'start_date' => '2018-08-01',
                'end_date' => null,
                'business_name' => 'Buss',
                'nature_of_business' => 'IT',
                'abn' => '89105230019',
            ])
        )->application()->associate($application)->save();

        //Reference
        $application->references()->save(
            Reference::factory()->accountant()->create()
        );

        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_with_current_payg_without_other_income()
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
        $application->incomes()->delete();

        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
        ]);

        $income = $application->getPrimaryPerson()->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'employment_contact_person' => 'Nodifi Man',
            ])
        );

        $income->application()->associate($application)->save();

        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => 'St',
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])->incomes()->save($income);

        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_with_unemployed_income()
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
        $application->incomes()->delete();

        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
        ]);

        $application->getPrimaryPerson()->incomes()->save(
            Income::factory()->secondarySuperannuation()->create([
                'income_period' => (string) Frequency::monthly(),
                'start_date' => '2018-08-01',
                'end_date' => null,
            ])
        )->application()->associate($application)->save();

        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_with_current_residential_only()
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
        $application->getPrimaryPerson()->occupancies()->delete();

        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
        ]);

        $currentOccupancy = $application->getPrimaryPerson()->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2022-01-01'),
                'occupancy_situation' => 'Current',
                'lender' => [
                    'financeOne' => [
                        'numberOfIndividualOnLease' => 2,
                    ],
                ],
            ])
        );

        $currentOccupancy->application()->associate($application)->save();

        $currentAddress = $application->addresses()->save(
            Address::factory()->create([
                'street_number' => '6',
                'street_name' => 'Halton',
                'street_type' => 'St',
                'suburb' => 'Balcatta',
                'state' => 'Western Australia',
                'postcode' => '6021',
                'country' => 'Australia',
            ])
        );

        $currentAddress->occupancies()->save($currentOccupancy);

        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_application_with_residential_situation_renter()
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
        $application->getPrimaryPerson()->occupancies()->delete();

        $application->getPrimaryPerson()->update([
            'first_name' => 'Platinum',
        ]);

        $currentOccupancy = $application->getPrimaryPerson()->occupancies()->save(
            Occupancy::factory()->rentingAgent()->current()->create([
                'start_date' => Date::parse('2022-01-01'),
                'occupancy_situation' => 'Current',
                'lender' => [
                    'financeOne' => [
                        'numberOfIndividualOnLease' => 2,
                    ],
                ],
            ])
        );

        $currentOccupancy->application()->associate($application)->save();

        $currentAddress = $application->addresses()->save(
            Address::factory()->create([
                'street_number' => '6',
                'street_name' => 'Halton',
                'street_type' => 'St',
                'suburb' => 'Balcatta',
                'state' => 'Western Australia',
                'postcode' => '6021',
                'country' => 'Australia',
            ])
        );

        $currentAddress->occupancies()->save($currentOccupancy);

        $currentAddress->references()->save(
            Reference::factory()->landlord()->make()
        )->application()->associate($application)->save();

        $this->applicationRequestFromApplication($application);
    }

    private function applicationRequestFromApplication(Application $application)
    {
        $request = new SubmitApplicationRequest(
            $application->lenderSubmission,
            'fc9ff1c5-c188-4b97-ab0d-2294d9c14d2b'
        );

        $data = Arr::except(
            $request->body()->all(),
            [
                'individuals.0.residential.postal.address',
                'individuals.1.residential.postal.address',
                'individuals.0.employment.current.self.0.entity.address',
            ]
        );

        $this->assertMatchesJsonSnapshot($data);
    }

    /** @test */
    public function it_correctly_gets_x_api_key_from_default_headers()
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

        $request = new SubmitApplicationRequest(
            $application->lenderSubmission,
            'fdbe8593-959d-45a8-b686-7578a53ee966',
        );

        $this->assertSame($request->defaultHeaders()['x-api-key'], config('services.finance-one.nodifi.x-api-key'));
    }
}
