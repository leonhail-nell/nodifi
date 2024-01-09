<?php

declare(strict_types=1);

use App\Data\Applications\LoanData;
use App\Models\Application\Loan;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates and returns the correct loan data', function () {
    $loan = Loan::factory()->withApplication()->create([
        'lender' => null,
        'actual_lender_reference' => null,
        'actual_term_months' => null,
        'actual_customer_rate' => null,
        'actual_base_rate' => null,
    ]);

    $loanTest = LoanData::from($loan);

    $this->assertInstanceOf(LoanData::class, $loanTest);
});
