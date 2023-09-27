<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\FinanceOne\Enum\ProductType;
use App\Lenders\Integrations\FinanceOne\Requests\Commercial\SubmitApplicationRequest;
use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Enum\Values\ApplicationType;
use Database\Seeders\Tests\FinanceOneCommercialApplicationTestSeeder;
use Database\Seeders\Tests\FinanceOneConsumerApplicationTestSeeder;
use Illuminate\Support\Arr;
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
class FinanceOneCommercialTest extends TenantedTestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    public function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2023-05-20');

        $this->seed(FinanceOneCommercialApplicationTestSeeder::class);
        $this->seed(FinanceOneConsumerApplicationTestSeeder::class);

        Storage::fake();
    }

    /** @test */
    public function it_builds_request_from_company_application_secured()
    {
        $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_sole_trader_application_secured()
    {
        $application = Application::firstWhere('guid', FinanceOneConsumerApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
        $application->loan->kind_id = LoanKind::soleTrader();
        $application->loan->lender = [
            'financeOne' => [
                'productType' => ProductType::comSSil(),
            ],
        ];
        $application->loan->selected_lender_quote_algorithm_slug = 'api-finance-one';
        $application->loan->save();

        $application->calculation->application_type = ApplicationType::commercialSoleTrader()->value;
        $application->calculation->save();

        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_individual_trust_application_secured()
    {
        $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
        $application->loan->kind_id = LoanKind::trust();
        $application->loan->save();

        $business = $application->businesses->first();
        $business->kind_id = BusinessKind::trust();
        $application->loan->save();

        $part = $application->people->first()->parentParts->first();
        $part->kind_id = PartKind::trustee();
        $part->save();

        $application->calculation->application_type = ApplicationType::commercialTrustIndividualTrustee()->value;
        $application->calculation->save();

        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_company_trust_application_secured()
    {
        $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
        $application->loan->kind_id = LoanKind::trust();
        $application->loan->save();

        $businessTrust = $application->businesses->first->isTrust();
        $part = $application->parts()->save(
            Part::factory()->trustee()->make()
        );
        $part->parent()->associate($application->businesses->first());
        $part->child()->associate($businessTrust);
        $part->save();

        $application->calculation->application_type = ApplicationType::commercialTrustCompanyTrustee()->value;
        $application->calculation->save();

        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_partnership_application_secured()
    {
        $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
        $application->loan->kind_id = LoanKind::partnership();
        $application->loan->save();

        $part = $application->parts()->save(
            Part::factory()->partner()->make()
        );

        $part->parent()->associate($application->businesses->first());
        $part->child()->associate(($application->people->last()));
        $part->save();

        $application->calculation->application_type = ApplicationType::commercialPartnership()->value;
        $application->calculation->save();

        $this->applicationRequestFromApplication($application);
    }

    /** @test */
    public function it_set_the_broker_id_correctly()
    {
        $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

        $request = new SubmitApplicationRequest(
            $application->lenderSubmission,
            'fdbe8593-959d-45a8-b686-7578a53ee966',
        );

        $this->assertNotEmpty($request->defaultQuery());
        $this->assertSame('BE-SJOHN', $request->defaultQuery()['brokerId']);
    }

    private function applicationRequestFromApplication(
        Application $application
    ) {
        $request = new SubmitApplicationRequest(
            $application->lenderSubmission,
            'fdbe8593-959d-45a8-b686-7578a53ee966',
        );

        $data = Arr::except(
            $request->body()->all(),
            [
                'soleTrader.residential.postal.address',
                'directors.0.residential.postal.address',
                'trustees.0.residential.postal.address',
                'trusteeDirectors.0.residential.postal.address',
                'partners.0.residential.postal.address',
                'partners.1.residential.postal.address',
            ]
        );

        $this->assertMatchesJsonSnapshot($data);
    }

    /** @test */
    public function it_correctly_gets_x_api_key_from_default_headers()
    {
        $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

        $request = new SubmitApplicationRequest(
            $application->lenderSubmission,
            'fdbe8593-959d-45a8-b686-7578a53ee966',
        );

        $this->assertSame($request->defaultHeaders()['x-api-key'], config('services.finance-one.nodifi.x-api-key'));
    }

    /** @test */
    public function it_does_not_set_applicant_mapping_in_commercial_application()
    {
        $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

        $person = $application->getPrimaryPerson();

        $this->assertNull($person->lender->financeOne->driversLicenceHasSpecialRestriction);
        $this->assertNull($person->lender->financeOne->driversLicenceSpecialRestrictionDetails);
        $this->assertNull($person->lender->financeOne->driversLicenceClass);
        $this->assertNull($person->lender->financeOne->driversLicenceType);
    }

    /** @test */
    public function it_does_not_send_applicant_mapping_in_commercial_application()
    {
        $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

        $request = new SubmitApplicationRequest(
            $application->lenderSubmission,
            'fdbe8593-959d-45a8-b686-7578a53ee966',
        );

        $data = Arr::except(
            $request->body()->all(),
            [
                'soleTrader.residential.postal.address',
                'directors.0.residential.postal.address',
                'trustees.0.residential.postal.address',
                'trusteeDirectors.0.residential.postal.address',
                'partners.0.residential.postal.address',
                'partners.1.residential.postal.address',
            ]
        );

        $this->assertFalse(array_search('licence', $data['directors']));
    }
}
