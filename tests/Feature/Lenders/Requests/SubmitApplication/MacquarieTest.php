<?php

declare(strict_types=1);

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\PaymentFrequency;
use App\Lenders\Integrations\Macquarie\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Database\Seeders\Tests\MacquarieCommercialApplicationTestSeeder;
use Database\Seeders\Tests\MacquarieConsumerApplicationTestSeeder;
use Illuminate\Support\Facades\Storage;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Macquarie
 * @group SubmitApplication
 * @group SubmitApplicationRequests
 */
class MacquarieTest extends TenantedTestCase
{
    use HasPayloads;
    use MatchesSnapshots;
    use MocksSnowflakes;

    protected function setUp(): void
    {
        $this->travelTo('2022-11-01');

        parent::setUp();

        Storage::fake();
    }

    /** @test */
    public function it_builds_request_from_consumer_application_asset(): void
    {
        $this->seed(MacquarieConsumerApplicationTestSeeder::class);
        $application = Application::firstWhere('guid', MacquarieConsumerApplicationTestSeeder::APPLICATION_SECURED_MACQUARIE);
        $this->requestFromApplication($application);
    }

    /** @test */
    public function it_builds_request_from_commercial_application_asset(): void
    {
        $this->seed(MacquarieCommercialApplicationTestSeeder::class);
        $application = Application::firstWhere('guid', MacquarieCommercialApplicationTestSeeder::APPLICATION_SECURED_MACQUARIE);

        $this->requestFromApplication($application);
    }

    private function requestFromApplication(Application $application)
    {
        $request = new SubmitApplicationRequest(
            $application->lenderSubmission,
            'test-access-token',
            new Quote(
                [
                    'gross_payment' => Money::make(4000),
                    'payment_frequency' => PaymentFrequency::monthly(),
                    'customer_rate' => Money::make(0),
                    'financier_rate' => Money::make(2.25),
                    'lvr_band' => LvrBand::bandA(),
                    'brokerage_amount' => Money::make(1000),
                ]
            )
        );

        $this->assertMatchesJsonSnapshot($request->body()->all());
    }
}
