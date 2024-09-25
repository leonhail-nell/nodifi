<?php

declare(strict_types=1);

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Quote;
use App\Lenders\Integrations\SocietyOne\Enum\RepaymentFrequency;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\SocietyOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-SocietyOne', 'Lenders-SocietyOne-Mapping');

it('correct sets quote repayment frequency', function (string $frequency) {
    $this->application->loan->update([
        'requested_payment_frequency' => (string) Frequency::$frequency(),
    ]);

    $quote = Quote::fromModel($this->application->loan, 'test-application-id');

    expect($quote->repaymentFrequency)->toBeInstanceOf(RepaymentFrequency::class);
    EnumAssertions::assertSameEnum(RepaymentFrequency::$frequency(), $quote->repaymentFrequency);
})->with([
    'Fortnightly' => ['fortnightly'],
    'Monthly' => ['monthly'],
]);

it('correctly maps the quote', function () {
    expect(Quote::fromModel($this->application->loan, 'test-quote-id')->toArray())->toMatchSnapshot();
});

it('set the amount correctly', function (?string $target, int $amount) {
    $this->application->forceFill([
        'target' => $target,
    ])->save();

    $this->application->loan->update([
        'requested_required_loan_amount' => 5000,
        'actual_required_loan_amount' => 21000,
    ]);

    expect(Quote::fromModel($this->application->loan, 'test-quote-id')->amount)->toEqual(Money::make($amount));
})->with([
    'Assister' => ['Assister', 21000],
    'Lender' => ['Lender', 21000],
    'Null' => [null, 21000],
]);
