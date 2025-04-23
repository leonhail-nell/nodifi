<?php

declare(strict_types=1);

namespace App\Enablement\Support;

use App\Calculators\Constants;
use App\Enablement\Enums\BrokerageMethod;
use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FixedPayment;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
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
        public FinancialMethod $balloonMethod,
        public Money $balloonAmount,
        public float $balloonPercentage,
        public FinancialMethod $brokerageMethod,
        public Money $brokerageAmountIncGst,
        public BigDecimal $brokeragePercentageIncGst,
    ) {}

    public static function fromUpdateLoanDetailsRequest(UpdateLoanDetailsRequest $request, Application $application): self
    {
        return new self(
            productType: ProductType::from($request->input('productType')),
            costOfPurchases: new Money($application->purchasesAndPolicies->filter->is_financed->sum('required_loan_amount')),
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
            settlementDate: $application->status?->isClosedWon()
                ? $request->date('settlementDate')
                : $request->date('estimatedSettlement'),
            balloonMethod: FinancialMethod::tryFromNull($request->input('balloon.method')) ?: FinancialMethod::Dollar,
            balloonAmount: new Money($request->input('balloon.amount') ?: 0),
            balloonPercentage: $request->float('balloon.percentage'),
            brokerageMethod: BrokerageMethod::from($request->input('brokerage.method'))->toFinancialMethod(),
            brokerageAmountIncGst: BrokerageMethod::from($request->input('brokerage.method')) === BrokerageMethod::IncGstDollar
                ? $request->money('brokerage.amountIncGst')
                : $request->money('brokerage.amountExGst')->addGst(),
            brokeragePercentageIncGst: BigDecimal::of($request->float('brokerage.percentageExGst') ?: 0)
                ->multipliedBy(1.1),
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
        return $this
            ->amountRequired()
            ->add($this->totalFinancedFees());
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

    public function balloon(): FixedPayment
    {
        return FixedPayment::forMethod(
            method: $this->balloonMethod,
            amount: $this->balloonAmount,
            ofAmount: $this->requestedLoanAmount,
            percentage: BigDecimal::of($this->balloonPercentage ?: 0)
        );
    }

    public function brokerageIncGst(): FixedPayment
    {
        return FixedPayment::forMethod(
            method: $this->brokerageMethod,
            amount: $this->brokerageAmountIncGst,
            ofAmount: $this->requestedLoanAmount,
            percentage: $this->brokeragePercentageIncGst,
        );
    }

    public function brokerageExGst(): FixedPayment
    {
        return FixedPayment::forMethod(
            method: $this->brokerageMethod,
            amount: $this->brokerageAmountIncGst->removeGst(),
            ofAmount: $this->requestedLoanAmount,
            percentage: $this->brokeragePercentageIncGst
                ->dividedBy(11, Constants::DEFAULT_SCALE, RoundingMode::HALF_UP)
                ->multipliedBy(10),
        );
    }
}
