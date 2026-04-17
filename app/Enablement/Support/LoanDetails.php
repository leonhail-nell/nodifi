<?php

declare(strict_types=1);

namespace App\Enablement\Support;

use App\Calculators\Constants;
use App\Enablement\Data\ScheduledPaymentData;
use App\Enablement\Enums\BrokerageMethod;
use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\RepaymentType;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FixedPayment;
use App\Nodifi\Support\NormalisePaymentTerm;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Carbon\CarbonInterface;
use Illuminate\Database\RecordNotFoundException;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * @property Collection<array-key, ScheduledPaymentData> $scheduledPayments
 */
final class LoanDetails
{
    public function __construct(
        public ProductType $productType,
        public Money $priceOfPurchases,
        public Money $cashDepositOfPurchases,
        public Money $tradeInOfPurchases,
        public Money $payoutOfPurchases,
        public Money $priceOfFinancedPolicies,
        public Money $gstOfCommercialInvestmentProperties,
        public Money $stampDutyOfCommercialInvestmentProperties,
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
        public float $baseRate,
        public float $loanRate,
        public PaymentTerm $paymentTerms,
        public ?CarbonInterface $settlementDate,
        public FinancialMethod $balloonMethod,
        public Money $balloonAmount,
        public float $balloonPercentage,
        public FinancialMethod $brokerageMethod,
        public Money $brokerageAmountIncGst,
        public BigDecimal $brokeragePercentageIncGst,
        public bool $isGstExempt,
        public Money $gstFreeAmount,
        public bool $isCarLoan,
        public bool $lctApplies,
        public bool $isFuelEfficient,
        public bool $itcApplies,
        public Money $monthlyAccountKeepingFee,
        public Money $regularRepayment,
        public bool $isRegularRepaymentAdjusted,
        public bool $isEffectiveRateAdjusted,
        public ?Lender $lender,
        public Money $lenderRebate,
        public ?RepaymentType $repaymentType = null,
        public Collection $scheduledPayments = new Collection(),
    ) {}

    public static function fromUpdateLoanDetailsRequest(UpdateLoanDetailsRequest $request, Application $application): self
    {
        return new self(
            productType: ProductType::from($request->input('productType')),
            priceOfPurchases: new Money($application
                ->purchases
                ->filter->is_financed
                ->sum('purchase_price')),
            cashDepositOfPurchases: new Money($application->purchases->sum('cash_deposit')),
            tradeInOfPurchases: new Money($application->purchases->sum('trade_in_amount')),
            payoutOfPurchases: new Money($application->purchases->sum('payout_amount')),
            priceOfFinancedPolicies: new Money($application
                ->policies
                ->filter->is_financed
                ->sum('purchase_price')),
            gstOfCommercialInvestmentProperties: new Money($application->purchases->sum('gst_on_property')),
            stampDutyOfCommercialInvestmentProperties: new Money($application->purchases->sum('stamp_duty')),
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
            baseRate: $request->float('baseRate'),
            loanRate: $request->float('loanRate'),
            paymentTerms: PaymentTerm::tryFromNull($request->input('paymentTerms')) ?: PaymentTerm::inAdvance(),
            balloonMethod: FinancialMethod::tryFromNull($request->input('balloon.method')) ?: FinancialMethod::Dollar,
            balloonAmount: new Money($request->input('balloon.amount') ?: 0),
            balloonPercentage: $request->float('balloon.percentage'),
            brokerageMethod: BrokerageMethod::from($request->input('brokerage.method'))->toFinancialMethod(),
            brokerageAmountIncGst: BrokerageMethod::from($request->input('brokerage.method')) === BrokerageMethod::IncGstDollar
                ? $request->money('brokerage.amountIncGst')
                : $request->money('brokerage.amountExGst')->addGst(),
            brokeragePercentageIncGst: BigDecimal::of($request->float('brokerage.percentageExGst') ?: 0)
                ->multipliedBy(1.1),
            itcApplies: $request->boolean('itcApplies'),
            isGstExempt: $request->boolean('isGstExempt'),
            gstFreeAmount: $request->money('gstFreeAmount'),
            isCarLoan: $request->boolean('isCarLoan'),
            lctApplies: $request->boolean('lctApplies'),
            isFuelEfficient: $request->boolean('isFuelEfficient'),
            monthlyAccountKeepingFee: $request->money('monthlyAccountFees'),
            regularRepayment: $request->money('regularRepayment'),
            isRegularRepaymentAdjusted: $request->boolean('isRegularRepaymentAdjusted'),
            isEffectiveRateAdjusted: $request->boolean('isEffectiveRateAdjusted'),
            lender: Lender::find($request->integer('lender')),
            lenderRebate: $request->money('feeRequirements.lenderRebate'),
            repaymentType: RepaymentType::tryFromNull($request->input('repaymentType')),
            scheduledPayments: $request
                ->collect('structuredPayments')
                ->map(fn ($arr) => ScheduledPaymentData::fromRequestArray($arr)),
        );
    }

    public static function fromLoan(Loan $loan): self
    {
        throw_if(
            is_null($loan->application),
            new RuntimeException('Loan has no application.')
        );

        return self::fromApplication($loan->application);
    }

    public static function fromApplication(Application $application): self
    {
        $loan = $application->loan ?: throw new RecordNotFoundException('Application has no loan.');

        return new self(
            productType: $loan->product_type
                ?: ProductType::defaultForApplication($application)
                ?: ProductType::ChattelMortgageSSA,
            priceOfPurchases: new Money($application
                ->purchases
                ->filter->is_financed
                ->sum('purchase_price')),
            cashDepositOfPurchases: new Money($application->purchases->sum('cash_deposit')),
            tradeInOfPurchases: new Money($application->purchases->sum('trade_in_amount')),
            payoutOfPurchases: new Money($application->purchases->sum('payout_amount')),
            priceOfFinancedPolicies: new Money($application
                ->policies
                ->filter->is_financed
                ->sum('purchase_price')),
            gstOfCommercialInvestmentProperties: new Money($application->purchases->sum('gst_on_property')),
            stampDutyOfCommercialInvestmentProperties: new Money($application->purchases->sum('stamp_duty')),
            requestedLoanAmount: new Money($loan->actual_required_loan_amount),
            ppsrFeeFinanced: $loan->ppsr_fee_financed,
            riskFeeFinanced: $loan->risk_fee_financed,
            originationFeeFinanced: $loan->origination_fee_financed,
            establishmentFeeFinanced: $loan->bank_fees_financed,
            otherBankFeesFinanced: $loan->other_bank_fees_financed,
            ppsrFee: new Money($loan->actual_ppsr_fee),
            riskFee: new Money($loan->actual_risk_fee),
            originationFee: new Money($loan->actual_broker_fee),
            establishmentFee: new Money($loan->actual_bank_fees),
            otherBankFees: new Money($loan->actual_other_bank_fees),
            paymentFrequency: Frequency::tryFromNull($loan->actual_payment_frequency) ?: Frequency::monthly(),
            paymentTerm: $loan->actual_term_payments,
            baseRate: $loan->actual_base_rate ?: 0,
            loanRate: $loan->actual_customer_rate ?: 0,
            paymentTerms: PaymentTerm::tryFromNull($loan->actual_payment_terms) ?: PaymentTerm::inAdvance(),
            settlementDate: $application->status?->isClosedWon()
                ? $application->settlement_date
                : $loan->estimated_settlement,
            isGstExempt: $loan->is_gst_exempt,
            gstFreeAmount: new Money($loan->gst_free_amount),
            isCarLoan: $loan->is_car_loan,
            lctApplies: $loan->lct_applies,
            isFuelEfficient: $loan->is_fuel_efficient,
            monthlyAccountKeepingFee: new Money($loan->actual_account_fee),
            regularRepayment: new Money($loan->regular_repayment),
            isRegularRepaymentAdjusted: $loan->is_regular_repayment_adjusted,
            balloonMethod: $loan->balloon_method,
            balloonAmount: new Money($loan->actual_balloon),
            balloonPercentage: $loan->balloon_percentage ?: 0,
            brokerageMethod: $loan->brokerage_method,
            brokerageAmountIncGst: new Money($loan->actual_broker_commission_inc_gst),
            brokeragePercentageIncGst: BigDecimal::of($loan->brokerage_percentage ?: 0),
            itcApplies: $loan->itc_applies,
            isEffectiveRateAdjusted: $loan->is_effective_rate_adjusted,
            lender: $loan->actualLender,
            lenderRebate: new Money($loan->actual_lender_rebate),
            repaymentType: $loan->repayment_type,
            scheduledPayments: $loan->scheduledPayments->map(ScheduledPaymentData::fromScheduledPayment(...)),
        );
    }

    public function withRegularRepayment(Money $regularRepayment): self
    {
        return tap(clone $this, fn ($dto) => $dto->regularRepayment = $regularRepayment);
    }

    public function financedPolicies(): Money
    {
        return $this->productType->isSecured()
            ? $this->priceOfFinancedPolicies
            : new Money();
    }

    public function amountPurchased(): Money
    {
        return $this->productType->isSecured()
            ? $this->priceOfPurchases
            : $this->requestedLoanAmount;
    }

    public function amountPurchasedExGst(): Money
    {
        if ($this->isGstExempt) {
            return $this->amountPurchased();
        }

        return $this->amountPurchased()->removeGst();
    }

    public function amountRequired(): Money
    {
        return $this->productType->isSecured()
            ? Money::make($this->amountPurchased())
                ->add($this->financedPolicies())
                ->add($this->payoutOfPurchases)
                ->minus($this->cashDepositOfPurchases->add($this->tradeInOfPurchases))
                ->add($this->gstOfCommercialInvestmentProperties->add($this->stampDutyOfCommercialInvestmentProperties))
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
        $paymentTerm = ($this->paymentTerms === PaymentTerm::inAdvance()) && ! $this->hasBalloon()
            ? $this->paymentTerm - 1
            : $this->paymentTerm;

        return $this->settlementDate?->startOfDay()->add(
            $this->paymentFrequency->interval()->times($paymentTerm),
        );
    }

    public function balloon(): FixedPayment
    {
        return FixedPayment::forMethod(
            method: $this->balloonMethod,
            amount: $this->balloonAmount,
            ofAmount: $this->amountRequired(),
            percentage: BigDecimal::of($this->balloonPercentage ?: 0)
        );
    }

    public function brokerageIncGst(): FixedPayment
    {
        return FixedPayment::forMethod(
            method: $this->brokerageMethod,
            amount: $this->brokerageAmountIncGst,
            ofAmount: $this->amountRequired(),
            percentage: $this->brokeragePercentageIncGst,
        );
    }

    public function brokerageExGst(): FixedPayment
    {
        return FixedPayment::forMethod(
            method: $this->brokerageMethod,
            amount: $this->brokerageAmountIncGst->removeGst(),
            ofAmount: $this->amountRequired(),
            percentage: BigDecimal::of(
                $this->brokeragePercentageIncGst
                    ->dividedBy(11, Constants::DEFAULT_SCALE, RoundingMode::HALF_UP)
                    ->multipliedBy(10)
            )->toScale(2, RoundingMode::HALF_UP)
        );
    }

    public function cashDeposit(): Money
    {
        if (! in_array($this->productType, [
            ProductType::ChattelMortgageSSA,
            ProductType::ConsumerLoan,
            ProductType::InvestmentCommercialProperty,
        ])) {
            return new Money();
        }

        return $this->cashDepositOfPurchases;
    }

    public function tradeIn(): Money
    {
        if (! in_array($this->productType, [
            ProductType::ChattelMortgageSSA,
            ProductType::ConsumerLoan,
            ProductType::InvestmentCommercialProperty,
        ])) {
            return new Money();
        }

        return $this->tradeInOfPurchases;
    }

    public function payout(): Money
    {
        if (! in_array($this->productType, [
            ProductType::ChattelMortgageSSA,
            ProductType::ConsumerLoan,
            ProductType::InvestmentCommercialProperty,
        ])) {
            return new Money();
        }

        return $this->payoutOfPurchases;
    }

    public function adjustedRegularRepayment(): Money
    {
        return $this->isRegularRepaymentAdjusted ? $this->regularRepayment : new Money();
    }

    public function monthlyRepayment(): Money
    {
        $regularRepayment = $this->productType === ProductType::LeaseNovatedLease
            ? $this->regularRepayment->addGst()
            : $this->regularRepayment;

        return $regularRepayment
            ->normaliseFrequency($this->paymentFrequency, Frequency::monthly())
            ->add($this->monthlyAccountKeepingFee);
    }

    public function paymentTermInMonths(): int
    {
        return NormalisePaymentTerm::fromPayments($this->paymentFrequency, $this->paymentTerm)->numberOfMonthsInclusive();
    }

    public function lenderRebate(): Money
    {
        if (! in_array($this->productType, [
            ProductType::ChattelMortgageSSA,
            ProductType::ConsumerLoan,
            ProductType::LeaseNovatedLease,
            ProductType::RentalOperatingLease,
            ProductType::InvestmentCommercialProperty,
        ])) {
            return new Money();
        }

        return $this->lenderRebate;
    }

    private function hasBalloon(): bool
    {
        return $this->productType->supportsBalloon() &&
            $this->balloonAmount->isPositive();
    }
}
