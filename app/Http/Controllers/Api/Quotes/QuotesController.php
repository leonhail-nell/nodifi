<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Quotes;

use App\Actions\Quotes\CreateQuoteSetting;
use App\Actions\Quotes\DeleteQuote;
use App\Actions\Quotes\EditQuote;
use App\Actions\Quotes\GenerateQuotePDF;
use App\Actions\Quotes\ListQuotes;
use App\Actions\Quotes\RunQuote;
use App\Actions\Users\GetAccessibleUsers;
use App\Data\Quotes\QuoteSettingDetailedData;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\TermRequested;
use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Http\Requests\Api\Quotes\EditQuoteRequest;
use App\Http\Requests\Api\Quotes\GenerateQuotePDFRequest;
use App\Http\Requests\Api\Quotes\ListQuotesRequest;
use App\Http\Requests\Api\Quotes\RunQuoteRequest;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;

class QuotesController
{
    public function index(ListQuotesRequest $request, ListQuotes $listQuotes)
    {
        return $listQuotes($request, $request->integer('template'));
    }

    public function run(RunQuoteRequest $request, RunQuote $runQuote)
    {
        return [
            ...$request->all(),
            'results' => $runQuote($request),
        ];
    }

    public function store(RunQuoteRequest $request, CreateQuoteSetting $createQuoteSetting)
    {
        return $createQuoteSetting($request);
    }

    public function show(QuoteSetting $quoteSetting, GetAccessibleUsers $getAccessibleUsers)
    {
        abort_unless(
            Auth::user()->id === $quoteSetting->user_id ||
            $getAccessibleUsers
                ->__invoke(Auth::user())
                ->toCollection()
                ->pluck('id')
                ->contains($quoteSetting->user_id),
            403
        );

        return QuoteSettingDetailedData::fromQuoteSetting($quoteSetting);
    }

    public function edit(QuoteSetting $quoteSetting, EditQuoteRequest $request, EditQuote $editQuote, GetAccessibleUsers $getAccessibleUsers, QuoteController $proxy)
    {
        abort_unless(
            Auth::user()->id === $quoteSetting->user_id ||
            $getAccessibleUsers
                ->__invoke(Auth::user())
                ->toCollection()
                ->pluck('id')
                ->contains($quoteSetting->user_id),
            403
        );

        /** @var QuoteSetting $newQuoteSetting */
        $newQuoteSetting = $editQuote(
            quoteSetting: $quoteSetting,
            name: $request->name,
            description: $request->description,
            loanProduct: $request->loanProduct ? LoanProduct::from($request->loanProduct) : null,
            amountRequired: $request->amountRequired,
            balloonRequested: $request->balloonRequested,
            termRequested: $request->termRequested ? TermRequested::from((int) $request->termRequested) : null,
            assetType: $request->assetType ? AssetType::from($request->assetType) : null,
            subAssetType: $request->subAssetType,
            assetCondition: $request->assetCondition ? Condition::from($request->assetCondition) : null,
            vehicleYear: $request->assetYear,
            saleType: $request->saleType ? SaleType::from($request->saleType) : null,
            residentialStatus: $request->residentialStatus ? ResidentialSituation::from($request->residentialStatus) : null,
            termCurrentResidential: Date::parse($request->termCurrentResidential),
            employmentType: $request->employmentStatus ? EmploymentJobStatus::from($request->employmentStatus) : null,
            termCurrentEmployment: Date::parse($request->termCurrentEmployment),
            creditHistory: $request->creditStatus ? CreditStatus::from($request->creditStatus) : null,
            propertyOwner: $request->propertyOwner,
            previousBankrupt: $request->previousBankrupt,
            vehiclePurchasePrice: $request->purchasePrice,
            deposit: $request->deposit,
            payoutAmount: $request->payoutAmount,
            businessIncomeVerificationMethod: $request->businessIncomeVerificationMethod
                ? IncomeVerificationMethod::from($request->businessIncomeVerificationMethod)
                : null,
            paymentTerms: $request->paymentTerms
                ? PaymentTerm::from($request->paymentTerms)
                : null,
            creditScoreRange: $request->creditScoreRange,
            dateOfBirth: Date::parse($request->dateOfBirth),
            customerDiscountRate: $request->customerDiscountRate,
            requestedBrokerFee: $request->requestedBrokerFee,
            brokerageAmount: $request->brokerageAmount,
            brokerageMethod: $request->brokerageMethod,
            abnRegisteredTerm: $request->abnRegisteredTerm,
            gstRegisteredTerm: $request->gstRegisteredTerm,
        );

        $proxy->runQuoteSetting($newQuoteSetting);

        return QuoteSettingDetailedData::fromQuoteSetting($newQuoteSetting);
    }

    public function generatePDF(QuoteSetting $quoteSetting, GenerateQuotePDF $generateQuotePDF, GenerateQuotePDFRequest $request, GetAccessibleUsers $getAccessibleUsers)
    {
        abort_unless(
            Auth::user()->id === $quoteSetting->user_id ||
            $getAccessibleUsers
                ->__invoke(Auth::user())
                ->toCollection()
                ->pluck('id')
                ->contains($quoteSetting->user_id),
            403
        );

        return $generateQuotePDF($quoteSetting->id, $request->input('lenders'));
    }

    public function destroy(QuoteSetting $quoteSetting, DeleteQuote $deleteQuote)
    {
        return $deleteQuote($quoteSetting);
    }
}
