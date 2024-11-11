<?php

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\FinancialDetails;
use App\Lenders\Integrations\Pepper\Enum\EstablishmentFeeOccurrence;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Lenders\Integrations\Pepper\Enum\PaymentMode;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('maps financial details', function () {
    $details = FinancialDetails::fromLoan(
        Loan::factory()
            ->for(Application::factory()->targetAssister())
            ->commercialEntity()
            ->create([
                'actual_broker_fee' => 500.50,
                'actual_term_months' => 84,
                'actual_writing_rate' => 6.99,
                'actual_bank_fees' => 200,
                'bank_fees_financed' => false,
            ])
    );

    expect($details->brokerage)->toEqual(Money::make(0));
    expect($details->establishmentFee)->toEqual(Money::make(200.00));
    expect($details->originationFee)->toEqual(Money::make(500.50));
    expect($details->loanTermInMonths)->toBe(84);
    expect($details->interestRate)->toBe(6.99);

    EnumAssertions::assertSameEnum(Frequency::monthly(), $details->paymentFrequency);
    EnumAssertions::assertSameEnum(EstablishmentFeeOccurrence::upfront(), $details->establishmentFeeOccurrence);
    EnumAssertions::assertSameEnum(PaymentMode::arrears(), $details->paymentMode);

    expect($details->toArray())->toMatchSnapshot();
});

it('maps financial details for financed establishment fees', function () {
    $details = FinancialDetails::fromLoan(
        Loan::factory()
            ->for(Application::factory()->targetAssister())
            ->commercialEntity()
            ->create([
                'bank_fees_financed' => true,
            ])
    );
    EnumAssertions::assertSameEnum(EstablishmentFeeOccurrence::financed(), $details->establishmentFeeOccurrence);
});

it('handles lender direct submission', function () {
    $details = FinancialDetails::fromLoan(
        Loan::factory()
            ->for(Application::factory()->targetLender())
            ->commercialEntity()
            ->create([
                'quoted_broker_fee' => 500.50,
                'quoted_term_months' => 84,
                'actual_writing_rate' => 6.99,
                'quoted_bank_fees' => 200,
                'bank_fees_financed' => false,
            ])
    );

    expect($details->brokerage)->toEqual(Money::make(0));
    expect($details->establishmentFee)->toEqual(Money::make(123.00));
    expect($details->originationFee)->toEqual(Money::make(990.00));
    expect($details->loanTermInMonths)->toBe(60);
    expect($details->interestRate)->toBe(6.99);

    EnumAssertions::assertSameEnum(Frequency::monthly(), $details->paymentFrequency);
    EnumAssertions::assertSameEnum(EstablishmentFeeOccurrence::upfront(), $details->establishmentFeeOccurrence);
    EnumAssertions::assertSameEnum(PaymentMode::arrears(), $details->paymentMode);

    expect($details->toArray())->toMatchSnapshot();
});
