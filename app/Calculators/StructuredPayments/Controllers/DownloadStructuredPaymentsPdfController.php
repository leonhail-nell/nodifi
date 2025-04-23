<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Documents\AmortisationSchedule;
use App\Documents\Documents;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use Illuminate\Http\Response;

class DownloadStructuredPaymentsPdfController
{
    use GeneratesPdfUrl;

    public function __invoke(
        Application $application,
        Documents $documents,
        ?Calculator $calculator = null,
    ) {
        $calculator ??= $application->calculators()->amortisationSchedule()->forLoan()->first();

        abort_unless(
            $calculator?->isAmortisationCalculator() ?: false,
            Response::HTTP_NOT_FOUND,
        );

        return $documents->generatePdf(new AmortisationSchedule(
            application: $application,
            calculator: $calculator,
        ))->download();
    }
}
