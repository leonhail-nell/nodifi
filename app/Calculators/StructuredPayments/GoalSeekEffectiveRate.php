<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\Constants;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Log\Logger;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use MathPHP\NumericalAnalysis\RootFinding\NewtonsMethod;

final class GoalSeekEffectiveRate
{
    /**
     * @return array{Collection<int, ScheduledPayment>, BigDecimal}
     */
    public function __invoke(
        BalancedAmortisationCalculator $amortisation,
        BigDecimal $startingRate,
    ): array {
        $effectiveRate = NewtonsMethod::solve(
            function: fn ($effectiveRate, $amortisation) => (new CalculateEffectiveRate(
                schedule: $amortisation->schedule,
                paymentFrequency: $amortisation->input->paymentFrequency,
                paymentTerm: $amortisation->input->paymentTerm,
                principal: $amortisation->input->financedAmountExBrokerage,
                balance: $amortisation->totalAmountPayable,
                balancedPayment: $amortisation->balancedPayment,
                actualPaymentAmount: $amortisation->actualPaymentAmount,
                annualEffectiveRate: $effectiveRate,
            ))->interest->toFloat(),
            args: [
                $startingRate->toFloat(),
                $amortisation,
            ],
            target: 0,
            tol: 0.095
        );

        Log::when(is_nan($effectiveRate), function (Logger $log) use ($amortisation, $startingRate) {
            /** @var Application|null */
            $application = request()->route('application');

            /** @var Calculator|null */
            $calculator = request()->route('calculator');

            $log->info('Unable to determine effective rate during goal seek', [
                'application' => $application?->guid,
                'calculator' => $calculator?->id,
                'startingRate' => $startingRate->toFloat(),
                'input' => (array) $amortisation->input,
            ]);
        });

        $effectiveRate = (is_nan($effectiveRate) ? $startingRate : BigDecimal::of($effectiveRate));

        return [
            (new CalculateEffectiveRate(
                schedule: $amortisation->schedule,
                paymentFrequency: $amortisation->input->paymentFrequency,
                paymentTerm: $amortisation->input->paymentTerm,
                principal: $amortisation->input->financedAmountExBrokerage,
                balance: $amortisation->totalAmountPayable,
                balancedPayment: $amortisation->balancedPayment,
                actualPaymentAmount: $amortisation->actualPaymentAmount,
                annualEffectiveRate: $effectiveRate->toFloat(),
            ))->schedule,
            $effectiveRate->toScale(scale: Constants::DEFAULT_SCALE, roundingMode: RoundingMode::HALF_EVEN),
        ];
    }
}
