<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Enablement\Support\LoanDetails;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AssetCategory;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AssetType;
use App\Lenders\Integrations\Pepper\Support as Pepper;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ApplicationSpecification extends ValidatorSpecification
{
    public function __construct(
        private Application $application,
    ) {}

    public function rules(): array
    {
        return [
            'Lender Notes' => [
                'nullable',
                'string',
                'max:10000',
            ],
            'Primary Person' => [
                'required',
            ],
            'One Purchase' => [
                'accepted',
            ],
            'Sale Type' => [
                'required',
                Rule::in([
                    SaleType::dealer(),
                    SaleType::privateSale(),
                    SaleType::refinance(),
                ]),
            ],
            'Customer Rate' => [
                'nullable',
                'numeric',
                'max:100',
                'min:0',
            ],
            'Loan Term' => [
                'nullable',
                'integer',
            ],
            'Origination Fee' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100000',
            ],
            'Establishment Fee' => [
                'nullable',
                'numeric',
                'min:0',
                'max:5000',
            ],
            'Balloon' => [
                'nullable',
                'numeric',
                'min:0',
                'max:1000000',
            ],
            'Trade in Amount' => [
                'numeric',
                'min:0',
                'max:1000000',
            ],
            'Payout Amount' => [
                'numeric',
                'min:0',
                'max:1000000',
            ],
            'Cash Deposit' => [
                'numeric',
                'min:0',
                'max:1000000',
            ],
            'Term with Balloon' => [
                'accepted',
            ],
            'Payment Terms' => [
                'nullable',
                Rule::in([
                    PaymentTerm::inArrears(),
                ]),
            ],
            'Total Income' => [
                'accepted',
            ],
            'Primary Purchase Kind' => [
                'nullable',
                'accepted',
            ],
            'Secondary Purchase for Jetski' => [
                'accepted',
            ],
            'Secondary Purchase for Boat' => [
                'accepted',
            ],
            'Amount Financed' => [
                'required',
                'numeric',
                'min:5000',
            ],
            'Required Amount' => [
                'required',
                'numeric',
                'min:5000',
            ],
            'Monthly Repayment' => [
                'required',
                'gt:0',
            ],
            'Changing Circumstances' => [
                'accepted',
            ],
            'No Primary Purchase' => [
                'accepted',
            ],
        ];
    }

    public function data(): array
    {
        $details = LoanDetails::fromApplication($this->application);

        $primaryPurchase = $this->application->primaryPurchase();

        return [
            'Lender Notes' => Str::of($this->application->loan?->submission_comments ?: '')
                ->stripHtml()
                ->stripUnicode()
                ->toString(),
            'Primary Person' => $this->application->primaryApplicant(),
            'One Purchase' => $this->isPurchaseValid(),
            'No Primary Purchase' => filled($primaryPurchase),
            'Primary Purchase Kind' => is_null($primaryPurchase)
                || $primaryPurchase->hasKind(...array_keys(AssetType::map())),
            'Secondary Purchase for Jetski' => ! $this
                ->application
                ->primaryPurchase()
                ?->hasKind(Kinds\Purchase::jetski()),
            'Secondary Purchase for Boat' => ! $this
                ->application
                ->primaryPurchase()
                ?->hasKind(Kinds\Purchase::boatTrailered()),
            'Sale Type' => $this->application->loan?->sale_type,
            'Customer Rate' => $details->loanRate,
            'Loan Term' => $details->paymentTermInMonths(),
            'Origination Fee' => $details->originationFee->toFloat(),
            'Establishment Fee' => $details->establishmentFee->toFloat(),
            'Balloon' => $details->balloon()->amount->toFloat(),
            'Trade in Amount' => $details->tradeIn()->toFloat(),
            'Payout Amount' => $details->payout()->toFloat(),
            'Purchase Amount' => $details->amountPurchased()->toFloat(),
            'Deposit' => $details->cashDeposit()->toFloat(),
            'Term with Balloon' => ! ($details->paymentTermInMonths() > 60 && $details->balloon()->amount->isPositive()),
            'Payment Terms' => $details->paymentTerms,
            'Total Income' => $this->application
                ->peopleOnPartTree()
                ->filter->isApplicant()
                ->flatMap->incomes
                ->reject->isPrevious()
                ->unique->id
                ->map->monthly_amount
                ->map->toFloat()
                ->sum() > 0,
            'Amount Financed' => $details->amountFinanced()->toFloat(),
            'Required Amount' => $details->amountRequired()->toFloat(),
            'Monthly Repayment' => $details->monthlyRepayment()->toFloat(),
            'Changing Circumstances' => new Pepper\Application($this->application)->anyForeseeableChangesImpactingLoanRepayment() !== null,
        ];
    }

    public function messages(): array
    {
        return [
            'Primary Person' => [
                'required' => 'The application must have a primary person.',
            ],
            'One Purchase' => [
                'accepted' => 'A Pepper application must have a single purchase, with the exception of boats and jetskis.',
            ],
            'Term with Balloon' => [
                'accepted' => 'Balloons are not allowed on a Pepper loan term greater than 60 months.',
            ],
            'Sale Type' => [
                'in' => 'The :attribute must be "Dealer", "Private Sale", or "Refinance".',
            ],
            'Payment Terms' => [
                'in' => 'The :attribute must be "In Arrears".',
            ],
            'Total Income' => [
                'accepted' => 'The applicant(s) must have an income greater than $0.',
            ],
            'Primary Purchase Kind' => [
                'accepted' => sprintf(
                    'The primary purchase must be one of "%s".',
                    collect(array_keys(AssetType::map()))
                        ->map(fn ($key) => Kinds\Purchase::from($key)->label)
                        ->join('", "'),
                ),
            ],
            'Secondary Purchase for Jetski' => [
                'accepted' => 'A jetski can have a single light trailer as a secondary purchase.',
            ],
            'Secondary Purchase for Boat' => [
                'accepted' => 'A boat can have a light trailer and/or marine engine as secondary purchases.',
            ],
            'Changing Circumstances' => [
                'accepted' => 'The "Changing Circumstances" question must be completed in either the BID or CPD section.',
            ],
            'No Primary Purchase' => [
                'accepted' => 'No asset exists, please add the asset to be purchased.',
            ],
        ];
    }

    public function withValidator(
        Validator $validator,
    ): Validator {
        return $validator->sometimes(
            attribute: 'Loan Term',
            rules: [
                'min:12',
                'max:84',
            ],
            callback: fn () => AssetCategory::tryFrom($this
                ->application
                ->purchases
                ->first()
                ?->kind_id
            )?->isOtherGoods(),
        );
    }

    public function transform(
        SpecificationMessage $message,
        string $field,
        string $errorName,
        string $errorMessage,
    ): SpecificationMessage {
        return $message
            ->model($this->application->loan)
            ->infoIf(in_array($field, ['Secondary Purchase for Jetski', 'Secondary Purchase for Boat']));
    }

    private function isPurchaseValid(): bool
    {
        $primary = $this->application->primaryPurchase();

        $additionals = $this
            ->application
            ->purchases
            ->reject->is($primary)
            ->values();

        // A boat can have a marine engine and a trailer.
        if ($primary?->hasKind(Kinds\Purchase::boatTrailered(), Kinds\Purchase::boatMoared())) {
            return $additionals->count() <= 2
                && $additionals->reject->hasKind(Kinds\Purchase::lightTrailer(), Kinds\Purchase::marineEngine())->isEmpty()
                && $additionals->filter->hasKind(Kinds\Purchase::lightTrailer())->count() <= 1
                && $additionals->filter->hasKind(Kinds\Purchase::marineEngine())->count() <= 1;
        }

        // A jetski can have a trailer.
        if ($primary?->hasKind(Kinds\Purchase::jetski())) {
            return $additionals->count() <= 1
                && $additionals->reject->hasKind(Kinds\Purchase::lightTrailer())->isEmpty();
        }

        // For everything else there should be only one purchase.
        return is_null($primary) || $additionals->isEmpty();
    }
}
