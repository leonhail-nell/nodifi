<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(AmortisationFormData::class, function () {
    it('handles quote details', function () {
        $data = AmortisationFormData::fromArray([
            'name' => 'Foo',
            'type' => ProductType::ConsumerLoan->value,
            'purchaseAmount' => '55000.00',
            'term' => '60',
            'balloon' => [
                'amount' => '10000.00',
                'method' => '$',
                'percentage' => '',
            ],
        ]);

        expect($data)
            ->quoteName()->toBe('Foo')
            ->productType()->toBe(ProductType::ConsumerLoan->toLabel())
            ->balloonAmount()->toBe(10_000.00)
            ->loanAmount()->toBe(55_000.00)
            ->loanTerm()->toBe(60);
    });

    it('handles missing quote details', function () {
        $data = AmortisationFormData::fromArray([
            'type' => ProductType::ConsumerLoan->value,
            'purchaseAmount' => '',
            'term' => '',
            'balloon' => [
                'amount' => '',
                'method' => '$',
                'percentage' => '',
            ],
        ]);

        expect($data)
            ->quoteName()->toBe('')
            ->productType()->toBe(ProductType::ConsumerLoan->toLabel())
            ->balloonAmount()->toBeNull()
            ->loanAmount()->toBeNull()
            ->loanTerm()->toBeNull();
    });

    it('merges loan details into form data', function () {
        $loan = Loan::factory()->create([
            'product_type' => ProductType::PersonalLoan,
        ]);

        expect(AmortisationFormData::fromArray([
            'type' => ProductType::ConsumerLoan->value,
            'purchaseAmount' => '',
            'term' => '',
            'balloon' => [
                'amount' => '',
                'method' => '$',
                'percentage' => '',
            ],
        ])->withLoanDetails($loan))
            ->type->toBe(ProductType::PersonalLoan);
    });

    it('uses the default product type when the loan product type is null', function () {
        $application = Application::factory()->commercialEntity()->create();

        expect(AmortisationFormData::fromArray([
            'type' => ProductType::InsurancePremiumFunding->value,
            'purchaseAmount' => '',
            'term' => '',
            'balloon' => [
                'amount' => '',
                'method' => '$',
                'percentage' => '',
            ],
        ])->withLoanDetails($application->loan))
            ->type->toBe(ProductType::ChattelMortgageSSA);
    });

    it('uses the calculator type when the loan product type is null and has no default', function () {
        $loan = Loan::factory()->withApplication()->create([
            'product_type' => null,
        ]);

        expect(AmortisationFormData::fromArray([
            'type' => ProductType::ConsumerLoan->value,
            'purchaseAmount' => '',
            'term' => '',
            'balloon' => [
                'amount' => '',
                'method' => '$',
                'percentage' => '',
            ],
        ])->withLoanDetails($loan))
            ->type->toBe(ProductType::ConsumerLoan);
    });

    it('consistently formats fee values when creating from an array', function () {
        $data = AmortisationFormData::fromArray([
            'type' => ProductType::ConsumerLoan->value,
            'originationFee' => '10',
            'lenderRebate' => '20',
            'establishmentFee' => '30',
            'riskFee' => '40',
            'ppsrFee' => '50',
            'otherBankFees' => '60',
            'monthlyFee' => '70',
        ]);

        expect($data)
            ->originationFee->toBe('10.00')
            ->lenderRebate->toBe('20.00')
            ->establishmentFee->toBe('30.00')
            ->riskFee->toBe('40.00')
            ->ppsrFee->toBe('50.00')
            ->otherBankFees->toBe('60.00')
            ->monthlyFee->toBe('70.00');
    });
});
