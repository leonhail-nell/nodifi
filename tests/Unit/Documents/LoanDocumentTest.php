<?php

namespace Tests\Unit\Documents;

use App\Documents\DataTransferObjects\Loan;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
use Tests\TenantedTestCase;

class LoanDocumentTest extends TenantedTestCase
{
    /** @test */
    public function it_maps_loan_document_from_loan_model()
    {
        $model = Models\Loan::factory()->make([
            'actual_lender_id' => Models\Lender::where('slug', LenderSlug::Pepper)->value('id'),
            'actual_naf' => 40000,
            'quoted_bank_fees' => 250,
            'quoted_risk_fee' => 100,
            'quoted_ppsr_fee' => 125,
            'actual_balloon' => 1000,
            'actual_broker_commission_inc_gst' => 100,
            'quoted_term_months' => 84,
            'quoted_broker_fee' => 200,
            'actual_broker_fee' => 200,
            'requested_term_months' => 60,
            'requested_balloon' => 2000,
            'requested_payment_frequency' => 'Monthly',
            'sale_type' => 'Dealer',
            'budgeted_payment_amount' => 200,
        ]);

        tap(Loan::fromLoan($model), function (Loan $loan) {
            $this->assertSame(40000, $loan->amountFinanced);
            $this->assertSame(250, $loan->establishmentFee);
            $this->assertSame(100, $loan->riskFee);
            $this->assertSame(125, $loan->ppsrFee);
            $this->assertSame(300, $loan->totalComission);
            $this->assertSame(84, $loan->term);
            $this->assertSame(200, $loan->originationFee);
            $this->assertSame(1000, $loan->balloonAmount);
            $this->assertSame(60, $loan->requestedTerm);
            $this->assertSame(2000, $loan->requestedBalloon);
            $this->assertSame(200, $loan->budgetedPaymentAmount);
            $this->assertSame('Monthly', $loan->requestedPaymentFrequency);
            $this->assertSame('Dealer', $loan->saleType);

            $this->assertSame(475, $loan->totalFees());
            $this->assertSame(39525, $loan->creditAfterFees());

            $this->assertSame('21b196768a902a7718e854b8a0e040d4041eb033', $loan->fingerprint());
        });
    }
}
