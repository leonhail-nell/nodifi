<?php

declare(strict_types=1);

use App\Enums\CommercialLending\RepaymentType;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\CommercialScenarioFacilityCalculation;
use Tests\TestCase;

uses(TestCase::class);

describe(CommercialScenarioFacilityCalculation::class, function () {
    it('can perform calculations', function (
        Money $amountFinanced,
        int $termInMonths,
        RepaymentType $repaymentType,
        float $interestRate,
        float $buffer,
        Money $expectedActualMonthlyRepayment,
        Money $expectedActualAnnualRepayment,
        Money $expectedBufferMonthlyRepayment,
        Money $expectedBufferAnnualRepayment,
    ) {
        $calculator = CommercialScenarioFacilityCalculation::make(
            amountFinanced: $amountFinanced,
            termInMonths: $termInMonths,
            repaymentType: $repaymentType,
            interestRate: $interestRate,
            buffer: $buffer,
        );

        expect($calculator)
            ->actualMonthlyRepayment()->isEqualTo($expectedActualMonthlyRepayment)->toBeTrue()
            ->actualAnnualRepayment()->isEqualTo($expectedActualAnnualRepayment)->toBeTrue()
            ->bufferMonthlyRepayment()->isEqualTo($expectedBufferMonthlyRepayment)->toBeTrue()
            ->bufferAnnualRepayment()->isEqualTo($expectedBufferAnnualRepayment)->toBeTrue();
    })->with([
        'basic principal + interest' => [
            Money::make(1_000_000), 60, RepaymentType::PrincipalAndInterest, 5.0, 1.5,
            Money::make(18_871.25), Money::make(52_828.18), Money::make(19_566.17), Money::make(66_520.47),
        ],
        'basic interest only' => [
            Money::make(1_000_000), 60, RepaymentType::PrincipalAndInterest, 5.0, 1.5,
            Money::make(18_871.25), Money::make(52_828.18), Money::make(19_566.17), Money::make(66_520.47),
        ],
        'does not throw on loan with 0 term' => [
            Money::make(1_000_000), 0, RepaymentType::PrincipalAndInterest, 0, 0,
            Money::make(0), Money::make(0), Money::make(0), Money::make(0),
        ],
    ]);
});
