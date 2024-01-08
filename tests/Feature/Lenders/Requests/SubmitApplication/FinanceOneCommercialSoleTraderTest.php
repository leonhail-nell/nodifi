<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\FinanceOne\Enum\ProductType;
use App\Lenders\Integrations\FinanceOne\Requests\Commercial\SubmitApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Values\ApplicationType;
use Database\Seeders\Tests\FinanceOneConsumerApplicationTestSeeder;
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
class FinanceOneCommercialSoleTraderTest extends TenantedTestCase
{
    use HasPayloads;
    use MatchesSnapshots;
    use MocksSnowflakes;

    public function setUp(): void
    {
        $this->travelTo('2023-05-20');

        parent::setUp();

        $this->seed(FinanceOneConsumerApplicationTestSeeder::class);

        Storage::fake();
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
}
