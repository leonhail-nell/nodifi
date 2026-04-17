<?php

declare(strict_types=1);

use App\Enablement\Actions\UpdateLoanDetails;
use App\Enablement\Data\ScheduledPaymentData;
use App\Enablement\Data\UpdateLoanDetailsData;
use App\Enablement\Enums\BrokerageMethod;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\Enums\LenderSlug;
use App\Enums\LoanTerm;
use App\Enums\RepaymentType;
use App\Enums\YesNo;
use App\Models\Application\AmortisationSchedule;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FixedPayment;
use Brick\Math\BigDecimal;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->action = app(UpdateLoanDetails::class);
});

describe(UpdateLoanDetails::class, function () {
    it('updates loans resource successfully', function () {
        $loan = $this->action->__invoke(
            application: Loan::factory()->consumer()->withApplication()->create()->application,
            data: new UpdateLoanDetailsData(
                productType: ProductType::ConsumerLoan,
                requiredLoanAmount: Money::make('3000'),
                lender: $lender = Lender::factory()->create(),
                otherLender: null,
                loanReference: 'A-01234567',
                paymentTerm: LoanTerm::TERM_48_MONTHS->value,
                balloon: FixedPayment::amount(new Money('1000'), new Money('3000')),
                baseRate: 2.50,
                loanRate: 1.50,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(500),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: true,
                paymentFrequency: Frequency::monthly(),
                paymentTerms: PaymentTerm::inArrears(),
                regularRepayment: Money::make('200'),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: Money::make('500'),
                saleType: SaleType::dealer(),
                personalLoanReason: PersonalLoanReason::education(),
                establishmentFee: Money::make('2000'),
                establishmentFeeFinanced: true,
                ppsrFee: Money::make('0'),
                ppsrFeeFinanced: false,
                riskFee: Money::make('500'),
                riskFeeFinanced: true,
                originationFee: Money::make('1000'),
                originationFeeFinanced: false,
                otherBankFees: Money::make('100'),
                otherBankFeesFinanced: true,
                lenderRebate: Money::make('1000'),
                lenderNotes: 'This is a lender notes',
                settlementDate: Date::parse('2020-01-01'),
                estimatedSettlement: Date::parse('2020-02-02'),
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        );

        expect($loan->application)
            ->settlement_date->toBeNull();

        expect($loan)
            ->product_type->toBe(ProductType::ConsumerLoan)
            ->actual_lender_id->toBe($lender->id)
            ->other_lender_name->toBeNull()
            ->actual_lender_reference->toBe('A-01234567')
            ->actual_term_months->toBe(LoanTerm::TERM_48_MONTHS->value)
            ->actual_balloon->toBe(1000.0)
            ->balloon_method->toBe(FinancialMethod::Dollar)
            ->balloon_percentage->toBe(33.33)
            ->actual_customer_rate->toBe(1.50)
            ->actual_base_rate->toBe(2.50)
            ->actual_broker_commission_inc_gst->toBe(500.0)
            ->itc_applies->toBeFalse()
            ->actual_payment_frequency->toBe(Frequency::monthly()->value)
            ->actual_payment_terms->toBe(PaymentTerm::inArrears()->value)
            ->actual_monthly_payments->toBe(700.0)
            ->actual_account_fee->toBe(500.0)
            ->sale_type->toBe(SaleType::dealer()->value)
            ->personal_loan_reason->toBeNull()
            ->actual_broker_fee->toBe(1000.0)
            ->origination_fee_financed->toBeFalse()
            ->actual_lender_rebate->toBe(1000.0)
            ->actual_bank_fees->toBe(2000.0)
            ->bank_fees_financed->toBeTrue()
            ->actual_risk_fee->toBe(500.0)
            ->risk_fee_financed->toBeTrue()
            ->actual_ppsr_fee->toBe(0.0)
            ->ppsr_fee_financed->toBeFalse()
            ->actual_other_bank_fees->toBe(100.0)
            ->other_bank_fees_financed->toBeTrue()
            ->submission_comments->toBe('This is a lender notes')
            ->estimated_settlement->format('Y-m-d')->toBe('2020-02-02')
            ->is_effective_rate_adjusted->toBeFalse()
            ->is_regular_repayment_adjusted->toBeFalse()
            ->regular_repayment->toFloat()->toBe(200.0);
    });

    it('will allows the user to update loan values if given parameter is null', function () {
        $loan = app(UpdateLoanDetails::class)->__invoke(
            application: Loan::factory()->commercial()->withApplication()->create()->application,
            data: new UpdateLoanDetailsData(
                productType: ProductType::ChattelMortgageSSA,
                requiredLoanAmount: null,
                lender: null,
                otherLender: null,
                loanReference: null,
                balloon: FixedPayment::amount(new Money(0), new Money(0)),
                baseRate: null,
                loanRate: null,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: true,
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                // We don't allow these parameters to be null.
                paymentTerm: LoanTerm::TERM_24_MONTHS->value,
                paymentFrequency: Frequency::monthly(),
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        );

        expect($loan)
            ->actual_lender_id->toBeNull()
            ->other_lender_name->toBeNull()
            ->actual_lender_reference->toBeNull()
            ->actual_balloon->toBeNull()
            ->actual_customer_rate->toBeNull()
            ->actual_base_rate->toBeNull()
            ->actual_broker_commission_inc_gst->toBe(0.0)
            ->itc_applies->toBeTrue()
            ->actual_payment_terms->toBe(PaymentTerm::inAdvance()->value)
            ->actual_monthly_payments->toBe(0.0)
            ->actual_account_fee->toBeNull()
            ->sale_type->toBeNull()
            ->personal_loan_reason->toBeNull()
            ->actual_broker_fee->toBeNull()
            ->actual_lender_rebate->toBeNull()
            ->actual_bank_fees->toBeNull()
            ->actual_risk_fee->toBeNull()
            ->actual_ppsr_fee->toBeNull()
            ->actual_other_bank_fees->toBeNull()
            ->submission_comments->toBeNull();
    });

    it('updates can set the other lender name when option selected', function (Lender $lender, ?string $expectedLenderName) {
        $loan = $this->action->__invoke(
            application: Loan::factory()->commercial()->withApplication()->create()->application,
            data: new UpdateLoanDetailsData(
                productType: ProductType::ChattelMortgageSSA,
                requiredLoanAmount: null,
                lender: $lender,
                otherLender: 'Other Lender',
                loanReference: null,
                paymentTerm: LoanTerm::TERM_24_MONTHS->value,
                balloon: FixedPayment::amount(new Money(0), new Money(0)),
                baseRate: null,
                loanRate: null,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: false,
                paymentFrequency: Frequency::monthly(),
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        );

        expect($loan)
            ->actual_lender_id->toBe($lender->id)
            ->other_lender_name->toBe($expectedLenderName);
    })->with([
        'Other Lender set with name' => [fn () => Lender::where('slug', LenderSlug::Other)->first(), 'Other Lender'],
        'Other Lender not set with name' => [fn () => Lender::factory()->create(), null],
    ]);

    it('updates fields conditionally based on the new product and loan types', function () {
        $application = Application::factory()
            ->withLoan([
                'product_type' => ProductType::BusinessFunding,
                'loan_type' => ProductType::BusinessFunding->toLoanType(),
                'finance_for_business_purposes' => YesNo::Yes->value,
            ])
            ->create();

        $application->purchases()->save(Purchase::factory()->create([
            'purchase_price' => 123.45,
            'cash_deposit' => 0,
            'trade_in_amount' => 0,
            'payout_amount' => 0,
        ]));

        $this->action->__invoke(
            application: $application,
            data: new UpdateLoanDetailsData(
                productType: ProductType::ChattelMortgageSSA,
                // This should not be set, as "Chattel Mortgage" loans'
                // amounts are computed from purchases.
                requiredLoanAmount: new Money(234.56),
                lender: null,
                otherLender: null,
                loanReference: null,
                paymentTerm: LoanTerm::TERM_36_MONTHS->value,
                balloon: FixedPayment::amount(new Money(0), new Money(0)),
                baseRate: null,
                loanRate: null,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: false,
                paymentFrequency: Frequency::monthly(),
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        );

        expect($application->refresh()->loan)
            ->product_type->toBe(ProductType::ChattelMortgageSSA)
            ->actual_required_loan_amount->toBe(123.45);
    });

    it('updates the payment term when the frequency creates partial months', function () {
        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::Yes->value,
            ])
            ->create();

        $this->action->__invoke(
            application: $application,
            data: new UpdateLoanDetailsData(
                productType: ProductType::ChattelMortgageSSA,
                requiredLoanAmount: null,
                lender: null,
                otherLender: null,
                loanReference: null,
                balloon: FixedPayment::amount(new Money(0), new Money(0)),
                baseRate: null,
                loanRate: null,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: false,
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                paymentTerm: 15, // 6.9 months.
                paymentFrequency: Frequency::fortnightly(),
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        );

        $this->action->__invoke(
            application: $application,
            data: new UpdateLoanDetailsData(
                productType: ProductType::ChattelMortgageSSA,
                requiredLoanAmount: null,
                lender: null,
                otherLender: null,
                loanReference: null,
                balloon: FixedPayment::amount(new Money(0), new Money(0)),
                baseRate: null,
                loanRate: null,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: false,
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                paymentTerm: 14, // 6.5 months.
                paymentFrequency: Frequency::fortnightly(),
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        );

        expect($application->refresh()->loan)
            ->actual_term_months->toBe(7)
            ->actual_term_payments->toBe(14);
    });

    it('saves the funding field depending on product type', function (
        ProductType $productType,
        bool $isGstExempt,
        Money $gstFreeAmount,
        bool $isCarLoan,
        bool $lctApplies,
        bool $isFuelEfficient,
        bool $expectedIsGstExempt,
        Money $expectedGstFreeAmount,
        bool $expectedIsCarLoan,
        bool $expectedLctApplies,
        bool $expectedIsFuelEfficient,
    ) {
        $application = Application::factory()
            ->withLoan([
                'product_type' => $productType,
                'loan_type' => $productType->toLoanType(),
                'finance_for_business_purposes' => YesNo::fromBooleanValue($productType->isForBusinessPurposes())->value,
            ])
            ->create();

        expect($this->action->__invoke(
            application: $application,
            data: new UpdateLoanDetailsData(
                productType: $productType,
                requiredLoanAmount: null,
                lender: null,
                otherLender: null,
                loanReference: null,
                balloon: FixedPayment::amount(new Money(0), new Money(0)),
                baseRate: null,
                loanRate: null,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: false,
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                paymentTerm: 14, // 6.5 months.
                paymentFrequency: Frequency::fortnightly(),

                // Tested fields.
                isGstExempt: $isGstExempt,
                gstFreeAmount: $gstFreeAmount,
                isCarLoan: $isCarLoan,
                lctApplies: $lctApplies,
                isFuelEfficient: $isFuelEfficient,
            )
        ))
            ->is_gst_exempt->toBe($expectedIsGstExempt)
            ->gst_free_amount->toFloat()->toBe($expectedGstFreeAmount->toFloat())
            ->is_car_loan->toBe($expectedIsCarLoan)
            ->lct_applies->toBe($expectedLctApplies)
            ->is_fuel_efficient->toBe($expectedIsFuelEfficient);
    })->with([
        'Chattel Mortgage' => [
            ProductType::ChattelMortgageSSA, // productType
            true, // isGstExempt
            new Money(123.45), // gstFreeAmount
            true, // isCarLoan
            true, // lctApplies
            true, // isFuelEfficient
            false, // expectedIsGstExempt
            new Money(0), // expectedGstFreeAmount
            false, // expectedIsCarLoan
            false, // expectedLctApplies
            false, // expectedIsFuelEfficient
        ],
        'Consumer Loan' => [
            ProductType::ConsumerLoan, // productType
            true, // isGstExempt
            new Money(123.45), // gstFreeAmount
            true, // isCarLoan
            true, // lctApplies
            true, // isFuelEfficient
            false, // expectedIsGstExempt
            new Money(0), // expectedGstFreeAmount
            false, // expectedIsCarLoan
            false, // expectedLctApplies
            false, // expectedIsFuelEfficient
        ],
        'Personal Loan' => [
            ProductType::PersonalLoan, // productType
            true, // isGstExempt
            new Money(123.45), // gstFreeAmount
            true, // isCarLoan
            true, // lctApplies
            true, // isFuelEfficient
            false, // expectedIsGstExempt
            new Money(0), // expectedGstFreeAmount
            false, // expectedIsCarLoan
            false, // expectedLctApplies
            false, // expectedIsFuelEfficient
        ],
        'Insurance Premium Funding' => [
            ProductType::InsurancePremiumFunding, // productType
            true, // isGstExempt
            new Money(123.45), // gstFreeAmount
            true, // isCarLoan
            true, // lctApplies
            true, // isFuelEfficient
            false, // expectedIsGstExempt
            new Money(0), // expectedGstFreeAmount
            false, // expectedIsCarLoan
            false, // expectedLctApplies
            false, // expectedIsFuelEfficient
        ],
        'Business Funding' => [
            ProductType::BusinessFunding, // productType
            true, // isGstExempt
            new Money(123.45), // gstFreeAmount
            true, // isCarLoan
            true, // lctApplies
            true, // isFuelEfficient
            false, // expectedIsGstExempt
            new Money(0), // expectedGstFreeAmount
            false, // expectedIsCarLoan
            false, // expectedLctApplies
            false, // expectedIsFuelEfficient
        ],
        'Novated Lease' => [
            ProductType::LeaseNovatedLease, // productType
            true, // isGstExempt
            new Money(123.45), // gstFreeAmount
            true, // isCarLoan
            true, // lctApplies
            true, // isFuelEfficient
            false, // expectedIsGstExempt
            new Money(123.45), // expectedGstFreeAmount
            true, // expectedIsCarLoan
            true, // expectedLctApplies
            true, // expectedIsFuelEfficient
        ],
        'Rental Lease' => [
            ProductType::RentalOperatingLease, // productType
            true, // isGstExempt
            new Money(123.45), // gstFreeAmount
            true, // isCarLoan
            true, // lctApplies
            true, // isFuelEfficient
            true, // expectedIsGstExempt
            new Money(0), // expectedGstFreeAmount
            false, // expectedIsCarLoan
            false, // expectedLctApplies
            false, // expectedIsFuelEfficient
        ],
        'Novated Lease that is not a car loan' => [
            ProductType::LeaseNovatedLease, // productType
            true, // isGstExempt
            new Money(123.45), // gstFreeAmount
            false, // isCarLoan
            true, // lctApplies
            true, // isFuelEfficient
            false, // expectedIsGstExempt
            new Money(123.45), // expectedGstFreeAmount
            false, // expectedIsCarLoan
            false, // expectedLctApplies
            false, // expectedIsFuelEfficient
        ],
        'Novated Lease when LCT does not apply' => [
            ProductType::LeaseNovatedLease, // productType
            true, // isGstExempt
            new Money(123.45), // gstFreeAmount
            true, // isCarLoan
            false, // lctApplies
            true, // isFuelEfficient
            false, // expectedIsGstExempt
            new Money(123.45), // expectedGstFreeAmount
            true, // expectedIsCarLoan
            false, // expectedLctApplies
            true, // expectedIsFuelEfficient
        ],
    ]);

    it('sets a customer rate for business loans', function () {
        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::Yes->value,
            ])
            ->create();

        expect($this->action->__invoke(
            application: $application,
            data: new UpdateLoanDetailsData(
                productType: ProductType::ChattelMortgageSSA,
                requiredLoanAmount: null,
                lender: null,
                otherLender: null,
                loanReference: null,
                balloon: FixedPayment::amount(new Money(0), new Money(0)),
                baseRate: 11.1,
                loanRate: 22.2,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: false,
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                paymentTerm: 60,
                paymentFrequency: Frequency::monthly(),
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        ))
            ->actual_customer_rate->toBe(22.2)
            ->actual_base_rate->toBe(11.1);
    });

    it('sets valid balloon values', function (
        ProductType $productType,
        FixedPayment $balloon,
        ?float $expectedAmount,
        ?float $expectedPercentage,
        FinancialMethod $expectedMethod,
    ) {
        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::fromBooleanValue($productType->isForBusinessPurposes())->value,
            ])
            ->create();

        expect($this->action->__invoke(
            application: $application,
            data: new UpdateLoanDetailsData(
                productType: $productType,
                requiredLoanAmount: null,
                lender: null,
                otherLender: null,
                loanReference: null,
                balloon: $balloon,
                baseRate: null,
                loanRate: null,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: false,
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                paymentTerm: 60,
                paymentFrequency: Frequency::monthly(),
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        ))
            ->balloon_method->toBe($expectedMethod)
            ->actual_balloon->toBe($expectedAmount)
            ->balloon_percentage->toBe($expectedPercentage);
    })->with([
        'Amount' => [
            ProductType::ChattelMortgageSSA, // productType
            FixedPayment::amount(new Money(12.56), new Money(1_000)), // fixedPayment
            12.56, // expectedAmount
            1.26, // expectedPercentage
            FinancialMethod::Dollar, // expectedMethod
        ],
        'Percentage' => [
            ProductType::ChattelMortgageSSA, // productType
            FixedPayment::percentage(BigDecimal::of(12.56), new Money(1_000)), // fixedPayment
            125.6, // expectedAmount
            12.56, // expectedPercentage
            FinancialMethod::Percentage, // expectedMethod
        ],
        'Zeroes' => [
            ProductType::ChattelMortgageSSA, // productType
            FixedPayment::percentage(BigDecimal::of(0), new Money(0)), // fixedPayment
            null, // expectedAmount
            null, // expectedPercentage
            FinancialMethod::Percentage, // expectedMethod
        ],
        'Unsecured Loan' => [
            ProductType::PersonalLoan, // productType
            FixedPayment::percentage(BigDecimal::of(12.56), new Money(1_000)), // fixedPayment
            null, // expectedAmount
            null, // expectedPercentage
            FinancialMethod::Dollar, // expectedMethod
        ],
    ]);

    it('excludes non-financed policies when updating loan details', function () {
        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::Yes->value,
            ])
            ->create();

        $application->purchases()->saveMany([
            Purchase::factory()->motorVehicle()->create([
                'purchase_price' => 21000,
                'cash_deposit' => 1000,
                'trade_in_amount' => 0,
                'payout_amount' => 0,
            ]),
            Purchase::factory()->insurance()->create([
                'purchase_price' => 250,
                'is_financed' => true,
            ]),
            Purchase::factory()->insurance()->create([
                'purchase_price' => 500,
                'is_financed' => false,
            ]),
            Purchase::factory()->warranty()->create([
                'purchase_price' => 750,
                'is_financed' => true,
            ]),
        ]);

        expect($this->action->__invoke(
            application: $application,
            data: new UpdateLoanDetailsData(
                productType: ProductType::ChattelMortgageSSA,
                requiredLoanAmount: null,
                lender: null,
                otherLender: null,
                loanReference: null,
                balloon: FixedPayment::amount(new Money(0), new Money(0)),
                baseRate: null,
                loanRate: null,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: false,
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                paymentTerm: 60,
                paymentFrequency: Frequency::monthly(),
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        ))
            ->actual_required_loan_amount->toBe(21000.00);
    });

    it('sets settlement date to today when status is closed won', function () {
        Date::setTestNow('2025-07-02');

        $application = Loan::factory()->consumer()->withApplication()->create()->application;

        $application->update([
            'status' => ApplicationStatus::closedWon(),
            'stage' => ApplicationStage::closedWon(),
        ]);

        $loan = $this->action->__invoke(
            application: $application,
            data: new UpdateLoanDetailsData(
                productType: ProductType::ConsumerLoan,
                requiredLoanAmount: null,
                lender: null,
                otherLender: null,
                loanReference: null,
                balloon: FixedPayment::amount(new Money(0), new Money(0)),
                baseRate: null,
                loanRate: null,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: false,
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                paymentTerm: 60,
                paymentFrequency: Frequency::monthly(),
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        );

        expect($loan->application)
            ->settlement_date->format('Y-m-d')->toBe('2025-07-02');
    });

    it('ignores settlement date update for non closed won status', function () {
        Date::setTestNow('2025-07-02');

        $application = Loan::factory()->consumer()->withApplication()->create()->application;

        $application->update([
            'status' => ApplicationStatus::draft(),
            'stage' => ApplicationStage::active(),
        ]);

        $loan = $this->action->__invoke(
            application: Loan::factory()->consumer()->withApplication()->create()->application,
            data: new UpdateLoanDetailsData(
                productType: ProductType::ConsumerLoan,
                requiredLoanAmount: null,
                lender: null,
                otherLender: null,
                loanReference: null,
                balloon: FixedPayment::amount(new Money(0), new Money(0)),
                baseRate: null,
                loanRate: null,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: false,
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                paymentTerm: 60,
                paymentFrequency: Frequency::monthly(),
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        );

        expect($loan->application)
            ->settlement_date->toBeNull();
    });
});

it('sets valid brokerage values', function (
    ProductType $productType,
    float $loanAmount,
    BrokerageMethod $brokerageMethod,
    float $brokerageAmountIncGst,
    float $brokerageAmountExGst,
    float $brokeragePercentageExGst,
    ?float $expectedAmountFinanced,
    float $expectedBrokerageAmountIncGst,
    float $expectedBrokeragePercentageIncGst,
    FinancialMethod $expectedBrokerageMethod,
    GstMethod $expectedBrokerageGstMethod,
) {
    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::fromBooleanValue($productType->isForBusinessPurposes())?->value,
        ])
        ->create();

    $loan = $this->action->__invoke(
        application: $application,
        data: new UpdateLoanDetailsData(
            productType: $productType,
            requiredLoanAmount: new Money($loanAmount),
            lender: null,
            otherLender: null,
            loanReference: null,
            balloon: FixedPayment::amount(new Money(), new Money()),
            baseRate: null,
            loanRate: null,
            isEffectiveRateAdjusted: false,
            brokerageMethod: $brokerageMethod,
            brokerageAmountIncGst: new Money($brokerageAmountIncGst),
            brokerageAmountExGst: new Money($brokerageAmountExGst),
            brokeragePercentageExGst: BigDecimal::of($brokeragePercentageExGst),
            itcApplies: false,
            paymentTerms: null,
            regularRepayment: new Money(),
            isRegularRepaymentAdjusted: false,
            monthlyAccountFees: null,
            saleType: null,
            personalLoanReason: null,
            lenderNotes: null,
            establishmentFee: null,
            establishmentFeeFinanced: null,
            ppsrFee: null,
            ppsrFeeFinanced: null,
            riskFee: null,
            riskFeeFinanced: null,
            originationFee: null,
            originationFeeFinanced: null,
            otherBankFees: null,
            otherBankFeesFinanced: null,
            lenderRebate: null,
            settlementDate: null,
            estimatedSettlement: null,
            paymentTerm: 60,
            paymentFrequency: Frequency::monthly(),
            isGstExempt: false,
            gstFreeAmount: new Money(0),
            isCarLoan: false,
            lctApplies: false,
            isFuelEfficient: false,
        )
    );

    expect($loan)
        ->actual_total_amount_financed->toBe($expectedAmountFinanced)
        ->actual_broker_commission_inc_gst->toBe($expectedBrokerageAmountIncGst)
        ->brokerage_percentage->toBe($expectedBrokeragePercentageIncGst)
        ->brokerage_method->toBe($expectedBrokerageMethod)
        ->brokerage_gst_method->toBe($expectedBrokerageGstMethod);
})->with([
    'Personal Loan should ignore percentage values' => [
        'productType' => ProductType::PersonalLoan,
        'loanAmount' => 100_000,
        'brokerageMethod' => BrokerageMethod::ExGstPercentage,
        'brokerageAmountIncGst' => 0.0,
        'brokerageAmountExGst' => 1_000,
        'brokeragePercentageExGst' => 10.0,
        'expectedAmountFinanced' => 100_000,
        'expectedBrokerageAmountIncGst' => 1_100,
        'expectedBrokeragePercentageIncGst' => 1.1,
        'expectedBrokerageMethod' => FinancialMethod::Dollar,
        'expectedBrokerageGstMethod' => GstMethod::ExGst,
    ],
    'Consumer Loan should ignore percentage values' => [
        'productType' => ProductType::ConsumerLoan,
        'loanAmount' => 100_000,
        'brokerageMethod' => BrokerageMethod::ExGstPercentage,
        'brokerageAmountIncGst' => 0.0,
        'brokerageAmountExGst' => 1_000,
        'brokeragePercentageExGst' => 10.0,
        'expectedAmountFinanced' => null,
        'expectedBrokerageAmountIncGst' => 1_100,
        'expectedBrokeragePercentageIncGst' => 0.0,
        'expectedBrokerageMethod' => FinancialMethod::Dollar,
        'expectedBrokerageGstMethod' => GstMethod::ExGst,
    ],
    'Zeroes' => [
        'productType' => ProductType::InsurancePremiumFunding,
        'loanAmount' => 0.0,
        'brokerageMethod' => BrokerageMethod::IncGstDollar,
        'brokerageAmountIncGst' => 0.0,
        'brokerageAmountExGst' => 0.0,
        'brokeragePercentageExGst' => 0.0,
        'expectedAmountFinanced' => null,
        'expectedBrokerageAmountIncGst' => 0.0,
        'expectedBrokeragePercentageIncGst' => 0.0,
        'expectedBrokerageMethod' => FinancialMethod::Dollar,
        'expectedBrokerageGstMethod' => GstMethod::IncGst,
    ],
    '$ Inc GST' => [
        'productType' => ProductType::InsurancePremiumFunding,
        'loanAmount' => 100_000,
        'brokerageMethod' => BrokerageMethod::IncGstDollar,
        'brokerageAmountIncGst' => 10_000,
        'brokerageAmountExGst' => 0.0,
        'brokeragePercentageExGst' => 0.0,
        'expectedAmountFinanced' => 100_000,
        'expectedBrokerageAmountIncGst' => 10_000,
        'expectedBrokeragePercentageIncGst' => 10,
        'expectedBrokerageMethod' => FinancialMethod::Dollar,
        'expectedBrokerageGstMethod' => GstMethod::IncGst,
    ],
    '$ Ex GST' => [
        'productType' => ProductType::InsurancePremiumFunding,
        'loanAmount' => 100_000,
        'brokerageMethod' => BrokerageMethod::ExGstDollar,
        'brokerageAmountIncGst' => 0.0,
        'brokerageAmountExGst' => 10_000.0,
        'brokeragePercentageExGst' => 0.0,
        'expectedAmountFinanced' => 100_000,
        'expectedBrokerageAmountIncGst' => 11_000,
        'expectedBrokeragePercentageIncGst' => 11,
        'expectedBrokerageMethod' => FinancialMethod::Dollar,
        'expectedBrokerageGstMethod' => GstMethod::ExGst,
    ],
    '% Ex GST' => [
        'productType' => ProductType::InsurancePremiumFunding,
        'loanAmount' => 100_000,
        'brokerageMethod' => BrokerageMethod::ExGstPercentage,
        'brokerageAmountIncGst' => 0.0,
        'brokerageAmountExGst' => 0.0,
        'brokeragePercentageExGst' => 10.0,
        'expectedAmountFinanced' => 100_000,
        'expectedBrokerageAmountIncGst' => 11_000,
        'expectedBrokeragePercentageIncGst' => 11,
        'expectedBrokerageMethod' => FinancialMethod::Percentage,
        'expectedBrokerageGstMethod' => GstMethod::ExGst,
    ],
]);

it('cannot set a consumer product type for a commercial application', function (
    ProductType $productType,
    bool $forBusiness,
) {
    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::fromBooleanValue($forBusiness)->value,
        ])
        ->create();

    try {
        $this->action->__invoke(
            application: $application,
            data: new UpdateLoanDetailsData(
                productType: $productType,
                requiredLoanAmount: null,
                lender: null,
                otherLender: null,
                loanReference: null,
                balloon: FixedPayment::amount(new Money(), new Money()),
                baseRate: null,
                loanRate: null,
                isEffectiveRateAdjusted: false,
                brokerageMethod: BrokerageMethod::IncGstDollar,
                brokerageAmountIncGst: new Money(500),
                brokerageAmountExGst: new Money(),
                brokeragePercentageExGst: BigDecimal::zero(),
                itcApplies: false,
                paymentTerms: null,
                regularRepayment: new Money(),
                isRegularRepaymentAdjusted: false,
                monthlyAccountFees: null,
                saleType: null,
                personalLoanReason: null,
                lenderNotes: null,
                establishmentFee: null,
                establishmentFeeFinanced: null,
                ppsrFee: null,
                ppsrFeeFinanced: null,
                riskFee: null,
                riskFeeFinanced: null,
                originationFee: null,
                originationFeeFinanced: null,
                otherBankFees: null,
                otherBankFeesFinanced: null,
                lenderRebate: null,
                settlementDate: null,
                estimatedSettlement: null,
                paymentTerm: 60,
                paymentFrequency: Frequency::monthly(),
                isGstExempt: false,
                gstFreeAmount: new Money(0),
                isCarLoan: false,
                lctApplies: false,
                isFuelEfficient: false,
            )
        );
    } catch (InvalidArgumentException $ex) {
        $exception = $ex;
    }

    expect($exception)
        ->toBeInstanceOf(InvalidArgumentException::class)
        ->getMessage()->toBe("Cannot update loan with `for_business_purposes` of `{$application->loan->finance_for_business_purposes}` to product type of `{$productType->value}`");
})->with([
    'Commercial to Consumer' => [
        'productType' => ProductType::ConsumerLoan,
        'forBusiness' => true,
    ],
    'Consumer to Commercial' => [
        'productType' => ProductType::ChattelMortgageSSA,
        'forBusiness' => false,
    ],
]);

it('saves scheduled payments', function () {
    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])
        ->create();

    $this->action->__invoke(
        application: $application,
        data: new UpdateLoanDetailsData(
            productType: ProductType::InsurancePremiumFunding,
            requiredLoanAmount: new Money(10_000),
            lender: null,
            otherLender: null,
            loanReference: null,
            balloon: FixedPayment::amount(new Money(), new Money()),
            baseRate: null,
            loanRate: null,
            isEffectiveRateAdjusted: false,
            brokerageMethod: BrokerageMethod::IncGstDollar,
            brokerageAmountIncGst: new Money(),
            brokerageAmountExGst: new Money(),
            brokeragePercentageExGst: BigDecimal::zero(),
            itcApplies: false,
            paymentTerms: null,
            regularRepayment: new Money(),
            isRegularRepaymentAdjusted: false,
            monthlyAccountFees: null,
            saleType: null,
            personalLoanReason: null,
            lenderNotes: null,
            establishmentFee: null,
            establishmentFeeFinanced: null,
            ppsrFee: null,
            ppsrFeeFinanced: null,
            riskFee: null,
            riskFeeFinanced: null,
            originationFee: null,
            originationFeeFinanced: null,
            otherBankFees: null,
            otherBankFeesFinanced: null,
            lenderRebate: null,
            settlementDate: null,
            estimatedSettlement: null,
            paymentTerm: 60,
            paymentFrequency: Frequency::monthly(),
            isGstExempt: false,
            gstFreeAmount: new Money(0),
            isCarLoan: false,
            lctApplies: false,
            isFuelEfficient: false,
            scheduledPayments: collect([
                new ScheduledPaymentData(
                    period: 5,
                    date: Date::parse('2020-01-01'),
                    paymentAmount: new Money(1_000),
                    plusRegularPayment: true,
                ),
                new ScheduledPaymentData(
                    period: 8,
                    date: Date::parse('2020-05-01'),
                    paymentAmount: new Money(2_000),
                    plusRegularPayment: false,
                ),
            ]),
        )
    );

    expect($application->refresh()->loan->scheduledPayments)
        ->toHaveCount(2)
        ->get(0)->period->toBe(5)
        ->get(0)->date->format('Y-m-d')->toBe('2020-01-01')
        ->get(0)->payment_amount->toFloat()->toBe(1_000.0)
        ->get(0)->plus_regular_payment->toBeTrue()
        ->get(1)->period->toBe(8)
        ->get(1)->date->format('Y-m-d')->toBe('2020-05-01')
        ->get(1)->payment_amount->toFloat()->toBe(2_000.0)
        ->get(1)->plus_regular_payment->toBeFalse();
});

it('deletes the amortisation schedule from the database when the loan details are updated', function () {
    $application = Application::factory()
        ->amortisation()
        ->create();

    $application->loan->amortisationSchedule()->save(AmortisationSchedule::factory()->create([
        'principal' => 123.45,
    ]));

    $this->action->__invoke(
        application: $application,
        data: UpdateLoanDetailsData::fromApplication($application),
    );

    expect($application->refresh()->loan->amortisationSchedule)->toHaveCount(0);
});

it('zeroes balloon for investment commercial property', function () {
    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])
        ->create();

    $loan = app(UpdateLoanDetails::class)->__invoke(
        application: $application,
        data: new UpdateLoanDetailsData(
            productType: ProductType::InvestmentCommercialProperty,
            requiredLoanAmount: null,
            lender: null,
            otherLender: null,
            loanReference: null,
            balloon: FixedPayment::amount(new Money(5_000), new Money(50_000)),
            baseRate: null,
            loanRate: null,
            isEffectiveRateAdjusted: false,
            brokerageMethod: BrokerageMethod::IncGstDollar,
            brokerageAmountIncGst: new Money(),
            brokerageAmountExGst: new Money(),
            brokeragePercentageExGst: BigDecimal::zero(),
            itcApplies: false,
            paymentTerms: null,
            regularRepayment: new Money(),
            isRegularRepaymentAdjusted: false,
            monthlyAccountFees: null,
            saleType: null,
            personalLoanReason: null,
            lenderNotes: null,
            establishmentFee: null,
            establishmentFeeFinanced: null,
            ppsrFee: null,
            ppsrFeeFinanced: null,
            riskFee: null,
            riskFeeFinanced: null,
            originationFee: null,
            originationFeeFinanced: null,
            otherBankFees: null,
            otherBankFeesFinanced: null,
            lenderRebate: null,
            settlementDate: null,
            estimatedSettlement: null,
            paymentTerm: 60,
            paymentFrequency: Frequency::monthly(),
            isGstExempt: false,
            gstFreeAmount: new Money(0),
            isCarLoan: false,
            lctApplies: false,
            isFuelEfficient: false,
        ),
    );

    expect($loan)
        ->actual_balloon->toBeNull()
        ->balloon_method->toBe(FinancialMethod::Dollar)
        ->balloon_percentage->toBeNull();
});

it('zeroes origination fee for investment commercial property', function () {
    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])
        ->create();

    $loan = app(UpdateLoanDetails::class)->__invoke(
        application: $application,
        data: new UpdateLoanDetailsData(
            productType: ProductType::InvestmentCommercialProperty,
            requiredLoanAmount: null,
            lender: null,
            otherLender: null,
            loanReference: null,
            balloon: FixedPayment::amount(new Money(0), new Money(0)),
            baseRate: null,
            loanRate: null,
            isEffectiveRateAdjusted: false,
            brokerageMethod: BrokerageMethod::IncGstDollar,
            brokerageAmountIncGst: new Money(),
            brokerageAmountExGst: new Money(),
            brokeragePercentageExGst: BigDecimal::zero(),
            itcApplies: false,
            paymentTerms: null,
            regularRepayment: new Money(),
            isRegularRepaymentAdjusted: false,
            monthlyAccountFees: null,
            saleType: null,
            personalLoanReason: null,
            lenderNotes: null,
            establishmentFee: null,
            establishmentFeeFinanced: null,
            ppsrFee: null,
            ppsrFeeFinanced: null,
            riskFee: null,
            riskFeeFinanced: null,
            originationFee: Money::make('1000'),
            originationFeeFinanced: true,
            otherBankFees: null,
            otherBankFeesFinanced: null,
            lenderRebate: null,
            settlementDate: null,
            estimatedSettlement: null,
            paymentTerm: 60,
            paymentFrequency: Frequency::monthly(),
            isGstExempt: false,
            gstFreeAmount: new Money(0),
            isCarLoan: false,
            lctApplies: false,
            isFuelEfficient: false,
        ),
    );

    expect($loan)
        ->actual_broker_fee->toBeNull()
        ->origination_fee_financed->toBeFalse();
});

it('zeroes risk fee for investment commercial property', function () {
    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])
        ->create();

    $loan = app(UpdateLoanDetails::class)->__invoke(
        application: $application,
        data: new UpdateLoanDetailsData(
            productType: ProductType::InvestmentCommercialProperty,
            requiredLoanAmount: null,
            lender: null,
            otherLender: null,
            loanReference: null,
            balloon: FixedPayment::amount(new Money(0), new Money(0)),
            baseRate: null,
            loanRate: null,
            isEffectiveRateAdjusted: false,
            brokerageMethod: BrokerageMethod::IncGstDollar,
            brokerageAmountIncGst: new Money(),
            brokerageAmountExGst: new Money(),
            brokeragePercentageExGst: BigDecimal::zero(),
            itcApplies: false,
            paymentTerms: null,
            regularRepayment: new Money(),
            isRegularRepaymentAdjusted: false,
            monthlyAccountFees: null,
            saleType: null,
            personalLoanReason: null,
            lenderNotes: null,
            establishmentFee: null,
            establishmentFeeFinanced: null,
            ppsrFee: null,
            ppsrFeeFinanced: null,
            riskFee: Money::make('500'),
            riskFeeFinanced: true,
            originationFee: null,
            originationFeeFinanced: null,
            otherBankFees: null,
            otherBankFeesFinanced: null,
            lenderRebate: null,
            settlementDate: null,
            estimatedSettlement: null,
            paymentTerm: 60,
            paymentFrequency: Frequency::monthly(),
            isGstExempt: false,
            gstFreeAmount: new Money(0),
            isCarLoan: false,
            lctApplies: false,
            isFuelEfficient: false,
        ),
    );

    expect($loan)
        ->actual_risk_fee->toBeNull()
        ->risk_fee_financed->toBeFalse();
});

it('zeroes ppsr fee for investment commercial property', function () {
    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])
        ->create();

    $loan = app(UpdateLoanDetails::class)->__invoke(
        application: $application,
        data: new UpdateLoanDetailsData(
            productType: ProductType::InvestmentCommercialProperty,
            requiredLoanAmount: null,
            lender: null,
            otherLender: null,
            loanReference: null,
            balloon: FixedPayment::amount(new Money(0), new Money(0)),
            baseRate: null,
            loanRate: null,
            isEffectiveRateAdjusted: false,
            brokerageMethod: BrokerageMethod::IncGstDollar,
            brokerageAmountIncGst: new Money(),
            brokerageAmountExGst: new Money(),
            brokeragePercentageExGst: BigDecimal::zero(),
            itcApplies: false,
            paymentTerms: null,
            regularRepayment: new Money(),
            isRegularRepaymentAdjusted: false,
            monthlyAccountFees: null,
            saleType: null,
            personalLoanReason: null,
            lenderNotes: null,
            establishmentFee: null,
            establishmentFeeFinanced: null,
            ppsrFee: Money::make('100'),
            ppsrFeeFinanced: true,
            riskFee: null,
            riskFeeFinanced: null,
            originationFee: null,
            originationFeeFinanced: null,
            otherBankFees: null,
            otherBankFeesFinanced: null,
            lenderRebate: null,
            settlementDate: null,
            estimatedSettlement: null,
            paymentTerm: 60,
            paymentFrequency: Frequency::monthly(),
            isGstExempt: false,
            gstFreeAmount: new Money(0),
            isCarLoan: false,
            lctApplies: false,
            isFuelEfficient: false,
        ),
    );

    expect($loan)
        ->actual_ppsr_fee->toBeNull()
        ->ppsr_fee_financed->toBeFalse();
});

it('persists repayment type for investment commercial property', function () {
    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])
        ->create();

    $loan = app(UpdateLoanDetails::class)->__invoke(
        application: $application,
        data: new UpdateLoanDetailsData(
            productType: ProductType::InvestmentCommercialProperty,
            requiredLoanAmount: null,
            lender: null,
            otherLender: null,
            loanReference: null,
            balloon: FixedPayment::amount(new Money(0), new Money(0)),
            baseRate: null,
            loanRate: null,
            isEffectiveRateAdjusted: false,
            brokerageMethod: BrokerageMethod::IncGstDollar,
            brokerageAmountIncGst: new Money(),
            brokerageAmountExGst: new Money(),
            brokeragePercentageExGst: BigDecimal::zero(),
            itcApplies: false,
            paymentTerms: null,
            regularRepayment: new Money(),
            isRegularRepaymentAdjusted: false,
            monthlyAccountFees: null,
            saleType: null,
            personalLoanReason: null,
            lenderNotes: null,
            establishmentFee: null,
            establishmentFeeFinanced: null,
            ppsrFee: null,
            ppsrFeeFinanced: null,
            riskFee: null,
            riskFeeFinanced: null,
            originationFee: null,
            originationFeeFinanced: null,
            otherBankFees: null,
            otherBankFeesFinanced: null,
            lenderRebate: null,
            settlementDate: null,
            estimatedSettlement: null,
            paymentTerm: 60,
            paymentFrequency: Frequency::monthly(),
            isGstExempt: false,
            gstFreeAmount: new Money(0),
            isCarLoan: false,
            lctApplies: false,
            isFuelEfficient: false,
            repaymentType: RepaymentType::PrincipalAndInterest,
        ),
    );

    expect($loan->repayment_type)->toBe(RepaymentType::PrincipalAndInterest);
});

it('does not persist repayment type for other product types', function () {
    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])
        ->create();

    $loan = app(UpdateLoanDetails::class)->__invoke(
        application: $application,
        data: new UpdateLoanDetailsData(
            productType: ProductType::ChattelMortgageSSA,
            requiredLoanAmount: null,
            lender: null,
            otherLender: null,
            loanReference: null,
            balloon: FixedPayment::amount(new Money(0), new Money(0)),
            baseRate: null,
            loanRate: null,
            isEffectiveRateAdjusted: false,
            brokerageMethod: BrokerageMethod::IncGstDollar,
            brokerageAmountIncGst: new Money(),
            brokerageAmountExGst: new Money(),
            brokeragePercentageExGst: BigDecimal::zero(),
            itcApplies: false,
            paymentTerms: null,
            regularRepayment: new Money(),
            isRegularRepaymentAdjusted: false,
            monthlyAccountFees: null,
            saleType: null,
            personalLoanReason: null,
            lenderNotes: null,
            establishmentFee: null,
            establishmentFeeFinanced: null,
            ppsrFee: null,
            ppsrFeeFinanced: null,
            riskFee: null,
            riskFeeFinanced: null,
            originationFee: null,
            originationFeeFinanced: null,
            otherBankFees: null,
            otherBankFeesFinanced: null,
            lenderRebate: null,
            settlementDate: null,
            estimatedSettlement: null,
            paymentTerm: 60,
            paymentFrequency: Frequency::monthly(),
            isGstExempt: false,
            gstFreeAmount: new Money(0),
            isCarLoan: false,
            lctApplies: false,
            isFuelEfficient: false,
            repaymentType: RepaymentType::InterestOnly,
        ),
    );

    expect($loan->repayment_type)->toBeNull();
});
