<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\LoanData;
use App\Models\Application\Loan;
use Tests\TenantedTestCase;

class LoanDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_loan_data()
    {
        $loan = Loan::factory()->withApplication()->create([
            'lender' => null,
            'actual_lender_reference' => null,
            'actual_term_months' => null,
            'actual_customer_rate' => null,
            'actual_base_rate' => null,
        ]);

        $loanTest = LoanData::from($loan);

        $this->assertInstanceOf(LoanData::class, $loanTest);
    }
}
