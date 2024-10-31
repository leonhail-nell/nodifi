<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Controllers;

use App\ApplicationForms\Data\Models\UpdateBidData;
use App\Enablement\Quotes\Actions\SaveBidPreference;
use App\Enablement\Quotes\Http\Requests\SaveBidSecondaryPreferenceRequest;
use App\Enums\BidLenderType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Lender;
use Illuminate\Validation\ValidationException;

class SaveBidSecondaryPreferenceController
{
    public function __invoke(
        SaveBidSecondaryPreferenceRequest $request,
        Application $application,
        ApplicationQuote $applicationQuote,
        SaveBidPreference $saveBidPreference,
    ) {
        throw_unless(
            condition: $request->user()?->userSetting?->bid,
            exception: ValidationException::withMessages([
                'user' => 'Cannot update secondary BID preference for non-BID user.',
            ]),
        );

        throw_if(
            condition: $application->isClosed(),
            exception: ValidationException::withMessages([
                'application' => 'Cannot update secondary BID preference for closed application.',
            ]),
        );

        $saveBidPreference(
            applicationQuote: $applicationQuote,
            lender: Lender::where('slug', $request->input('lender'))->first(),
            otherLenderName: $request->input('otherLenderName'),
            type: BidLenderType::Alternative,
            bidData: UpdateBidData::fromSaveBidSecondaryPreferenceRequest($request),
        );

        return response()->noContent();
    }
}
