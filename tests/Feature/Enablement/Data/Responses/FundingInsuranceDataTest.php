<?php

declare(strict_types=1);

use App\Enablement\Data\Responses\FundingInsuranceData;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Enablement');

it('returns funding insurance data correctly', function () {
    $loan = Loan::factory()
        ->for(Application::factory())
        ->create([
            'actual_bank_fees' => 1000,
            'bank_fees_financed' => true,
            'actual_risk_fee' => 500,
            'risk_fee_financed' => true,
            'actual_ppsr_fee' => 200,
            'ppsr_fee_financed' => true,
            'actual_other_bank_fees' => 200,
            'other_bank_fees_financed' => false,
            'actual_broker_fee' => 50,
            'origination_fee_financed' => true,
            'sum_purchase_price' => 35000,
        ]);

    $loan->application
        ->purchases()
        ->save(Purchase::factory()
            ->make([
                'cash_deposit' => 1000,
                'trade_in_amount' => 300,
                'payout_amount' => 500,
                'purchase_price' => 35500,
            ])
        );

    expect(FundingInsuranceData::from($loan))
        ->toBeInstanceOf(FundingInsuranceData::class)
        ->establishmentFee->toDecimal()->toBe('1000.00')
        ->riskFee->toDecimal()->toBe('500.00')
        ->riskFeeFinanced->toBeTrue()
        ->ppsrFee->toDecimal()->toBe('200.00')
        ->ppsrFeeFinanced->toBeTrue()
        ->otherBankFeesFinanced->toBeFalse()
        ->totalBankFees->toDecimal()->toBe('1900.00')
        ->originationFee->toDecimal()->toBe('50.00')
        ->originationFeeFinanced->toBeTrue()
        ->totalFinancedFees->toDecimal()->toBe('1750.00')
        ->totalUpfrontFees->toDecimal()->toBe('200.00')
        ->nafBeforeInsurance->toDecimal()->toBe('34700.00');
});
