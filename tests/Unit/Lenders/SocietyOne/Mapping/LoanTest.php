<?php

declare(strict_types=1);

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Loan;
use App\Lenders\Integrations\SocietyOne\Enum\RepaymentFrequency;
use App\Nodifi\Enum\Values\Frequency;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\SocietyOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-SocietyOne', 'Lenders-SocietyOne-Mapping');

it('correct sets loan repayment frequency', function (string $frequency) {
    $this->application->loan->update([
        'requested_payment_frequency' => (string) Frequency::$frequency(),
    ]);

    $loan = Loan::fromModel($this->application->loan);

    expect($loan->repaymentFrequency)->toBeInstanceOf(RepaymentFrequency::class);
    EnumAssertions::assertSameEnum(RepaymentFrequency::$frequency(), $loan->repaymentFrequency);
})->with([
    'Fortnightly' => ['fortnightly'],
    'Monthly' => ['monthly'],
]);
