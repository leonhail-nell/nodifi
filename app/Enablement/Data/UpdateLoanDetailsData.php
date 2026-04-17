<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Data\Input\ScheduledPayment;
use App\Calculators\StructuredPayments\Data\Output;
use App\Enablement\Enums\BrokerageMethod;
use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\Enums\RepaymentType;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FixedPayment;
use Brick\Math\BigDecimal;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

/**
 * @property Collection<array-key, ScheduledPaymentData> $scheduledPayments
 */
final class UpdateLoanDetailsData
{
    public function __construct(
        // General.
        public ProductType $productType,
        public ?Lender $lender,
        public ?string $otherLender,
        public ?string $loanReference,
        public ?string $lenderNotes,
        public ?PersonalLoanReason $personalLoanReason,

        // Payments.
        public ?Money $requiredLoanAmount,
        public int $paymentTerm,
        public FixedPayment $balloon,
        public ?float $baseRate,
        public ?float $loanRate,
        public bool $isEffectiveRateAdjusted,
        public BrokerageMethod $brokerageMethod,
        public Money $brokerageAmountIncGst,
        public Money $brokerageAmountExGst,
        public BigDecimal $brokeragePercentageExGst,
        public bool $itcApplies,
        public Frequency $paymentFrequency,
        public ?PaymentTerm $paymentTerms,
        public Money $regularRepayment,
        public bool $isRegularRepaymentAdjusted,
        public ?Money $monthlyAccountFees,
        public ?SaleType $saleType,
        public ?CarbonInterface $settlementDate,
        public ?CarbonInterface $estimatedSettlement,
        public bool $isGstExempt,
        public Money $gstFreeAmount,
        public bool $isCarLoan,
        public bool $lctApplies,
        public bool $isFuelEfficient,

        // Fees.
        public ?Money $establishmentFee,
        public ?bool $establishmentFeeFinanced,
        public ?Money $riskFee,
        public ?bool $riskFeeFinanced,
        public ?Money $ppsrFee,
        public ?bool $ppsrFeeFinanced,
        public ?Money $otherBankFees,
        public ?bool $otherBankFeesFinanced,
        public ?Money $originationFee,
        public ?bool $originationFeeFinanced,
        public ?Money $lenderRebate,
        public ?RepaymentType $repaymentType = null,

        public Collection $scheduledPayments = new Collection(),
    ) {}

    public static function fromUpdateLoanDetailsRequest(UpdateLoanDetailsRequest $request)
    {
        return new self(
            productType: $request->enum('productType', ProductType::class) ?: throw new RuntimeException('Unable to resolve `productType` from request.'),
            lender: Lender::find($request->integer('lender')),
            otherLender: $request->input('otherLenderName'),
            loanReference: $request->input('loanReference'),
            lenderNotes: $request->input('lenderNotes'),
            personalLoanReason: PersonalLoanReason::tryFromNull($request->input('feeRequirements.personalLoanReason')),

            requiredLoanAmount: Money::makeWhen($request->input('requiredLoanAmount')),
            balloon: FixedPayment::forMethod(
                FinancialMethod::tryFromNull($request->input('balloon.method')) ?: FinancialMethod::Dollar,
                $request->money('balloon.amount'),
                $request->money('requiredLoanAmount'),
                BigDecimal::of($request->input('balloon.percentage') ?: 0),
            ),
            paymentTerm: $request->integer('paymentTerm'),
            loanRate: $request->float('loanRate'),
            baseRate: $request->float('baseRate'),
            isEffectiveRateAdjusted: $request->boolean('isEffectiveRateAdjusted'),
            brokerageMethod: BrokerageMethod::tryFromNull($request->input('brokerage.method')) ?: BrokerageMethod::IncGstDollar,
            brokerageAmountIncGst: $request->money('brokerage.amountIncGst'),
            brokerageAmountExGst: $request->money('brokerage.amountExGst'),
            brokeragePercentageExGst: BigDecimal::of($request->float('brokerage.percentageExGst') ?: 0),
            itcApplies: $request->boolean('itcApplies'),
            paymentFrequency: Frequency::from($request->input('paymentFrequency')),
            paymentTerms: PaymentTerm::tryFrom($request->input('paymentTerms')),
            regularRepayment: Money::make($request->input('regularRepayment')),
            isRegularRepaymentAdjusted: $request->boolean('isRegularRepaymentAdjusted'),
            monthlyAccountFees: Money::makeWhen($request->input('monthlyAccountFees')),
            saleType: SaleType::tryFrom($request->input('feeRequirements.saleType')),
            settlementDate: $request->date('settlementDate'),
            estimatedSettlement: $request->date('estimatedSettlement'),
            isGstExempt: $request->boolean('isGstExempt'),
            gstFreeAmount: $request->money('gstFreeAmount'),
            isCarLoan: $request->boolean('isCarLoan'),
            lctApplies: $request->boolean('lctApplies'),
            isFuelEfficient: $request->boolean('isFuelEfficient'),

            establishmentFee: Money::make($request->input('feeRequirements.establishmentFee')),
            establishmentFeeFinanced: $request->boolean('feeRequirements.establishmentFeeFinanced'),
            riskFee: Money::make($request->input('feeRequirements.riskFee')),
            riskFeeFinanced: $request->boolean('feeRequirements.riskFeeFinanced'),
            ppsrFee: Money::make($request->input('feeRequirements.ppsrFee')),
            ppsrFeeFinanced: $request->boolean('feeRequirements.ppsrFeeFinanced'),
            otherBankFees: Money::make($request->input('feeRequirements.otherBankFees')),
            otherBankFeesFinanced: $request->boolean('feeRequirements.otherBankFeesFinanced'),
            originationFee: Money::make($request->input('feeRequirements.originationFee')),
            originationFeeFinanced: $request->boolean('feeRequirements.originationFeeFinanced'),
            lenderRebate: Money::make($request->input('feeRequirements.lenderRebate')),
            repaymentType: RepaymentType::tryFromNull($request->input('repaymentType')),

            scheduledPayments: $request
                ->collect('structuredPayments')
                ->map(fn ($arr) => ScheduledPaymentData::fromRequestArray($arr)),
        );
    }

    public static function fromApplication(Application $application): self
    {
        /** @var Loan $loan */
        $loan = $application->loan()->firstOrFail();

        return new self(
            productType: $loan->product_type
                ?: ProductType::defaultForApplication($application)
                ?: throw new RuntimeException('Unable to resolve `productType` from application.'),
            lender: Lender::find($loan->actual_lender_id),
            otherLender: $loan->other_lender_name,
            loanReference: $loan->actual_lender_reference,
            lenderNotes: $loan->submission_comments,
            personalLoanReason: PersonalLoanReason::tryFromNull($loan->personal_loan_reason),

            requiredLoanAmount: Money::makeWhen($loan->actual_required_loan_amount),
            balloon: $loan->balloon,
            paymentTerm: $loan->actual_term_payments,
            loanRate: $loan->actual_customer_rate,
            baseRate: $loan->actual_base_rate,
            isEffectiveRateAdjusted: $loan->is_effective_rate_adjusted,
            brokerageMethod: BrokerageMethod::fromFinancialMethodAndGstMethod(
                financialMethod: $loan->brokerage_method,
                gstMethod: $loan->brokerage_gst_method,
            ),
            brokerageAmountIncGst: $loan->brokerage_inc_gst->amount,
            brokerageAmountExGst: $loan->brokerage_ex_gst->amount,
            brokeragePercentageExGst: $loan->brokerage_ex_gst->asPercent(),
            itcApplies: $loan->itc_applies,
            paymentFrequency: Frequency::from($loan->actual_payment_frequency ?: Frequency::monthly()->value),
            paymentTerms: PaymentTerm::tryFromNull($loan->actual_payment_terms),
            regularRepayment: new Money($loan->regular_repayment),
            isRegularRepaymentAdjusted: $loan->is_regular_repayment_adjusted,
            monthlyAccountFees: Money::makeWhen($loan->actual_account_fee),
            saleType: SaleType::tryFrom($loan->sale_type),
            settlementDate: $application->settlement_date,
            estimatedSettlement: $loan->estimated_settlement,
            isGstExempt: $loan->is_gst_exempt,
            gstFreeAmount: new Money($loan->gst_free_amount),
            isCarLoan: $loan->is_car_loan,
            lctApplies: $loan->lct_applies,
            isFuelEfficient: $loan->is_fuel_efficient,

            establishmentFee: Money::make($loan->actual_bank_fees),
            establishmentFeeFinanced: $loan->bank_fees_financed,
            riskFee: Money::make($loan->actual_risk_fee),
            riskFeeFinanced: $loan->risk_fee_financed,
            ppsrFee: Money::make($loan->actual_ppsr_fee),
            ppsrFeeFinanced: $loan->ppsr_fee_financed,
            otherBankFees: Money::make($loan->actual_other_bank_fees),
            otherBankFeesFinanced: $loan->other_bank_fees_financed,
            originationFee: Money::make($loan->actual_broker_fee),
            originationFeeFinanced: $loan->origination_fee_financed,
            lenderRebate: Money::make($loan->actual_lender_rebate),
            repaymentType: $loan->repayment_type,

            scheduledPayments: $loan
                ->scheduledPayments
                ->map(ScheduledPaymentData::fromScheduledPayment(...)),
        );
    }

    public static function fromApplicationWithAmortisation(
        Application $application,
        CalculateStructuredPayments $calculateStructuredPayments,
    ): self {
        /** @var Output|null $amortisationOutput */
        $amortisationOutput = ! $application->loan?->product_type?->supportsStructuredPayments() ? null : rescue(
            callback: fn () => $calculateStructuredPayments->__invoke(
                input: AmortisationFormData::fromApplication($application)->toInput(),
                schedule: $application->loan->amortisationSchedule,
            ),
            report: fn (Throwable $e) => Log::warning('Failed to amortise loan when updating loan details', [
                'exception' => $e,
            ]),
        );

        return tap(self::fromApplication($application), function (UpdateLoanDetailsData $data) use ($amortisationOutput) {
            $data->loanRate = $data->isEffectiveRateAdjusted ? $data->loanRate : $amortisationOutput?->effectiveRate;
            $data->regularRepayment = $data->isRegularRepaymentAdjusted ? $data->regularRepayment : ($amortisationOutput?->regularPayment ?: Money::make(0));

            return $data;
        });
    }

    public function mergeWithLoanCalculator(
        Calculator $calculator,
        CalculateStructuredPayments $calculateStructuredPayments,
    ) {
        throw_unless(
            $calculator->isAmortisationCalculator(),
            new InvalidArgumentException("Invalid calculator type `{$calculator->type->value}`."),
        );

        /** @var AmortisationFormData $form */
        $form = $calculator->input;
        $input = $form->toInput();
        $output = $calculateStructuredPayments->__invoke($input);

        /** @var array */
        $structuredPayments = $form->structuredPayments;

        return new self(
            productType: $input->type,
            lender: $form->lender
                ? Lender::find($form->lender->id)
                : $this->lender,
            otherLender: $form->lender
                ? $form->otherLenderName
                : $this->otherLender,
            loanReference: $this->loanReference,
            lenderNotes: $this->lenderNotes,
            saleType: $this->saleType,
            brokerageMethod: BrokerageMethod::fromFinancialMethodAndGstMethod(
                gstMethod: GstMethod::ExGst,
                financialMethod: $input->brokerageMethod,
            ),
            brokerageAmountIncGst: $input->brokerageAmount->add($input->brokerageGst),
            brokerageAmountExGst: $input->brokerageAmount,
            brokeragePercentageExGst: $input->brokeragePercentage,
            requiredLoanAmount: $input->fundingAmount,
            paymentTerm: $input->periods,
            balloon: $input->balloon,
            baseRate: $input
                ->annualInterestRate
                ->multipliedBy(100)
                ->toFloat(),
            loanRate: $output->effectiveRate,
            isEffectiveRateAdjusted: false,
            itcApplies: $form->itcApplies,
            paymentFrequency: $input->paymentFrequency->toFrequencyValue(),
            paymentTerms: $input->paymentTerm,
            regularRepayment: $output->regularPayment,
            isRegularRepaymentAdjusted: $input->standardPaymentAdjustment->isGreaterThan(0),
            monthlyAccountFees: $input->monthlyFee,
            personalLoanReason: PersonalLoanReason::tryFromNull($form->loanReason),
            establishmentFee: $input->establishmentFee,
            establishmentFeeFinanced: $input->establishmentFeeFinanced,
            ppsrFee: $input->ppsrFee,
            ppsrFeeFinanced: $input->ppsrFeeFinanced,
            riskFee: $input->riskFee,
            riskFeeFinanced: $input->riskFeeFinanced,
            originationFee: $input->originationFee,
            originationFeeFinanced: $input->originationFeeFinanced,
            otherBankFees: $input->otherBankFees,
            otherBankFeesFinanced: $input->otherBankFeesFinanced,
            lenderRebate: $input->lenderRebate,
            repaymentType: $form->repaymentType,
            settlementDate: $input->settlementDate,
            estimatedSettlement: $input->settlementDate,
            isGstExempt: $input->isGstExempt,
            gstFreeAmount: $input->totalGstFreeAmount,
            isCarLoan: $input->isCarLoan,
            lctApplies: $input->lctApplies,
            isFuelEfficient: $input->isFuelEfficient,
            scheduledPayments: collect($structuredPayments)
                ->map(fn (ScheduledPayment $payment) => new ScheduledPaymentData(
                    period: $payment->period,
                    date: $payment->date,
                    paymentAmount: new Money($payment->paymentAmount),
                    plusRegularPayment: $payment->plusRegularPayment,
                )),
        );
    }
}
