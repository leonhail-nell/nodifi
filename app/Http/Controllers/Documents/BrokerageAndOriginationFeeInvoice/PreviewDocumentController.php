<?php

declare(strict_types=1);

namespace App\Http\Controllers\Documents\BrokerageAndOriginationFeeInvoice;

use App\Documents\Documents;
use App\Http\Controllers\Controller;
use App\Http\Requests\Documents\BrokerageAndOriginationFeeInvoice\DownloadDocumentRequest;
use App\Models\Application\Application;

class PreviewDocumentController extends Controller
{
    public function __invoke(
        DownloadDocumentRequest $request,
        Documents $documents,
    ) {
        $application = Application::firstWhere('guid', $request->input('applicationGuid'));

        $this->authorize('view', $application);

        return $documents
            ->generatePdf($request->document(
                application: $application,
                preview: true
            ))
            ->inline();
    }
}
