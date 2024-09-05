<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\UpdateLoanDetails;
use App\Enablement\Data\Responses\FundingInsuranceData;
use App\Enablement\Data\Responses\LoanDetailsData;
use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Enums\ApiGroup;
use App\Enums\LoanTerm;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use App\OpenApi\Attributes;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;

class UpdateLoanDetailsController
{
    #[Attributes\Operation(
        name: 'Update Loan Details',
        description: 'Update specific loan details.'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(LoanDetailsData::class)]
    public function __invoke(
        UpdateLoanDetailsRequest $request,
        Application $application,
        UpdateLoanDetails $updateLoanDetails,
    ): LoanDetailsData {
        Gate::denyIf($application->isClosed());

        $isSecured = $application->loan->isSecured();

        return LoanDetailsData::fromLoan(
            $updateLoanDetails(
                loan: $application->loan,
                lender: $request->input('lender'),
                loanReference: $request->input('loanReference'),
                loanTerm: LoanTerm::tryFromNull($request->input('loanTerm')),
                balloon: $isSecured ? Money::make($request->input('balloon')) : null,
                loanRate: $request->input('loanRate'),
                baseRate: $request->input('baseRate'),
                brokerage: Money::make($request->input('brokerage')),
                paymentFrequency: Frequency::tryFromNull($request->input('paymentFrequency')),
                paymentTerms: $isSecured ? PaymentTerm::tryFrom($request->input('paymentTerms')) : null,
                monthlyRepayment: Money::make($request->input('monthlyRepayment')),
                monthlyAccountFees: Money::make($request->input('monthlyAccountFees')),
                saleType: $isSecured ? SaleType::tryFrom($request->input('saleType')) : null,
                fundingInsurance: FundingInsuranceData::fromUpdateLoanDetailsRequest($request),
                payoutQuote: Money::make($request->input('payoutQuote')),
                payoutQuoteExpiry: Date::parse($request->date('payoutQuoteExpiry')),
                actualPayoutAmount: Money::make($request->input('actualPayoutAmount')),
                lenderNotes: $request->input('lenderNotes'),
            )
        );
    }
}
