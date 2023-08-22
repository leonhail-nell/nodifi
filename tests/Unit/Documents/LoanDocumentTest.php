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
            'actual_total_amount_financed' => 40_000,
            'quoted_bank_fees' => 250,
            'quoted_risk_fee' => 100,
            'quoted_ppsr_fee' => 125,
            'quoted_broker_commission_inc_gst' => 100,
            'quoted_term_months' => 84,
            'quoted_broker_fee' => 200,
        ]);

        tap(Loan::fromLoan($model), function (Loan $loan) {
            $this->assertSame(40_000, $loan->amountFinanced);
            $this->assertSame(250, $loan->establishmentFee);
            $this->assertSame(100, $loan->riskFee);
            $this->assertSame(125, $loan->ppsrFee);
            $this->assertSame(100, $loan->totalComission);
            $this->assertSame(84, $loan->term);
            $this->assertSame(200, $loan->originationFee);

            $this->assertSame(475, $loan->totalFees());
            $this->assertSame(39_525, $loan->creditAfterFees());

            $this->assertSame('77f5aaab96ef3400a8d2f0442210f8551ada4363', $loan->fingerprint());
        });
    }
}
