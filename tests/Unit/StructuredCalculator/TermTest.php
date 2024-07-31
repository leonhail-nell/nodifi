<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\Term;
use App\Calculators\StructuredPayments\Enums\PaymentMode;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(Term::class, function () {
    /**
     * @var (callable(): \App\Nodifi\Enum\Values\Frequency) $frequency
     */
    it('resolves term from periods', function (
        int $periods,
        callable $frequency,
        string $startDate,
        string $endDate,
        PaymentMode $paymentMode,
    ) {
        test()->travelTo('2024-07-25');

        expect(Term::fromPeriods(Date::today(), $periods, $frequency(), $paymentMode))
            ->startDate->toDateString()->toEqual($startDate)
            ->endDate->toDateString()->toEqual($endDate);
    })->with([
        'Weekly - Advance' => [52, fn () => Frequency::weekly(), '2024-07-25', '2025-07-24', PaymentMode::Advance],
        'Fortnightly - Advance' => [26, fn () => Frequency::fortnightly(), '2024-07-25', '2025-07-24', PaymentMode::Advance],
        'Monthly - Advance' => [12, fn () => Frequency::monthly(), '2024-07-25', '2025-07-25', PaymentMode::Advance],
        'Quarterly - Advance' => [4, fn () => Frequency::quarterly(), '2024-07-25', '2025-07-25', PaymentMode::Advance],
        'Half-Yearly - Advance' => [2, fn () => Frequency::halfYearly(), '2024-07-25', '2025-07-25', PaymentMode::Advance],
        'Annually - Advance' => [1, fn () => Frequency::annual(), '2024-07-25', '2025-07-25', PaymentMode::Advance],

        'Weekly - Arrears' => [52, fn () => Frequency::weekly(), '2024-08-01', '2025-07-31', PaymentMode::Arrears],
        'Fortnightly - Arrears' => [26, fn () => Frequency::fortnightly(), '2024-08-08', '2025-08-07', PaymentMode::Arrears],
        'Monthly - Arrears' => [12, fn () => Frequency::monthly(), '2024-08-25', '2025-08-25', PaymentMode::Arrears],
        'Quarterly - Arrears' => [4, fn () => Frequency::quarterly(), '2024-10-25', '2025-10-25', PaymentMode::Arrears],
        'Half-Yearly - Arrears' => [2, fn () => Frequency::halfYearly(), '2025-01-25', '2026-01-25', PaymentMode::Arrears],
        'Annually - Arrears' => [1, fn () => Frequency::annual(), '2025-07-25', '2026-07-25', PaymentMode::Arrears],
    ]);
});
