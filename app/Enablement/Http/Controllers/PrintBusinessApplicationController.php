<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Data\FileDownloadData;
use App\Documents\ApplicationForBusinessApplicantDocument;
use App\Documents\DataTransferObjects\ApplicationForBusiness\ConfigData;
use App\Documents\Documents;
use App\Enablement\Http\Requests\PrintApplicationForBusinessRequest;
use App\Models\Application\Application;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use Illuminate\Validation\ValidationException;

class PrintBusinessApplicationController
{
    use GeneratesPdfUrl;

    public function __invoke(
        PrintApplicationForBusinessRequest $request,
        Application $application,
        Documents $documents,
    ) {
        throw_if(
            $application->applicant_type?->isPerson(),
            ValidationException::withMessages([
                'application' => 'The application must be for a business applicant.',
            ]),
        );

        $document = new ApplicationForBusinessApplicantDocument(
            application: $application,
            config: ConfigData::fromRequest($request),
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
