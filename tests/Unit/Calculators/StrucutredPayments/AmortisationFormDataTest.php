<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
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

it('can be created from a calculator', function () {
    $calculator = Calculator::factory()
        ->amortisation()
        ->create();

    expect(AmortisationFormData::fromCalculator($calculator))
        ->toBeInstanceOf(AmortisationFormData::class);
});

it('can be created from an application', function () {
    $application = Application::factory()
        ->amortisation()
        ->create();

    expect(AmortisationFormData::fromApplication($application))
        ->toBeInstanceOf(AmortisationFormData::class);
});

it('is created with no brokerage when the application is consumer', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->loan->update([
        'actual_broker_commission_inc_gst' => 100,
    ]);

    expect(AmortisationFormData::fromApplication($application))
        ->toBeInstanceOf(AmortisationFormData::class)
        ->brokerage->amount->toBe('0.00');
});
