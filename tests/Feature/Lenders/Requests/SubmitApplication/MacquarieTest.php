<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\PaymentFrequency;
use App\Lenders\Integrations\Macquarie\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Database\Seeders\Tests\MacquarieCommercialApplicationTestSeeder;
use Database\Seeders\Tests\MacquarieConsumerApplicationTestSeeder;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
    MocksSnowflakes::class,
)->group('Lenders', 'Lenders-Macquarie', 'SubmitApplication', 'SubmitApplicationRequests');

beforeEach(function () {
    $this->travelTo('2022-11-01');

    Storage::fake();
});

afterEach(fn () => $this->travelBack());

it('builds request from consumer application asset', function (): void {
    $this->seed(MacquarieConsumerApplicationTestSeeder::class);
    $application = Application::firstWhere('guid', MacquarieConsumerApplicationTestSeeder::APPLICATION_SECURED_MACQUARIE);
    macquarieRequestFromApplication($application);
});

it('builds request from commercial application asset', function (): void {
    $this->seed(MacquarieCommercialApplicationTestSeeder::class);
    $application = Application::firstWhere('guid', MacquarieCommercialApplicationTestSeeder::APPLICATION_SECURED_MACQUARIE);

    macquarieRequestFromApplication($application);
});

function macquarieRequestFromApplication(Application $application)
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

    expect($request->body()->all())->toMatchSnapshot();
}
