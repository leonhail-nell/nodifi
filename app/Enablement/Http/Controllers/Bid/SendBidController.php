<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Bid;

use App\ApplicationForms\Data\Models\UpdateBidData;
use App\ApplicationForms\Data\Models\UpdateBidLenderData;
use App\Data\FileDownloadData;
use App\Documents\Jobs\SendBidDocumentToSign;
use App\Enablement\Actions\ValidateBidDocument;
use App\Enablement\Http\Requests\Bid\UpdateBidDetailsRequest;
use App\Models\Application\Application;
use App\Models\Application\BidLender;
use App\Nodifi\Services\GenerateBidPdfService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SendBidController
{
    public function __invoke(Application $application, UpdateBidDetailsRequest $request, ValidateBidDocument $validateBidDocument)
    {
        GenerateBidPdfService::$routeName = 'bid';

        throw_unless(
            condition: $application->bid,
            exception: ValidationException::withMessages([
                'application' => 'Missing bid document',
            ]),
        );

        $data = UpdateBidData::fromUpdateBidDetailsRequest($request)->toArray();

        filled($application->bid)
            ? $application->bid()->update($data)
            : $application->bid()->create($data);

        DB::transaction(function () use ($application, $validateBidDocument) {
            $application->bid->bidLenders()->save(
                BidLender::make(
                    UpdateBidLenderData::fromLoan($application->loan()->firstOrFail())->toArray()
                )
            );

            $validateBidDocument($application);

            throw_unless(
                condition: $application->bid->primary_lender && $application->bid->alternative_lender,
                exception: ValidationException::withMessages([
                    'application' => 'Missing bid primary or alternative lender',
                ]),
            );

            (new GenerateBidPdfService($application->refresh(), false))->run();

            SendBidDocumentToSign::dispatch($application);
        });

        return FileDownloadData::fromUri(
            $application->refresh()->bid?->file_url ?? ''
        );
    }
}
