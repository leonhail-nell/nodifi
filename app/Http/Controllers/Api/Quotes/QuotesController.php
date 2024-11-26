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
use App\Data\Quotes\QuoteSettingData;
use App\Data\Quotes\QuoteSettingDetailedData;
use App\Data\Quotes\ResultData;
use App\Enums\ApiGroup;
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
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;

class QuotesController extends Controller
{
    #[Operation('Read Quotes')]
    #[Tag(ApiGroup::Quotes->value)]
    #[Request(ListQuotesRequest::class)]
    #[Response(QuoteSettingData::class, isPaginated: true)]
    public function index(ListQuotesRequest $request, ListQuotes $listQuotes)
    {
        $this->authorize('viewAny', QuoteSetting::class);

        return $listQuotes($request, $request->integer('template'));
    }

    #[Operation('Run Quote')]
    #[Tag(ApiGroup::Quotes->value)]
    #[Request(RunQuoteRequest::class)]
    #[Response([
        'results' => [ResultData::class],
    ])]
    public function run(RunQuoteRequest $request, RunQuote $runQuote)
    {
        return [
            ...$request->all(),
            'results' => $runQuote($request),
        ];
    }

    #[Operation('Create Quote')]
    #[Tag(ApiGroup::Quotes->value)]
    #[Request(RunQuoteRequest::class)]
    #[Response(QuoteSettingData::class, status: HttpResponse::HTTP_CREATED)]
    public function store(RunQuoteRequest $request, CreateQuoteSetting $createQuoteSetting)
    {
        return $createQuoteSetting($request);
    }

    #[Operation('Read Quote')]
    #[Tag(ApiGroup::Quotes->value)]
    #[Response(QuoteSettingDetailedData::class)]
    public function show(QuoteSetting $quoteSetting, QuoteController $proxy)
    {
        $this->authorize('view', $quoteSetting);

        if ($quoteSetting->template) {
            $proxy->runQuoteSetting($quoteSetting);
        }

        return QuoteSettingDetailedData::fromQuoteSetting($quoteSetting);
    }

    #[Operation('Update Quote')]
    #[Tag(ApiGroup::Quotes->value)]
    #[Request(EditQuoteRequest::class)]
    #[Response(QuoteSettingDetailedData::class)]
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
            balloonRequested: $request->balloonRequested,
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

    #[Operation('Generate PDF')]
    #[Tag(ApiGroup::Quotes->value)]
    #[Response([
        'file-url' => 'https://nodifi.cloud/path/to/pdf',
    ])]
    public function generatePDF(QuoteSetting $quoteSetting, GenerateQuotePDF $generateQuotePDF, GenerateQuotePDFRequest $request, GetAccessibleUsers $getAccessibleUsers)
    {
        $this->authorize('view', $quoteSetting);

        return $generateQuotePDF($quoteSetting->id, $request->input('lenders'));
    }

    #[Operation('Delete Quote')]
    #[Tag(ApiGroup::Quotes->value)]
    #[Response(description: 'Returns an empty 200 response on success.')]
    public function destroy(QuoteSetting $quoteSetting, DeleteQuote $deleteQuote)
    {
        $this->authorize('delete', $quoteSetting);

        return $deleteQuote($quoteSetting);
    }
}
