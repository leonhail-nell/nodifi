<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\UpdateLoanDetails;
use App\Enablement\Data\Responses\FundingInsuranceData;
use App\Enablement\Data\Responses\LoanDetailsData;
use App\Enablement\Data\Responses\PayoutData;
use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Enums\ApiGroup;
use App\Enums\LoanTerm;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use App\OpenApi\Attributes;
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

        return LoanDetailsData::fromLoan(
            $updateLoanDetails(
                requiredLoanAmount: Money::makeWhen($request->input('requiredLoanAmount')),
                loan: $application->loan()->firstOrFail(),
                lender: Lender::find($request->integer('lender')),
                otherLenderName: $request->input('otherLenderName'),
                loanReference: $request->input('loanReference'),
                loanTerm: LoanTerm::tryFrom($request->integer('loanTerm')),
                balloon: Money::makeWhen($request->input('balloon')),
                loanRate: $request->float('loanRate'),
                baseRate: $request->float('baseRate'),
                brokerage: Money::makeWhen($request->input('brokerage')),
                paymentFrequency: Frequency::tryFromNull($request->input('paymentFrequency')),
                paymentTerms: PaymentTerm::tryFrom($request->input('paymentTerms')),
                monthlyRepayment: Money::makeWhen($request->input('monthlyRepayment')),
                monthlyAccountFees: Money::makeWhen($request->input('monthlyAccountFees')),
                saleType: SaleType::tryFrom($request->input('feeRequirements.saleType')),
                fundingInsurance: FundingInsuranceData::fromUpdateLoanDetailsRequest($request),
                payout: PayoutData::fromUpdateLoanDetailsRequest($request),
                personalLoanReason: PersonalLoanReason::tryFromNull($request->input('feeRequirements.personalLoanReason')),
                lenderNotes: $request->input('lenderNotes'),
            )
        );
    }
}
