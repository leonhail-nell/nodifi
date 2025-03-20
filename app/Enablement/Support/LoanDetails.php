<?php

declare(strict_types=1);

namespace App\Enablement\Support;

use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final readonly class LoanDetails
{
    public function __construct(
        public ProductType $productType,
        public Money $costOfPurchases,
        public Money $requestedLoanAmount,
        public bool $ppsrFeeFinanced,
        public bool $riskFeeFinanced,
        public bool $originationFeeFinanced,
        public bool $establishmentFeeFinanced,
        public bool $otherBankFeesFinanced,
        public Money $ppsrFee,
        public Money $riskFee,
        public Money $originationFee,
        public Money $establishmentFee,
        public Money $otherBankFees,
        public Frequency $paymentFrequency,
        public int $paymentTerm,
        public ?CarbonInterface $settlementDate,
    ) {}

    public static function fromUpdateLoanDetailsRequest(UpdateLoanDetailsRequest $request, Application $application): self
    {
        return new self(
            productType: ProductType::from($request->input('productType')),
            costOfPurchases: new Money($application->purchases()->sum('required_loan_amount')),
            requestedLoanAmount: new Money($request->input('requiredLoanAmount')),
            ppsrFeeFinanced: $request->boolean('feeRequirements.ppsrFeeFinanced'),
            riskFeeFinanced: $request->boolean('feeRequirements.riskFeeFinanced'),
            originationFeeFinanced: $request->boolean('feeRequirements.originationFeeFinanced'),
            establishmentFeeFinanced: $request->boolean('feeRequirements.establishmentFeeFinanced'),
            otherBankFeesFinanced: $request->boolean('feeRequirements.otherBankFeesFinanced'),
            ppsrFee: new Money($request->input('feeRequirements.ppsrFee') ?: 0),
            riskFee: new Money($request->input('feeRequirements.riskFee') ?: 0),
            originationFee: new Money($request->input('feeRequirements.originationFee') ?: 0),
            establishmentFee: new Money($request->input('feeRequirements.establishmentFee') ?: 0),
            otherBankFees: new Money($request->input('feeRequirements.otherBankFees') ?: 0),
            paymentFrequency: Frequency::from($request->input('paymentFrequency')),
            paymentTerm: $request->integer('paymentTerm'),
            settlementDate: $request->date('settlementDate'),
        );
    }

    public function amountRequired(): Money
    {
        return $this->productType->isSecured()
            ? Money::make($this->costOfPurchases)
            : Money::make($this->requestedLoanAmount);
    }

    public function amountFinanced(): Money
    {
        return $this->amountRequired()->add($this->totalFinancedFees());
    }

    public function totalFees(): Money
    {
        return (new Money(0))->add(
            $this->ppsrFee,
            $this->riskFee,
            $this->originationFee,
            $this->establishmentFee,
            $this->otherBankFees,
        );
    }

    public function totalFinancedFees(): Money
    {
        return (new Money(0))->add(
            $this->ppsrFeeFinanced ? $this->ppsrFee : new Money(0),
            $this->riskFeeFinanced ? $this->riskFee : new Money(0),
            $this->originationFeeFinanced ? $this->originationFee : new Money(0),
            $this->establishmentFeeFinanced ? $this->establishmentFee : new Money(0),
            $this->otherBankFeesFinanced ? $this->otherBankFees : new Money(0),
        );
    }

    public function totalUpfrontFees(): Money
    {
        return $this->totalFees()->minus($this->totalFinancedFees());
    }

    public function maturityDate(): ?CarbonInterface
    {
        return $this->settlementDate?->startOfDay()->add(
            $this->paymentFrequency->interval()->times($this->paymentTerm),
        );
    }
}
