<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\BalancedAmortisationCalculator;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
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
    public function __invoke(Application $application)
    {
        abort_unless(
            $form = $application->calculators()->amortisationSchedule()->first()?->input,
            Response::HTTP_NOT_FOUND
        );

        /** @var \App\Calculators\StructuredPayments\Data\AmortisationFormData $form */
        $input = $form->toInput();

        $calculator = $input->additionalPayments->isNotEmpty()
            ? new BalancedAmortisationCalculator($input)
            : new AmortisationCalculator($input);

        return response()->streamDownload(function () use ($calculator) {
            $fh = fopen('php://output', 'w');

            fputcsv($fh, [
                'Period',
                'Date',
                'Running Principal',
                'Principal',
                'Interest',
                'Payment',
                'Running Balance',
            ]);

            foreach ($calculator->schedule as $payment) {
                fputcsv($fh, [
                    $payment->period,
                    $payment->date->format('d/m/Y'),
                    $payment->remainingPrincipal->toDollars(),
                    $payment->principal->toDollars(),
                    $payment->interest->toDollars(),
                    $payment->amount->toDollars(),
                    $payment->runningBalance->toDollars(),
                ]);
            }

            fclose($fh);
        }, "amortisation-schedule-{$application->guid}.csv", [
            'Content-Type' => 'text/csv',
        ]);
    }
}
