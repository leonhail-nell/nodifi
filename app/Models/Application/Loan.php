<?php

namespace App\Models\Application;

use App\Casts;
use App\Casts\Wysiwyg;
use App\DataTransferObjects\Lender\Loan as LenderLoan;
use App\Enablement\Support\LoanDetails;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\Enums\LoanTerm;
use App\Enums\RepaymentType;
use App\Enums\YesNo;
use App\Exceptions\ApplicationException;
use App\Models\Application\Contracts\FamResource;
use App\Models\Concerns\ConfiguresLogsActivity;
use App\Models\Model;
use App\Nodifi\DataTransferObjects\LenderSubmissionFields;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Values\AppLoanType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FixedPayment;
use App\Nodifi\Support\NormalisePaymentFrequency;
use App\Nodifi\Support\NormalisePaymentTerm;
use App\Observers\Application\LoanObserver;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Carbon\CarbonInterface;
use Flat3\Lodata\Attributes\LodataRelationship;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use RuntimeException;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * @property-read Money $total_commissions
 * @property-read Money $total_bank_fees
 * @property-read Money $total_financed_fees
 * @property-read int|float|null $total_naf
 * @property-read Money $total_upfront_fees
 * @property-read string $lender_name
 * @property LenderLoan $lender
 * @property-read BigDecimal $brokerage_net_percentage
 * @property-read float $actual_term_partial_months
 * @property string $description
 * @property string $consolidated_group_name
 * @property-read FixedPayment $balloon
 * @property-read FixedPayment $brokerage_inc_gst
 * @property-read FixedPayment $brokerage_ex_gst
 * @property-read CarbonInterface|null $maturity_date
 * @property-read CarbonInterface|null $final_date
 */
#[ObservedBy(LoanObserver::class)]
class Loan extends Model implements FamResource
{
    use ConfiguresLogsActivity;
    use HasFactory;
    use HasSnowflakes;
    use LogsActivity;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'loan_id';

    // default `type`
    public $type = 'loans';

    // base `route`
    public $baseRoute = 'loans';

    public static $excludeFromSchemaAttributes = [
        'product_type',
        'actual_term_payments',
        'is_gst_exempt',
        'gst_free_amount',
        'is_car_loan',
        'lct_applies',
        'is_fuel_efficient',
        'balloon_method',
        'balloon_percentage',
        'brokerage_method',
        'brokerage_gst_method',
        'brokerage_percentage',
        'itc_applies',
        'estimated_settlement',
        'is_effective_rate_adjusted',
        'regular_repayment',
        'is_regular_repayment_adjusted',
    ];

    protected $touches = ['application'];

    /** @var list<string> */
    protected $fillable = [
        'loan_type',
        'product_type',
        'lead_purpose',
        'lead_loan_amount',
        'client_ideal_repayment',
        'requested_payment_frequency',
        'quoted_lender_selected',
        'quoted_term_months',
        'quoted_monthly_payments',
        'quoted_payment_terms',
        'quoted_naf',
        'quoted_balloon',
        'quoted_base_rate',
        'quoted_customer_rate',
        'quoted_broker_commission_inc_gst',
        'quoted_bank_fees',
        'quoted_broker_fee',
        'quoted_account_fee',
        'quoted_ppsr_fee',
        'quoted_risk_fee',
        'submission_comments',
        'sale_type',
        'sum_purchase_price',
        'bank_bsb_number',
        'bank_account_name',
        'bank_account_number',
        'personal_loan_reason',
        'requested_broker_fee',
        'requested_writing_rate',
        'customer_discount_rate',
        'quoted_results',
        'budgeted_payment_amount',
        'finance_for_business_purposes',
        'submit_to_lender',
        'lender',
        'lender_plenti_customer_reason',
        'lender_plenti_customer_reason_explanation',
        'lender_plenti_customer_paid_method_when_loan_due',
        'actual_writing_rate',
        'actual_account_fee',
        'actual_broker_fee',
        'actual_bank_fees',
        'actual_broker_commission_inc_gst',
        'actual_customer_rate',
        'actual_base_rate',
        'actual_balloon',
        'actual_payment_terms',
        'actual_monthly_payments',
        'actual_term_months',
        'actual_term_payments',
        'actual_payment_frequency',
        'actual_required_loan_amount',
        'requested_balloon',
        'requested_payment_terms',
        'requested_term_months',
        'requested_required_loan_amount',
        'selected_lender_quote_algorithm_slug',
        'actual_lender_reference',
        'other_lender_name',
        'actual_partner_split',
        'actual_total_amount_financed',
        'actual_ppsr_fee',
        'actual_risk_fee',
        'structured_payment_amount',
        'structured_payment_month',
        'actual_lender_quote_algorithm_slug',
        'lender_morris_business_description',
        'lender_morris_source_of_business',
        'lender_morris_loan_purpose',
        'lender_morris_credit_history',
        'lender_pepper_risk_tier',
        'payout_quote',
        'payout_expiry',
        'actual_payout_amount',
        'actual_other_bank_fees',
        'origination_fee_financed',
        'risk_fee_financed',
        'ppsr_fee_financed',
        'other_bank_fees_financed',
        'bank_fees_financed',
        'actual_lender_rebate',
        'is_gst_exempt',
        'gst_free_amount',
        'is_car_loan',
        'lct_applies',
        'is_fuel_efficient',
        'actual_lender_id',
        'estimated_settlement',
        'repayment_type',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'kind_id' => 'string',
        'loan_type' => 'string',
        'product_type' => ProductType::class,
        'repayment_type' => RepaymentType::class,
        'finance_for_business_purposes' => 'string',
        'lead_purpose' => 'string',
        'lead_loan_amount' => 'double',
        'client_ideal_repayment' => 'double',
        'requested_payment_frequency' => 'string',
        'budgeted_payment_amount' => 'double',
        'quoted_lender_selected' => 'string',
        'quoted_term_months' => 'integer',
        'quoted_monthly_payments' => 'double',
        'quoted_payment_terms' => 'string',
        'quoted_naf' => 'double',
        'quoted_balloon' => 'double',
        'quoted_base_rate' => 'double',
        'quoted_customer_rate' => 'double',
        'quoted_broker_commission_inc_gst' => 'double',
        'quoted_bank_fees' => 'double',
        'quoted_broker_fee' => 'double',
        'quoted_account_fee' => 'double',
        'quoted_ppsr_fee' => 'double',
        'quoted_risk_fee' => 'double',
        'submission_comments' => Wysiwyg::class,
        'sale_type' => 'string',
        'sum_purchase_price' => 'double',
        'bank_bsb_number' => 'string',
        'bank_account_name' => 'string',
        'bank_account_number' => 'string',
        'personal_loan_reason' => 'string',
        'requested_broker_fee' => 'double',
        'requested_writing_rate' => 'decimal: 2',
        'customer_discount_rate' => 'decimal: 2',
        'quoted_results' => 'string',
        'submit_to_lender' => 'string',
        'lender_plenti_customer_reason' => 'string',
        'lender_plenti_customer_reason_explanation' => 'string',
        'lender_plenti_customer_paid_method_when_loan_due' => 'string',
        'selected_lender_quote_algorithm_slug' => 'string',
        'requested_required_loan_amount' => 'double',
        'requested_term_months' => 'integer',
        'requested_payment_terms' => 'string',
        'requested_balloon' => 'double',
        'actual_required_loan_amount' => 'double',
        'actual_payment_frequency' => 'string',
        'actual_term_months' => 'integer',
        'actual_term_payments' => 'integer',
        'actual_monthly_payments' => 'double',
        'regular_repayment' => Casts\Money::class,
        'is_regular_repayment_adjusted' => 'boolean',
        'actual_payment_terms' => 'string',
        'actual_balloon' => 'double',
        'balloon_method' => FinancialMethod::class,
        'balloon_percentage' => 'double',
        'actual_base_rate' => 'double',
        'actual_customer_rate' => 'double',
        'is_effective_rate_adjusted' => 'boolean',
        'actual_broker_commission_inc_gst' => 'double',
        'brokerage_method' => FinancialMethod::class,
        'brokerage_gst_method' => GstMethod::class,
        'brokerage_percentage' => 'double',
        'itc_applies' => 'boolean',
        'actual_bank_fees' => 'double',
        'actual_broker_fee' => 'double',
        'actual_account_fee' => 'double',
        'actual_writing_rate' => 'double',
        'actual_lender_id' => 'int',
        'actual_lender_reference' => 'string',
        'other_lender_name' => 'string',
        'actual_partner_split' => 'double',
        'actual_total_amount_financed' => 'double',
        'actual_ppsr_fee' => 'double',
        'actual_risk_fee' => 'double',
        'structured_payment_amount' => 'double',
        'structured_payment_month' => 'integer',
        'actual_lender_quote_algorithm_slug' => 'string',
        'lender_morris_business_description' => 'string',
        'lender_morris_source_of_business' => 'string',
        'lender_morris_loan_purpose' => 'string',
        'lender_morris_credit_history' => 'string',
        'lender_pepper_risk_tier' => 'string',
        'lender' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'payout_quote' => 'double',
        'payout_expiry' => 'datetime',
        'actual_payout_amount' => 'double',
        'actual_other_bank_fees' => 'double',
        'origination_fee_financed' => 'boolean',
        'risk_fee_financed' => 'boolean',
        'ppsr_fee_financed' => 'boolean',
        'other_bank_fees_financed' => 'boolean',
        'bank_fees_financed' => 'boolean',
        'actual_lender_rebate' => 'double',
        'is_gst_exempt' => 'boolean',
        'gst_free_amount' => Casts\Money::class,
        'is_car_loan' => 'boolean',
        'lct_applies' => 'boolean',
        'is_fuel_efficient' => 'boolean',
        'estimated_settlement' => 'date:Y-m-d',
    ];

    public static function foreignKeyName()
    {
        return Loan::FOREIGN_KEY_NAME;
    }

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            // ! [FLEX1-569]
            // 'businesses'  => null,
            // 'people'      => null,
            // 'references'  => null,
            'kind' => null,
            'childParts' => 'child-parts',
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return BelongsTo<Application, $this>
     */
    #[LodataRelationship(name: 'Application')]
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Return kind attached.
     *
     * @return BelongsTo<Kind, $this>
     */
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    /**
     * @return BelongsTo<Lender, $this>
     */
    #[LodataRelationship(name: 'Lender')]
    public function actualLender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    /**
     * @return BelongsTo<LenderQuoteAlgorithm, $this>
     */
    public function selectedLenderQuoteAlgorithm(): BelongsTo
    {
        return $this->belongsTo(LenderQuoteAlgorithm::class, 'selected_lender_quote_algorithm_slug', 'slug');
    }

    /**
     * @return BelongsTo<LenderQuoteAlgorithm, $this>
     */
    public function actualLenderQuoteAlgorithm(): BelongsTo
    {
        return $this->belongsTo(LenderQuoteAlgorithm::class, 'actual_lender_quote_algorithm_slug', 'slug');
    }

    /**
     * Return validations attached.
     *
     * @return MorphMany<Validation, $this>
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    /**
     * @return MorphMany<Part, $this>
     */
    public function childParts(): MorphMany
    {
        return $this->morphMany(Part::class, 'parent_partable');
    }

    /**
     * @return HasMany<ScheduledPayment, $this>
     */
    public function scheduledPayments(): HasMany
    {
        return $this->hasMany(ScheduledPayment::class);
    }

    /**
     * @return HasMany<AmortisationSchedule, $this>
     */
    public function amortisationSchedule(): HasMany
    {
        return $this->hasMany(AmortisationSchedule::class);
    }

    public function getTargetPrefixAttribute(): string
    {
        return $this->application->targetField();
    }

    public function getLenderLoanAmountAttribute()
    {
        if ($this->application->target?->isAssister()) {
            return $this->actual_required_loan_amount;
        }

        return $this->requested_required_loan_amount;
    }

    public function getLenderPaymentFrequencyAttribute()
    {
        if ($this->application->target?->isAssister()) {
            return $this->actual_payment_frequency;
        }

        return $this->requested_payment_frequency;
    }

    public function getLenderSubmissionFieldsAttribute(): LenderSubmissionFields
    {
        return LenderSubmissionFields::fromModel($this);
    }

    public function isCommercial(): bool
    {
        return YesNo::fromBooleanValue($this->finance_for_business_purposes)?->toBoolean() ?: false;
    }

    public function isConsumer(): bool
    {
        return $this->isCommercial() === false;
    }

    public function isUnsecured(): bool
    {
        return LoanType::tryFrom($this->loan_type)?->equals(LoanType::unsecured()) ?: false;
    }

    public function isSecured(): bool
    {
        return ! $this->isUnsecured();
    }

    public function getLoanPurposeAttribute()
    {
        return (string) $this->isUnsecured()
            ? $this->personal_loan_reason
            : PersonalLoanReason::motorOrLeisureVehicle();
    }

    public function getRepayment(): float
    {
        return $this->actual_monthly_payments ? call_user_func([
            NormalisePaymentFrequency::make(
                Frequency::monthly(),
                $this->actual_monthly_payments
            ),
            sprintf('to%s', $this->actual_payment_frequency ?? 'Monthly'),
        ]) : 0;
    }

    public function hasBankDetails(): bool
    {
        return Str::of($this->bank_account_number)->isNotEmpty()
            || Str::of($this->bank_bsb_number)->isNotEmpty();
    }

    public function isSoleTrader(): bool
    {
        return LoanKind::tryFrom($this->kind_id)?->equals(LoanKind::soleTrader()) ?: false;
    }

    public function repaymentCapacity(): float
    {
        $resource = $this->application->isCommercial() && ! $this->isSoleTrader() ?
            $this->application->primaryBusiness() :
            $this->application->primaryApplicant();

        return floor($resource->incomes->reject->isPrevious()->sum('net_monthly_amount'))
            -
            ($resource->expenses->bcsum(
                fn (Expense $expense) => NormalisePaymentFrequency::make(
                    Frequency::tryFrom($expense->payment_frequency),
                    $expense->shared_payment_amount,
                )->toMonthly()
            ));
    }

    public function isOtherPersonalLoanReason(): bool
    {
        return PersonalLoanReason::tryFrom($this->personal_loan_reason)?->equals(PersonalLoanReason::other()) ?: false;
    }

    public function hasConsolidatedGroup(): bool
    {
        return $this
            ->childParts
            ->filter->isSpecialPurposeVehicle()
            ->isNotEmpty();
    }

    public function getAppLoanType(): AppLoanType
    {
        $isForBusiness = YesNo::tryFrom($this->finance_for_business_purposes)?->toBoolean() ?: false;

        return match (true) {
            $this->isUnsecured() && $isForBusiness => AppLoanType::businessFunding(),
            $this->isUnsecured() && ! $isForBusiness => AppLoanType::personalLoan(),
            $isForBusiness => AppLoanType::commercialAsset(),
            default => AppLoanType::consumerAsset(),
        };
    }

    /**
     * @return Attribute<FixedPayment, never>
     */
    public function balloon(): Attribute
    {
        return Attribute::get(fn () => LoanDetails::fromApplication(
            $this->application ?: throw new RuntimeException('No application attached to loan.')
        )->balloon());
    }

    /**
     * @return Attribute<FixedPayment, never>
     */
    public function brokerageIncGst(): Attribute
    {
        return Attribute::get(fn () => LoanDetails::fromApplication(
            $this->application ?: throw new RuntimeException('No application attached to loan.')
        )->brokerageIncGst());
    }

    /**
     * @return Attribute<FixedPayment, never>
     */
    public function brokerageExGst(): Attribute
    {
        return Attribute::get(fn () => LoanDetails::fromApplication(
            $this->application ?: throw new RuntimeException('No application attached to loan.')
        )->brokerageExGst());
    }

    public function isPolicyProductType(): bool
    {
        return filled($application = $this->application) && ($this->product_type ?: ProductType::defaultForApplication($application))?->supportsPolicyPurchases();
    }

    public function description(): Attribute
    {
        return Attribute::get(fn () => $this->isSecured()
            ? $this->application?->purchases->pluck('formatted_description')->implode(',')
            : ($this->personal_loan_reason ?? '')
        );
    }

    /**
     * @return Part|null The `Part` that attaches the primary borrower to this `Loan`.
     */
    public function primaryStructure(): ?Part
    {
        return $this
            ->childParts
            ->filter->isApplicant()
            ->first();
    }

    /**
     * @return Collection<Part> The `Part`s that attach special purpose vehicles to this loan.
     */
    public function specialPurposeVehicles(): Collection
    {
        return $this
            ->childParts
            ->filter->isSpecialPurposeVehicle()
            ->values();
    }

    /**
     * Get the Guarantors structures attached to this loan.
     *
     * @return Collection<Part>
     */
    public function guarantors(): ?Collection
    {
        return $this
            ->childParts
            ->filter->isGuarantor()
            ->values();
    }

    /**
     * Get the key contacts attached to this loan.
     *
     * @return Collection<Person>
     */
    public function keyContacts(): Collection
    {
        return $this
            ->childParts
            ->filter->isKeyContact()
            ->map->child
            ->filter(fn ($child) => $child instanceof Person)
            ->values();
    }

    /**
     * Get any root people entities which are attached to this loan.
     *
     * @return Collection<Person>
     */
    public function peopleRoots(): Collection
    {
        $this->loadMissing('childParts.child');

        return $this
            ->childParts
            ->reject->isKeyContact()
            ->map->child
            ->filter(fn ($child) => $child instanceof Person)
            ->values();
    }

    /**
     * Get any root business entities which are attached to this loan.
     *
     * @return Collection<Business>
     */
    public function businessRoots(): Collection
    {
        $this->loadMissing('childParts.child');

        return $this
            ->childParts
            ->map->child
            ->filter(fn ($child) => $child instanceof Business)
            ->values();
    }

    /**
     * @throws ApplicationException
     */
    public function applicationOrFail(): Application
    {
        return filled($this->application)
            ? $this->application
            : throw ApplicationException::noApplication($this);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'application_id' => 'string',
            'kind_id' => 'string',
            'loan_type' => 'string',
            'product_type' => ProductType::class,
            'finance_for_business_purposes' => 'string',
            'lead_purpose' => 'string',
            'lead_loan_amount' => 'double',
            'client_ideal_repayment' => 'double',
            'requested_payment_frequency' => 'string',
            'budgeted_payment_amount' => 'double',
            'quoted_lender_selected' => 'string',
            'quoted_term_months' => 'integer',
            'quoted_monthly_payments' => 'double',
            'quoted_payment_terms' => 'string',
            'quoted_naf' => 'double',
            'quoted_balloon' => 'double',
            'quoted_base_rate' => 'double',
            'quoted_customer_rate' => 'double',
            'quoted_broker_commission_inc_gst' => 'double',
            'quoted_bank_fees' => 'double',
            'quoted_broker_fee' => 'double',
            'quoted_account_fee' => 'double',
            'quoted_ppsr_fee' => 'double',
            'quoted_risk_fee' => 'double',
            'submission_comments' => Wysiwyg::class,
            'sale_type' => 'string',
            'sum_purchase_price' => 'double',
            'bank_bsb_number' => 'string',
            'bank_account_name' => 'string',
            'bank_account_number' => 'string',
            'personal_loan_reason' => 'string',
            'requested_broker_fee' => 'double',
            'requested_writing_rate' => 'decimal: 2',
            'customer_discount_rate' => 'decimal: 2',
            'quoted_results' => 'string',
            'submit_to_lender' => 'string',
            'lender_plenti_customer_reason' => 'string',
            'lender_plenti_customer_reason_explanation' => 'string',
            'lender_plenti_customer_paid_method_when_loan_due' => 'string',
            'selected_lender_quote_algorithm_slug' => 'string',
            'requested_required_loan_amount' => 'double',
            'requested_term_months' => 'integer',
            'requested_payment_terms' => 'string',
            'requested_balloon' => 'double',
            'actual_required_loan_amount' => 'double',
            'actual_payment_frequency' => 'string',
            'actual_term_months' => 'integer',
            'actual_term_payments' => 'integer',
            'actual_monthly_payments' => 'double',
            'regular_repayment' => Casts\Money::class,
            'is_regular_repayment_adjusted' => 'boolean',
            'actual_payment_terms' => 'string',
            'actual_balloon' => 'double',
            'balloon_method' => FinancialMethod::class,
            'balloon_percentage' => 'double',
            'actual_base_rate' => 'double',
            'actual_customer_rate' => 'double',
            'is_effective_rate_adjusted' => 'boolean',
            'actual_broker_commission_inc_gst' => 'double',
            'brokerage_method' => FinancialMethod::class,
            'brokerage_gst_method' => GstMethod::class,
            'brokerage_percentage' => 'double',
            'itc_applies' => 'boolean',
            'actual_bank_fees' => 'double',
            'actual_broker_fee' => 'double',
            'actual_account_fee' => 'double',
            'actual_writing_rate' => 'double',
            'actual_lender_id' => 'int',
            'actual_lender_reference' => 'string',
            'other_lender_name' => 'string',
            'actual_partner_split' => 'double',
            'actual_total_amount_financed' => 'double',
            'actual_ppsr_fee' => 'double',
            'actual_risk_fee' => 'double',
            'structured_payment_amount' => 'double',
            'structured_payment_month' => 'integer',
            'actual_lender_quote_algorithm_slug' => 'string',
            'lender_morris_business_description' => 'string',
            'lender_morris_source_of_business' => 'string',
            'lender_morris_loan_purpose' => 'string',
            'lender_morris_credit_history' => 'string',
            'lender_pepper_risk_tier' => 'string',
            'lender' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'payout_quote' => 'double',
            'payout_expiry' => 'datetime',
            'actual_payout_amount' => 'double',
            'actual_other_bank_fees' => 'double',
            'origination_fee_financed' => 'boolean',
            'risk_fee_financed' => 'boolean',
            'ppsr_fee_financed' => 'boolean',
            'other_bank_fees_financed' => 'boolean',
            'bank_fees_financed' => 'boolean',
            'actual_lender_rebate' => 'double',
            'is_gst_exempt' => 'boolean',
            'gst_free_amount' => Casts\Money::class,
            'is_car_loan' => 'boolean',
            'lct_applies' => 'boolean',
            'is_fuel_efficient' => 'boolean',
            'estimated_settlement' => 'date:Y-m-d',
        ];
    }

    protected function totalNaf(): Attribute
    {
        return Attribute::make(
            get: fn () => array_sum([
                $this->actual_required_loan_amount,
                $this->ppsr_fee_financed ? $this->actual_ppsr_fee : 0,
                $this->risk_fee_financed ? $this->actual_risk_fee : 0,
                $this->origination_fee_financed ? $this->actual_broker_fee : 0,
                $this->bank_fees_financed ? $this->actual_bank_fees : 0,
                $this->other_bank_fees_financed ? $this->actual_other_bank_fees : 0,
            ]) ?: null,
        );
    }

    protected function consolidatedGroupName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->hasConsolidatedGroup() ? ($this
                ->childParts
                ->first->isApplicant()
                ?->metadata?->consolidatedGroupName ?: '') : '',
            set: function (string $value) {
                if (is_null($applicant = $this->childParts->first->isApplicant())) {
                    return;
                }

                $applicant->update([
                    'metadata->consolidatedGroupName' => $value,
                ]);
            }
        );
    }

    protected function lender(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): LenderLoan => LenderLoan::fromLenderField($attributes),
            set: fn (LenderLoan|array|null $value) => [
                'lender' => $value ? json_encode((array) $value) : $value,
            ]
        );
    }

    protected function totalBankFees(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make($this->actual_bank_fees)
                ->add(Money::make($this->actual_risk_fee))
                ->add(Money::make($this->actual_ppsr_fee))
                ->add(Money::make($this->actual_other_bank_fees))
        );
    }

    protected function totalUpfrontFees(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->total_bank_fees
                ->add(Money::make($this->actual_broker_fee))
                ->minus($this->total_financed_fees)
        );
    }

    protected function totalCommissions(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make($this->actual_broker_commission_inc_gst)
                ->plus(Money::make($this->actual_broker_fee))
                ->plus(Money::make($this->actual_lender_rebate))
        );
    }

    protected function totalFinancedFees(): Attribute
    {
        return Attribute::make(
            get: function () {
                $financedFees = collect([
                    $this->origination_fee_financed ? Money::make($this->actual_broker_fee) : Money::make(0),
                    $this->bank_fees_financed ? Money::make($this->actual_bank_fees) : Money::make(0),
                    $this->risk_fee_financed ? Money::make($this->actual_risk_fee) : Money::make(0),
                    $this->ppsr_fee_financed ? Money::make($this->actual_ppsr_fee) : Money::make(0),
                    $this->other_bank_fees_financed ? Money::make($this->actual_other_bank_fees) : Money::make(0),
                ]);

                return Money::make(0)->add(...$financedFees);
            }
        );
    }

    protected function lenderName(): Attribute
    {
        return Attribute::make(
            get: fn () => is_null($this->actualLender) || $this->actualLender->isOtherLender()
                ? ($this->other_lender_name ?: '')
                : ($this->actualLender->name ?: ''),
        );
    }

    protected function brokerageNetPercentage(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (
                    is_null($this->actual_required_loan_amount)
                    || Money::make($this->actual_required_loan_amount)->isZero()
                ) {
                    return BigDecimal::zero()->toScale(2);
                }

                return Money::make($this->actual_broker_commission_inc_gst)
                    ->removeGst()
                    ->toRational()
                    ->dividedBy($this->actual_required_loan_amount)
                    ->multipliedBy(100)
                    ->getAmount()
                    ->toScale(2, RoundingMode::HALF_UP);
            }
        );
    }

    /**
     * @return Attribute<float, never>
     */
    protected function actualTermPartialMonths(): Attribute
    {
        return Attribute::get(fn () => NormalisePaymentTerm::fromPayments(
            Frequency::tryFromNull($this->actual_payment_frequency) ?: Frequency::monthly(),
            $this->actual_term_payments ?: LoanTerm::TERM_60_MONTHS->value,
        )->numberOfMonths());
    }

    /**
     * @return Attribute<int, int|null>
     */
    protected function actualTermPayments(): Attribute
    {
        return Attribute::get(fn ($value) => filled($value) ? $value : (int) round(NormalisePaymentTerm::fromMonths(
            Frequency::tryFromNull($this->actual_payment_frequency) ?: Frequency::monthly(),
            $this->actual_term_months ?: LoanTerm::TERM_60_MONTHS->value,
        )->numberOfPayments()));
    }

    /**
     * @return Attribute<CarbonInterface|null, never>
     */
    protected function maturityDate(): Attribute
    {
        return Attribute::get(fn () => $this->application ? LoanDetails::fromApplication($this->application)->maturityDate() : null);
    }

    /**
     * TODO:
     * Use the `actual_early_payout_property`
     * directly once we've removed the Attribute from the `Application`
     * model that falls back to the calculated version.
     *
     * @return Attribute<CarbonInterface|null, never>
     */
    protected function finalDate(): Attribute
    {
        return Attribute::get(fn () => $this->application?->getRawOriginal('actual_early_payout_date')
                ? Date::parse($this->application->getRawOriginal('actual_early_payout_date'))
                : $this->maturity_date
        );
    }

    /**
     * @return Attribute<string, never>
     */
    protected function actualPaymentTerms(): Attribute
    {
        return Attribute::get(fn (?string $paymentTerm) => ((string) PaymentTerm::tryFromNull($paymentTerm)) ?: ($this->finance_for_business_purposes === YesNo::Yes->value
            ? (string) PaymentTerm::inAdvance()->value
            : (string) PaymentTerm::inArrears()->value
        ));
    }

    /**
     * @return Attribute<non-falsy-string, never>
     */
    protected function loanTerm(): Attribute
    {
        return Attribute::get(function () {
            $frequency = Frequency::from($this->actual_payment_frequency ?: Frequency::monthly()->value);

            $value = vsprintf('%s %s', [
                $this->actual_term_payments ?: '-',
                $frequency->suffix(),
            ]);

            if (! in_array($frequency->value, [Frequency::monthly()->value, Frequency::structured()->value], true)) {
                $paymentTermInMonths = $this->actual_term_months;

                return sprintf('%s (%s Months)', $value, $paymentTermInMonths);
            }

            return $value;
        });
    }
}
