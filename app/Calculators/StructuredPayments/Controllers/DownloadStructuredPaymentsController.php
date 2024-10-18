<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;

class DownloadStructuredPaymentsController
{
    #[Attributes\Operation('Download Amortisation Schedule')]
    #[Attributes\Tag(ApiGroup::Tools->value)]
    #[Attributes\Response(
        description: 'A download response containing the CSV.',
        type: 'text/csv'
    )]
    public function __invoke(Application $application, ?Calculator $calculator = null)
    {
        $calculator ??= $application->calculators()->amortisationSchedule()->forLoan()->first();

        abort_unless(
            $calculator?->isAmortisationCalculator() ?: false,
            Response::HTTP_NOT_FOUND,
        );

        /**
         * @var \App\Calculators\StructuredPayments\Data\AmortisationFormData $input
         */
        $input = $calculator->input;
        $amortisationCalculator = AmortisationCalculator::fromInput($input->toInput());

        return response()->streamDownload(function () use ($amortisationCalculator) {
            $fh = fopen('php://output', 'w');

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
