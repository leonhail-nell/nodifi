<?php

declare(strict_types=1);

namespace App\Calculators\LoanCalculators\Controllers;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Models\Application\Calculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DownloadAmortisationScheduleCsvController
{
    public function __invoke(
        Request $request,
        Calculator $calculator,
    ) {
        Gate::forUser($request->user())
            ->authorize('view-loan-calculator', $calculator);

        $amortisationCalculator = AmortisationCalculator::fromInput(
            AmortisationFormData::fromCalculator($calculator)->toInput()
        );

        return response()->streamDownload(function () use ($amortisationCalculator) {
            throw_unless(
                is_resource($fh = fopen('php://output', 'w')),
                'Failed to open output stream.'
            );

            fputcsv($fh, [
                'Period',
                'Date',
                'Payment',
                'Principal',
                'Interest',
                'Remaining Principal',
                'Balance Inc Interest',
            ]);

            foreach ($amortisationCalculator->schedule as $payment) {
                fputcsv($fh, [
                    $payment->period,
                    $payment->date->toDateString(),
                    $payment->amount->toDollars(),
                    $payment->principal->toDollars(),
                    $payment->interest->toDollars(),
                    $payment->remainingPrincipal->toDollars(),
                    $payment->runningBalance->toDollars(),
                ]);
            }

            fclose($fh);
        }, "amortisation-schedule-{$calculator->id}.csv", [
            'Content-Type' => 'text/csv',
        ]);
    }
}
