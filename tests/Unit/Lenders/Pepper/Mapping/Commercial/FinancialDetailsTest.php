<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\FinancialDetails;
use App\Lenders\Integrations\Pepper\Enum\EstablishmentFeeOccurrence;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Lenders\Integrations\Pepper\Enum\PaymentMode;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Pepper
 * @group Lenders-PepperCommercial
 */
class FinancialDetailsTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_maps_financial_details()
    {
        $details = FinancialDetails::fromLoan(
            Loan::factory()
                ->for(Application::factory()->targetAssister())
                ->commercialEntity()
                ->create([
                    'actual_broker_fee' => 500.50,
                    'actual_term_months' => 84,
                    'actual_writing_rate' => 6.99,
                    'actual_bank_fees' => 200,
                ])
        );

        $this->assertEquals(Money::make(0), $details->brokerage);
        $this->assertEquals(Money::make(200.00), $details->establishmentFee);
        $this->assertEquals(Money::make(500.50), $details->originationFee);
        $this->assertSame(84, $details->loanTermInMonths);
        $this->assertSame(6.99, $details->interestRate);

        EnumAssertions::assertSameEnum(Frequency::monthly(), $details->paymentFrequency);
        EnumAssertions::assertSameEnum(EstablishmentFeeOccurrence::upfront(), $details->establishmentFeeOccurrence);
        EnumAssertions::assertSameEnum(PaymentMode::arrears(), $details->paymentMode);

        $this->assertMatchesJsonSnapshot($details->toArray());
    }

    /** @test */
    public function it_handles_lender_direct_submission()
    {
        $details = FinancialDetails::fromLoan(
            Loan::factory()
                ->for(Application::factory()->targetLender())
                ->commercialEntity()
                ->create([
                    'quoted_broker_fee' => 500.50,
                    'quoted_term_months' => 84,
                    'actual_writing_rate' => 6.99,
                    'quoted_bank_fees' => 200,
                ])
        );

        $this->assertEquals(Money::make(0), $details->brokerage);
        $this->assertEquals(Money::make(200.00), $details->establishmentFee);
        $this->assertEquals(Money::make(500.50), $details->originationFee);
        $this->assertSame(84, $details->loanTermInMonths);
        $this->assertSame(6.99, $details->interestRate);

        EnumAssertions::assertSameEnum(Frequency::monthly(), $details->paymentFrequency);
        EnumAssertions::assertSameEnum(EstablishmentFeeOccurrence::upfront(), $details->establishmentFeeOccurrence);
        EnumAssertions::assertSameEnum(PaymentMode::arrears(), $details->paymentMode);

        $this->assertMatchesJsonSnapshot($details->toArray());
    }
}
