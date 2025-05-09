<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Controllers;

use App\Enablement\Quotes\Actions\SaveLoanDetails;
use App\Enablement\Quotes\Http\Requests\SaveLoanDetailsRequest;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Lender;
use Illuminate\Validation\ValidationException;

class SaveLoanDetailsController
{
    public function __invoke(
        SaveLoanDetailsRequest $request,
        Application $application,
        ApplicationQuote $applicationQuote,
        SaveLoanDetails $saveLoanDetails,
    ) {
        throw_if(
            condition: $application->requiresBid() || $application->requiresCpdd(),
            exception: ValidationException::withMessages([
                'application' => 'Cannot update loan details for BID or CPDD application.',
            ]),
        );

        throw_if(
            condition: $application->isClosed(),
            exception: ValidationException::withMessages([
                'application' => 'Cannot update loan details for closed application.',
            ]),
        );

        $applicationIsForBusiness = ($application->loan?->product_type ?: ProductType::defaultForApplication($application))?->isForBusinessPurposes();
        $quoteIsForBusiness = $applicationQuote->loanCalculator?->input->type->isForBusinessPurposes();
        throw_if(
            condition: $applicationQuote->isLoanCalculator() && $applicationIsForBusiness !== $quoteIsForBusiness,
            exception: ValidationException::withMessages([
                'productType' => 'Cannot update loan details as the product type does not match.',
            ]),
        );

        $saveLoanDetails(
            applicationQuote: $applicationQuote,
            lender: Lender::where('slug', $request->input('lender'))->first(),
            otherLenderName: $request->input('otherLenderName'),
        );

        return response()->noContent();
    }
}
