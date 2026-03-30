<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Data\Files\FileResult;
use App\Http\Controllers\GeneratePDFController;
use App\Models\Application\Application;
use App\Nodifi\MakeFile\pdf\ApplicationPdf;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;

final readonly class GenerateApplicationPdf
{
    use GeneratesPdfUrl;

    public function __invoke(Application $application): FileResult
    {
        // Build PDF data without generating a file (test-mode: 1 skips file generation)
        $response = ApplicationPdf::pdf([
            'application-id' => $application->id,
            'file' => 'application-pdf',
            'test-mode' => 1,
        ]);

        $pdfData = $response['data'];

        $fileName = 'application-pdf.pdf';
        $filePath = "application-pdf/{$application->guid}/{$fileName}";
        $blade = 'pdf.application-pdf';

        GeneratePDFController::generatePDF($filePath, $blade, $pdfData, $application);

        return new FileResult(
            filePath: $filePath,
            fileUrl: self::fileUrl($filePath),
            pdfData: $pdfData,
        );
    }
}
