<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Bid;

use App\Box\Box;
use App\Data\FileDownloadData;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ResendBidController
{
    public function __invoke(Application $application, Box $box)
    {
        throw_unless(
            condition: $application->bid?->document_id,
            exception: ValidationException::withMessages([
                'application' => 'Unable to upload the document to Box.',
            ]),
        );

        throw_if(
            condition: $application->bid->document_sent_at?->diffInMinutes(Date::now()) < 10,
            exception: ValidationException::withMessages([
                'application' => 'You can only resend the bid document once every 10 minutes.',
            ]),
        );

        $signRequest = $box->resendSignRequest(
            signRequestId: $application->bid->document_id,
        );

        throw_unless(
            condition: filled($signRequest),
            exception: ValidationException::withMessages([
                'application' => 'Unable to resend the bid document to the recipient.',
            ]),
        );

        $application->bid->update([
            'document_sent_at' => Date::now(),
        ]);

        Log::info('BID Document Resend Sign Request ', [
            'application' => $application->id,
            'sign request' => $application->bid->document_id,
        ]);

        return FileDownloadData::fromUri(
            $application->refresh()->bid->file_url ?? ''
        );
    }
}
