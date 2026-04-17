<?php

declare(strict_types=1);

use App\Enablement\Data\Responses\FundingRequirementsData;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\SaleType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Enablement');

it('returns funding requirements data correctly', function () {
    $loan = Loan::factory()
        ->for(Application::factory())
        ->create([
            'sale_type' => SaleType::dealer()->value,
            'actual_required_loan_amount' => 35000,
        ]);

    $loan->application
        ->purchases()
        ->save(
            Purchase::factory()
                ->make([
                    'cash_deposit' => 1000,
                    'trade_in_amount' => 300,
                    'payout_amount' => 500,
                    'purchase_price' => 35500,
                ])
        );

    expect(FundingRequirementsData::from($loan))
        ->toBeInstanceOf(FundingRequirementsData::class)
        ->saleType->toBe(SaleType::dealer())
        ->purchasePrice->toDecimal()->toBe('35500.00')
        ->deposit->toDecimal()->toBe('1000.00')
        ->tradeInAmount->toDecimal()->toBe('300.00')
        ->payoutAmount->toDecimal()->toBe('500.00')
        ->requiredLoanAmount->toDecimal()->toBe('35000.00');
});

it('calculated off the purchase if loan amount does not exist', function () {
    $loan = Loan::factory()
        ->for(Application::factory())
        ->create([
            'sale_type' => SaleType::dealer()->value,
            'sum_purchase_price' => 35000,
        ]);

    $loan->application
        ->purchases()
        ->save(
            Purchase::factory()
                ->make([
                    'cash_deposit' => 1000,
                    'trade_in_amount' => 300,
                    'payout_amount' => 500,
                    'purchase_price' => 35500,
                ])
        );

    $loan->refresh();

    expect(FundingRequirementsData::from($loan))
        ->toBeInstanceOf(FundingRequirementsData::class)
        ->saleType->toBe(SaleType::dealer())
        ->purchasePrice->toDecimal()->toBe('35500.00')
        ->deposit->toDecimal()->toBe('1000.00')
        ->tradeInAmount->toDecimal()->toBe('300.00')
        ->payoutAmount->toDecimal()->toBe('500.00')
        ->requiredLoanAmount->toDecimal()->toBe('34700.00');
});

it('calculates the total upfront and financed policies', function () {
    $application = Application::factory()->withLoan()->create();

    Purchase::factory()->insurance()->createMany([
        [
            'purchase_price' => 5000,
            'is_financed' => true,
            'application_id' => $application->id,
        ],
        [
            'purchase_price' => 4000,
            'is_financed' => true,
            'application_id' => $application->id,
        ],
        [
            'purchase_price' => 12000,
            'is_financed' => false,
            'application_id' => $application->id,
        ],
        [
            'purchase_price' => 1000,
            'is_financed' => false,
            'application_id' => $application->id,
        ],
    ]);

    expect(FundingRequirementsData::from($application->loan))
        ->toBeInstanceOf(FundingRequirementsData::class)
        ->upfrontPolicies->toDecimal()->toBe('13000.00')
        ->financedPolicies->toDecimal()->toBe('9000.00');
});

it('returns gst and stamp duty from purchases', function () {
    $loan = Loan::factory()
        ->for(Application::factory())
        ->create();

    $loan->application
        ->purchases()
        ->save(
            Purchase::factory()
                ->make([
                    'purchase_price' => 500000,
                    'gst_on_property' => 50000,
                    'stamp_duty' => 25000,
                ])
        );

    expect(FundingRequirementsData::from($loan))
        ->toBeInstanceOf(FundingRequirementsData::class)
        ->gst->toDecimal()->toBe('50000.00')
        ->stampDuty->toDecimal()->toBe('25000.00');
});

it('excludes non-policy purchases from total policies', function () {
    $application = Application::factory()->withLoan()->create();
    $application->purchases()->save(
        Purchase::factory()->motorVehicle()->create()
    );

    expect(FundingRequirementsData::from($application->loan))
        ->toBeInstanceOf(FundingRequirementsData::class)
        ->upfrontPolicies->toDecimal()->toBe('0.00')
        ->financedPolicies->toDecimal()->toBe('0.00');
});
