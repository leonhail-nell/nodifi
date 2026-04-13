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
            name: $request->input('name'),
            description: $request->input('description'),
            loanProduct: $request->input('loanProduct') ? LoanProduct::from($request->input('loanProduct')) : null,
            amountRequired: $request->input('amountRequired'),
            balloonRequested: (float) $request->input('balloon.amount'),
            balloonMethod: FinancialMethod::tryFromNull($request->input('balloon.method')) ?: FinancialMethod::Dollar,
            balloonPercentage: (float) $request->input('balloon.percentage'),
            termRequested: $request->input('termRequested') ? TermRequested::from((int) $request->input('termRequested')) : null,
            assetType: $request->input('assetType') ? AssetType::from($request->input('assetType')) : null,
            subAssetType: $request->input('subAssetType'),
            electricVehicle: $request->input('electricVehicle') ? ElectricVehicle::from($request->input('electricVehicle')) : null,
            assetCondition: $request->input('assetCondition') ? Condition::from($request->input('assetCondition')) : null,
            vehicleYear: $request->input('assetYear'),
            saleType: $request->input('saleType') ? SaleType::from($request->input('saleType')) : null,
            residentialStatus: $request->input('residentialStatus') ? ResidentialSituation::from($request->input('residentialStatus')) : null,
            termCurrentResidential: Date::parse($request->input('termCurrentResidential')),
            employmentType: $request->input('employmentStatus') ? EmploymentJobStatus::from($request->input('employmentStatus')) : null,
            termCurrentEmployment: Date::parse($request->input('termCurrentEmployment')),
            creditHistory: $request->input('creditStatus') ? CreditStatus::from($request->input('creditStatus')) : null,
            propertyOwner: $request->input('propertyOwner'),
            previousBankrupt: $request->input('previouslyBankrupt'),
            vehiclePurchasePrice: $request->input('purchasePrice'),
            deposit: $request->input('deposit'),
            payoutAmount: $request->input('payoutAmount'),
            businessIncomeVerificationMethod: $request->input('businessIncomeVerificationMethod')
                ? IncomeVerificationMethod::from($request->input('businessIncomeVerificationMethod'))
                : null,
            paymentTerms: PaymentTerm::tryFrom($request->input('paymentTerms')) ?: PaymentTerm::inArrears(),
            creditScoreRange: $request->input('creditScore'),
            dateOfBirth: Date::parse($request->input('dateOfBirth')),
            customerDiscountRate: $request->input('customerDiscountRate'),
            requestedBrokerFee: $request->input('requestedBrokerFee'),
            brokerageAmount: $request->input('brokerageAmount'),
            brokerageMethod: $request->input('brokerageMethod'),
            abnRegisteredTerm: $request->input('abnRegisteredTerm'),
            gstRegisteredTerm: $request->input('gstRegisteredTerm'),
            preferredRate: $request->input('preferredRate'),
            assetBroker: YesNo::fromBooleanValue(Auth::user()->userSetting->asset_broker)->value ?? 'No',
            nvic: $request->input('nvic'),
            tradeInValue: $request->input('tradeInValue')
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
