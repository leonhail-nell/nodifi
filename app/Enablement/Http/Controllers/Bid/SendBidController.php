<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Bid;

use App\ApplicationForms\Data\Models\UpdateBidLenderData;
use App\Data\FileDownloadData;
use App\Documents\Jobs\SendBidDocumentToSign;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\BidLender;
use App\Nodifi\Services\GenerateBidPdfService;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SendBidController
{
    #[Attributes\Operation(
        name: 'Send Bid document',
        description: 'Generate and send bid document to sign'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(FileDownloadData::class, Response::HTTP_CREATED)]
    public function __invoke(Application $application)
    {
        GenerateBidPdfService::$routeName = 'bid';

        throw_unless(
            condition: $application->bid,
            exception: ValidationException::withMessages([
                'application' => 'Missing bid document',
            ]),
        );

        DB::transaction(function () use ($application) {
            $application->bid->bidLenders()->save(
                BidLender::make(
                    UpdateBidLenderData::fromLoan($application->loan()->firstOrFail())->toArray()
                )
            );

            throw_unless(
                condition: $application->bid->primary_lender && $application->bid->alternative_lender,
                exception: ValidationException::withMessages([
                    'application' => 'Missing bid primary or alternative lender',
                ]),
            );

            (new GenerateBidPdfService($application, false))->run();

            SendBidDocumentToSign::dispatch($application);
        });

        return FileDownloadData::fromUri(
            $application->refresh()->bid?->file_url ?? ''
        );
    }
}
