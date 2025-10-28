<?php

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\FinancialDetails;
use App\Lenders\Integrations\Pepper\Enum\EstablishmentFeeOccurrence;
use App\Lenders\Integrations\Pepper\Enum\Frequency as EnumFrequency;
use App\Lenders\Integrations\Pepper\Enum\PaymentMode;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('resolves the payment mode from a loan.', function (?string $term, string $expected) {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->loan->update([
        'actual_payment_terms' => $term,
    ]);

    $data = FinancialDetails::fromModel($application);

    expect($data->paymentMode)->toBe(PaymentMode::from($expected));
    expect($data->toArray()['paymentMode'])->toBe($expected);
})->with([
    'arrears' => fn () => [PaymentTerm::inArrears()->value, PaymentMode::arrears()->value],
    'advance' => fn () => [PaymentTerm::inAdvance()->value, PaymentMode::advance()->value],
    'garbage' => fn () => ['asdf', PaymentMode::arrears()->value],
    'null' => fn () => [null, PaymentMode::arrears()->value],
]);

it('resolves the interest rate', function (?float $rate, float $expected) {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->loan->update([
        'actual_customer_rate' => $rate,
    ]);

    $data = FinancialDetails::fromModel($application);

    expect($data->interestRate)->toBe($expected);
    expect($data->toArray()['interestRate'])->toBe($expected);
})->with([
    'good rate' => [8.24, 8.24],
    'needs rounding' => [8.655, 8.66],
    'int' => [9, 9.0],
    'null' => [null, 0.0],
]);

it('resolves the term from a loan.', function (?string $frequency, ?int $term, string $expected) {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->loan->update([
        'actual_payment_frequency' => $frequency,
        'actual_term_payments' => $term,
    ]);

    $data = FinancialDetails::fromModel($application);

    expect($data->loanTermInMonths)->toBe($expected);
    expect($data->paymentFrequency)->toBe(EnumFrequency::monthly());
    expect($data->toArray()['loanTermInMonths'])->toBe($expected);
    expect($data->toArray()['paymentFrequency'])->toBe(EnumFrequency::monthly()->value);
})->with([
    'term in years' => fn () => [
        Frequency::annual()->value,
        2,
        '24',
    ],
    'term in months' => fn () => [
        Frequency::monthly()->value,
        12,
        '12',
    ],
    'null' => fn () => [
        null,
        null,
        '60',
    ],
]);

it('resolves the origination fee', function (?float $fee, float $expected) {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->loan->update([
        'actual_broker_fee' => $fee,
    ]);

    $data = FinancialDetails::fromModel($application);

    expect($data->originationFee)->toBe($expected);
    expect($data->toArray()['originationFee'])->toBe($expected);
})->with([
    'happy' => [202.56, 202.56],
    'needs rounding' => [202.555, 202.56],
    'null' => [null, 0.0],
]);

it('resolves the establishment fee', function (?float $fee, float $expected) {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->loan->update([
        'actual_bank_fees' => $fee,
    ]);

    $data = FinancialDetails::fromModel($application);

    expect($data->establishmentFee)->toBe($expected);
    expect($data->toArray()['establishmentFee'])->toBe($expected);
})->with([
    'happy' => [202.56, 202.56],
    'needs rounding' => [202.555, 202.56],
    'null' => [null, 0.0],
]);

it('resolves the establishment fee occurence', function (?bool $financed, string $expected) {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->loan->update([
        'bank_fees_financed' => $financed,
    ]);

    $data = FinancialDetails::fromModel($application);

    expect($data->establishmentFeeOccurrence)->toBe(EstablishmentFeeOccurrence::from($expected));
    expect($data->toArray()['establishmentFeeOccurrence'])->toBe($expected);
})->with([
    'yea' => [true, EstablishmentFeeOccurrence::financed()->value],
    'nah' => [false, EstablishmentFeeOccurrence::upfront()->value],
]);
