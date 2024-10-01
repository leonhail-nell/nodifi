<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(AmortisationFormData::class, function () {
    it('handles quote details', function () {
        $data = AmortisationFormData::fromArray([
            'name' => 'Foo',
            'type' => AmortisationCalculatorType::ConsumerLoan->value,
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
            ->productType()->toBe(AmortisationCalculatorType::ConsumerLoan->toLabel())
            ->balloonAmount()->toBe(10_000.00)
            ->loanAmount()->toBe(55_000.00)
            ->loanTerm()->toBe(60);
    });

    it('handles missing quote details', function () {
        $data = AmortisationFormData::fromArray([
            'type' => AmortisationCalculatorType::ConsumerLoan->value,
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
            ->productType()->toBe(AmortisationCalculatorType::ConsumerLoan->toLabel())
            ->balloonAmount()->toBeNull()
            ->loanAmount()->toBeNull()
            ->loanTerm()->toBeNull();
    });
});
