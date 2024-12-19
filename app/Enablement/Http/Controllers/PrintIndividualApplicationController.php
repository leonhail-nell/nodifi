<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Data\FileDownloadData;
use App\Documents\ApplicationForIndividualApplicantDocument;
use App\Documents\Documents;
use App\Models\Application\Application;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use Illuminate\Validation\ValidationException;

class PrintIndividualApplicationController
{
    use GeneratesPdfUrl;

    public function __invoke(
        Application $application,
        Documents $documents,
    ) {
        throw_if(
            $application->applicant_type?->isBusiness(),
            ValidationException::withMessages([
                'application' => 'The application must be for an individual.',
            ]),
        );

        $document = new ApplicationForIndividualApplicantDocument(
            application: $application,
        );

        $path = $documents
            ->generatePdf($document)
            ->save(vsprintf('application-pdf/%s/%s.pdf', [
                $application->guid,
                $document->name(),
            ]));

        return FileDownloadData::fromUri(self::fileUrl($path));
    }
}
