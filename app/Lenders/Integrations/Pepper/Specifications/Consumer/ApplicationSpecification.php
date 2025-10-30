<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Enablement\Support\LoanDetails;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AssetCategory;
use App\Models\Application\Application;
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
                'integer',
                'min:1',
                'max:1',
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
        ];
    }

    public function data(): array
    {
        $details = LoanDetails::fromApplication($this->application);

        return [
            'Lender Notes' => Str::of($this->application->loan?->submission_comments ?: '')
                ->stripHtml()
                ->stripUnicode()
                ->toString(),
            'Primary Person' => $this->application->primaryApplicant(),
            'One Purchase' => $this->application->purchases->count(),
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
        ];
    }

    public function messages(): array
    {
        return [
            'Primary Person' => [
                'required' => 'The application must have a primary person.',
            ],
            'One Purchase' => [
                'max' => 'Pepper only supports up to one purchase.',
                'min' => 'A Pepper secured application must have a purchase.',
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
        return $message->model($this->application->loan);
    }
}
