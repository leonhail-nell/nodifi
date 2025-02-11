<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\PaymentFrequency;
use App\Lenders\Integrations\Macquarie\Travelers\SubmissionTraveler;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Money\Money;
use Database\Seeders\Tests\MacquarieConsumerApplicationTestSeeder;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Group;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

#[Group('Lenders')]
#[Group('Lenders-Submission')]
#[Group('Lenders-Macquarie')]
abstract class ApplicationSubmission extends TenantedTestCase
{
    use InvokesActions;

    protected Application $application;

    protected LenderSubmission $submission;

    /** @var \App\Lenders\Integrations\Macquarie\Travelers\SubmissionTraveler */
    protected $traveler;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2023-07-05');

        $this->seed(MacquarieConsumerApplicationTestSeeder::class);

        $this->application = Application::firstWhere('guid', MacquarieConsumerApplicationTestSeeder::APPLICATION_SECURED_MACQUARIE);
        $this->submission = $this->application->lenderSubmissions()->active()->latest()->first();

        $this->traveler = SubmissionTraveler::make(
            $this->submission
        );
    }

    public function quoteResponse()
    {
        return new Quote([
            'gross_payment' => Money::make(4000),
            'payment_frequency' => PaymentFrequency::monthly(),
            'customer_rate' => Money::make(0),
            'financier_rate' => Money::make(2.25),
            'lvr_band' => LvrBand::bandA(),
            'brokerage_amount' => Money::make(1000),
        ]);
    }
}
