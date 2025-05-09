<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Controllers;

use App\ApplicationForms\Data\Models\UpdateBidData;
use App\Enablement\Quotes\Actions\SaveBidPreference;
use App\Enablement\Quotes\Http\Requests\SaveBidPreferenceRequest;
use App\Enums\Applications\ProductType;
use App\Enums\BidLenderType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Lender;
use Illuminate\Validation\ValidationException;

class SaveBidPreferenceController
{
    public function __invoke(
        SaveBidPreferenceRequest $request,
        Application $application,
        ApplicationQuote $applicationQuote,
        SaveBidPreference $saveBidPreference,
    ) {
        throw_unless(
            condition: $request->user()?->userSetting?->bid,
            exception: ValidationException::withMessages([
                'user' => 'Cannot update primary BID preference for non-BID user.',
            ]),
        );

        throw_if(
            condition: $application->isClosed(),
            exception: ValidationException::withMessages([
                'application' => 'Cannot update primary BID preference for closed application.',
            ]),
        );

        $applicationIsForBusiness = ($application->loan?->product_type ?: ProductType::defaultForApplication($application))?->isForBusinessPurposes();
        $quoteIsForBusiness = $applicationQuote->loanCalculator?->input->type->isForBusinessPurposes();
        throw_if(
            condition: $applicationQuote->isLoanCalculator() && $applicationIsForBusiness !== $quoteIsForBusiness,
            exception: ValidationException::withMessages([
                'productType' => 'Cannot update primary BID preference as the product type is incompatible.',
            ]),
        );

        $saveBidPreference(
            applicationQuote: $applicationQuote,
            lender: Lender::where('slug', $request->input('lender'))->first(),
            otherLenderName: $request->input('otherLenderName'),
            type: BidLenderType::Primary,
            bidData: UpdateBidData::fromSaveBidPreferenceRequest($request),
        );

        return response()->noContent();
    }
}
