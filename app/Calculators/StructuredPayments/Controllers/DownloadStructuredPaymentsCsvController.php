<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Models\Application\Application;
use App\Models\Application\Calculator;

class DownloadStructuredPaymentsCsvController
{
    public function __invoke(Application $application, ?Calculator $calculator = null)
    {
        $input = is_null($calculator)
            ? AmortisationFormData::fromApplication($application)
            : AmortisationFormData::fromCalculator($calculator);

        $amortisationCalculator = AmortisationCalculator::fromInput($input->toInput());

        return response()->streamDownload(function () use ($amortisationCalculator) {
            $fh = fopen('php://output', 'w');

            throw_if(
                $fh === false,
                exception: new \RuntimeException('Failed to open output stream.'),
            );

            fputcsv($fh, [
                'Period',
                'Date',
                'Payment',
                'Principal',
                'Interest',
                'Running Principal',
                'Running Balance',
            ]);

            foreach ($amortisationCalculator->schedule as $payment) {
                fputcsv($fh, [
                    $payment->period,
                    $payment->date->format('d/m/Y'),
                    $payment->amount->toDollars(),
                    $payment->principal->toDollars(),
                    $payment->interest->toDollars(),
                    $payment->remainingPrincipal->toDollars(),
                    $payment->runningBalance->toDollars(),
                ]);
            }

            fclose($fh);
        }, "amortisation-schedule-{$application->guid}.csv", [
            'Content-Type' => 'text/csv',
        ]);
    }
}
