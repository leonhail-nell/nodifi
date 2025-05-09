<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Controllers;

use App\ApplicationForms\Data\Models\UpdateCreditProposalDisclosureData;
use App\Enablement\Quotes\Actions\SaveCpddPreference;
use App\Enablement\Quotes\Http\Requests\SaveCpddPreferenceRequest;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Lender;
use Illuminate\Validation\ValidationException;

class SaveCpddPreferenceController
{
    public function __invoke(
        SaveCpddPreferenceRequest $request,
        Application $application,
        ApplicationQuote $applicationQuote,
        SaveCpddPreference $saveCpddPreference,
    ) {
        throw_if(
            condition: $request->user()->userSetting->bid ?? true,
            exception: ValidationException::withMessages([
                'user' => 'Cannot update CPDD preference for a BID user.',
            ]),
        );

        throw_if(
            condition: $application->isClosed(),
            exception: ValidationException::withMessages([
                'application' => 'Cannot update CPDD preference for closed application.',
            ]),
        );

        $applicationIsForBusiness = ($application->loan?->product_type ?: ProductType::defaultForApplication($application))?->isForBusinessPurposes();
        $quoteIsForBusiness = $applicationQuote->loanCalculator?->input->type->isForBusinessPurposes();
        throw_if(
            condition: $applicationQuote->isLoanCalculator() && $applicationIsForBusiness !== $quoteIsForBusiness,
            exception: ValidationException::withMessages([
                'productType' => 'Cannot update CPDD preference as the product type is incompatible.',
            ]),
        );

        $saveCpddPreference(
            applicationQuote: $applicationQuote,
            lender: Lender::where('slug', $request->input('lender'))->first(),
            otherLenderName: $request->input('otherLenderName'),
            cpddData: UpdateCreditProposalDisclosureData::fromSaveCpddPreferenceRequest($request),
        );

        return response()->noContent();
    }
}
