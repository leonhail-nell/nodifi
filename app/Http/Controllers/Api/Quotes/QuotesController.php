<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Quotes;

use App\Actions\Quotes\CreateQuoteSetting;
use App\Actions\Quotes\DeleteQuote;
use App\Actions\Quotes\EditQuote;
use App\Actions\Quotes\ListQuotes;
use App\Actions\Quotes\RunQuote;
use App\Data\Quotes\QuoteSettingDetailedData;
use App\Documents\DataTransferObjects\Quotes\QuoteSettingData;
use App\Documents\Documents;
use App\Documents\IndicativeFinanceQuote;
use App\Enums\FinancialMethod;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\ElectricVehicle;
use App\Enums\Quote\TermRequested;
use App\Enums\YesNo;
use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Http\Controllers\Controller;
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
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;

class QuotesController extends Controller
{
    use GeneratesPdfUrl;

    public function index(ListQuotesRequest $request, ListQuotes $listQuotes)
    {
        $this->authorize('viewAny', QuoteSetting::class);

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

    public function show(QuoteSetting $quoteSetting, QuoteController $proxy)
    {
        $this->authorize('view', $quoteSetting);

        if ($quoteSetting->template || $quoteSetting->isApplicationQuote()) {
            $proxy->runQuoteSetting($quoteSetting);
        }

        return QuoteSettingDetailedData::fromQuoteSetting($quoteSetting);
    }

    public function edit(QuoteSetting $quoteSetting, EditQuoteRequest $request, EditQuote $editQuote, QuoteController $proxy)
    {
        $this->authorize('update', $quoteSetting);

        /** @var QuoteSetting $newQuoteSetting */
        $newQuoteSetting = $editQuote(
            quoteSetting: $quoteSetting,
            name: $request->name,
            description: $request->description,
            loanProduct: $request->loanProduct ? LoanProduct::from($request->loanProduct) : null,
            amountRequired: $request->amountRequired,
            balloonRequested: (float) $request->input('balloon.amount'),
            balloonMethod: FinancialMethod::tryFromNull($request->input('balloon.method')) ?: FinancialMethod::Dollar,
            balloonPercentage: (float) $request->input('balloon.percentage'),
            termRequested: $request->termRequested ? TermRequested::from((int) $request->termRequested) : null,
            assetType: $request->assetType ? AssetType::from($request->assetType) : null,
            subAssetType: $request->subAssetType,
            electricVehicle: $request->electricVehicle ? ElectricVehicle::from($request->electricVehicle) : null,
            assetCondition: $request->assetCondition ? Condition::from($request->assetCondition) : null,
            vehicleYear: $request->assetYear,
            saleType: $request->saleType ? SaleType::from($request->saleType) : null,
            residentialStatus: $request->residentialStatus ? ResidentialSituation::from($request->residentialStatus) : null,
            termCurrentResidential: Date::parse($request->termCurrentResidential),
            employmentType: $request->employmentStatus ? EmploymentJobStatus::from($request->employmentStatus) : null,
            termCurrentEmployment: Date::parse($request->termCurrentEmployment),
            creditHistory: $request->creditStatus ? CreditStatus::from($request->creditStatus) : null,
            propertyOwner: $request->propertyOwner,
            previousBankrupt: $request->previouslyBankrupt,
            vehiclePurchasePrice: $request->purchasePrice,
            deposit: $request->deposit,
            payoutAmount: $request->payoutAmount,
            businessIncomeVerificationMethod: $request->businessIncomeVerificationMethod
                ? IncomeVerificationMethod::from($request->businessIncomeVerificationMethod)
                : null,
            paymentTerms: PaymentTerm::tryFrom($request->input('paymentTerms')) ?: PaymentTerm::inArrears(),
            creditScoreRange: $request->creditScore,
            dateOfBirth: Date::parse($request->dateOfBirth),
            customerDiscountRate: $request->customerDiscountRate,
            requestedBrokerFee: $request->requestedBrokerFee,
            brokerageAmount: $request->brokerageAmount,
            brokerageMethod: $request->brokerageMethod,
            abnRegisteredTerm: $request->abnRegisteredTerm,
            gstRegisteredTerm: $request->gstRegisteredTerm,
            preferredRate: $request->preferredRate,
            assetBroker: YesNo::fromBooleanValue(Auth::user()->userSetting->asset_broker)?->value ?? 'No',
            nvic: $request->nvic,
            tradeInValue: $request->tradeInValue
        );

        $proxy->runQuoteSetting($newQuoteSetting);

        return QuoteSettingDetailedData::fromQuoteSetting($newQuoteSetting);
    }

    public function generatePDF(QuoteSetting $quoteSetting, GenerateQuotePDFRequest $request, Documents $documents)
    {
        $this->authorize('view', $quoteSetting);

        $document = new IndicativeFinanceQuote(
            quoteSetting: $quoteSetting,
            quoteSettingData: QuoteSettingData::fromQuoteSettingAndLenders($quoteSetting, $request->collect('lenders')),
            group: $request->authenticatedUser()->defaultGroup,
        );

        return $documents
            ->generatePdf($document)
            ->download();
    }

    public function destroy(QuoteSetting $quoteSetting, DeleteQuote $deleteQuote)
    {
        $this->authorize('delete', $quoteSetting);

        return $deleteQuote($quoteSetting);
    }
}
