<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ViewCreditProposalDisclosuresRequest;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Storage;

class DownloadCreditProposalDisclosure
{
    public function __invoke(ViewCreditProposalDisclosuresRequest $request, Application $application)
    {
        return response()->streamDownload(function () use ($application) {
            echo Storage::get("CreditProposalDisclosure-{$application->guid}.pdf");
            Storage::delete("CreditProposalDisclosure-{$application->guid}.pdf");
        }, "CreditProposalDisclosure-{$application->guid}.pdf");
    }
}
