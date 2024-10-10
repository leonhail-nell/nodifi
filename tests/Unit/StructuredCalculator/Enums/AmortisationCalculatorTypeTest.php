<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use App\Nodifi\Enum\Values\LoanType;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(AmortisationCalculatorType::class, function () {
    /**
     * @param  (callable(): \App\Nodifi\Enum\Values\LoanType)  $loanType
     */
    it('maps amortisation calculator type to loan type', function (
        ?AmortisationCalculatorType $calculatorType,
        callable $loanType,
    ) {
        expect($calculatorType)->toLoanType()->toBe($loanType());
    })->with([
        'Chattel Mortgage' => [
            AmortisationCalculatorType::ChattelMortgageSSA,
            fn () => LoanType::assetFinance(),
        ],
        'Consumer Loan' => [
            AmortisationCalculatorType::ConsumerLoan,
            fn () => LoanType::assetFinance(),
        ],
        'Personal Loan' => [
            AmortisationCalculatorType::PersonalLoan,
            fn () => LoanType::unsecured(),
        ],
        '(Novated) Lease' => [
            AmortisationCalculatorType::LeaseNovatedLease,
            fn () => LoanType::novatedLease(),
        ],
        'Rental Operating Lease' => [
            AmortisationCalculatorType::RentalOperatingLease,
            fn () => LoanType::assetFinance(),
        ],
        'Insurance Premium Funding' => [
            AmortisationCalculatorType::InsurancePremiumFunding,
            fn () => LoanType::unsecured(),
        ],
    ]);
});
