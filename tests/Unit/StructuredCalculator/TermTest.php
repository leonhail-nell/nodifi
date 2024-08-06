<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\Term;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(Term::class, function () {
    /**
     * @var (callable(): \App\Nodifi\Enum\Values\PaymentTerm) $paymentTerm
     */
    it('resolves term from periods', function (
        int $periods,
        PaymentFrequency $frequency,
        string $startDate,
        string $endDate,
        callable $paymentTerm,
    ) {
        test()->travelTo('2024-07-25');

        expect(Term::fromPeriods(Date::today(), $periods, $frequency, $paymentTerm()))
            ->startDate->toDateString()->toEqual($startDate)
            ->endDate->toDateString()->toEqual($endDate);
    })->with([
        'Weekly - Advance' => [52, PaymentFrequency::Weekly, '2024-07-25', '2025-07-24', fn () => PaymentTerm::inAdvance()],
        'Fortnightly - Advance' => [26, PaymentFrequency::Fortnightly, '2024-07-25', '2025-07-24', fn () => PaymentTerm::inAdvance()],
        'Monthly - Advance' => [12, PaymentFrequency::Monthly, '2024-07-25', '2025-07-25', fn () => PaymentTerm::inAdvance()],
        'Quarterly - Advance' => [4, PaymentFrequency::Quarterly, '2024-07-25', '2025-07-25', fn () => PaymentTerm::inAdvance()],
        'Half-Yearly - Advance' => [2, PaymentFrequency::HalfYearly, '2024-07-25', '2025-07-25', fn () => PaymentTerm::inAdvance()],
        'Annually - Advance' => [1, PaymentFrequency::Annual, '2024-07-25', '2025-07-25', fn () => PaymentTerm::inAdvance()],

        'Weekly - Arrears' => [52, PaymentFrequency::Weekly, '2024-08-01', '2025-07-31', fn () => PaymentTerm::inArrears()],
        'Fortnightly - Arrears' => [26, PaymentFrequency::Fortnightly, '2024-08-08', '2025-08-07', fn () => PaymentTerm::inArrears()],
        'Monthly - Arrears' => [12, PaymentFrequency::Monthly, '2024-08-25', '2025-08-25', fn () => PaymentTerm::inArrears()],
        'Quarterly - Arrears' => [4, PaymentFrequency::Quarterly, '2024-10-25', '2025-10-25', fn () => PaymentTerm::inArrears()],
        'Half-Yearly - Arrears' => [2, PaymentFrequency::HalfYearly, '2025-01-25', '2026-01-25', fn () => PaymentTerm::inArrears()],
        'Annually - Arrears' => [1, PaymentFrequency::Annual, '2025-07-25', '2026-07-25', fn () => PaymentTerm::inArrears()],
    ]);
});
