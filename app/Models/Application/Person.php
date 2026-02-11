<?php

namespace App\Models\Application;

use App\Contracts\Nameable;
use App\Data\DateTuple;
use App\DataTransferObjects\Lender\Person as LenderPerson;
use App\Enablement\Enums\IndividualDetailsStatus;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\BankruptcyClaimed;
use App\Enums\Applications\BankruptcyStatus;
use App\Enums\CommercialLending\AnzsicCode;
use App\Enums\Person\Title;
use App\Enums\TermSlug;
use App\Enums\YesNo;
use App\Exceptions\ApplicationException;
use App\Models\Application\Concerns\AttachesToPartTree;
use App\Models\Application\Concerns\ExternallyIdentifiable;
use App\Models\Application\Concerns\HasInsights;
use App\Models\Application\Contracts\CanHaveInsights;
use App\Models\Application\Contracts\FamResource;
use App\Models\Concerns\CastsEnums;
use App\Models\Crm\Individual;
use App\Models\Flex\FlowStatus;
use App\Models\Model;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\IncomeSplit;
use App\Observers\Application\PersonObserver;
use App\Values\DateWindows;
use Carbon\CarbonInterval;
use Flat3\Lodata\Attributes\LodataDateTimeOffset;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataRelationship;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

/**
 * @property-read string $name
 * @property-read \Carbon\CarbonInterval $total_employment_history
 * @property-read \Carbon\CarbonInterval $total_occupancy_duration
 * @property-read \App\Models\Application\Address|null $current_address
 * @property-read \App\Models\Application\Employment|null $current_employment
 * @property-read \App\Models\Application\DocumentCollectionRequest|null $active_document_collection_request
 * @property-read \Illuminate\Support\Collection<\App\Models\Application\Income> $secondary_incomes
 * @property-read \App\Nodifi\Money\Money $total_monthly_income
 * @property-read string $display_name
 * @property-read \App\Enablement\Enums\IndividualDetailsStatus $privacy_disclosure_status
 * @property-read \App\Enablement\Enums\IndividualDetailsStatus|null $credit_guide_and_quote_status
 * @property-read \App\Enablement\Enums\IndividualDetailsStatus|null $fact_find_status
 * @property-read \App\Enablement\Enums\IndividualDetailsStatus|null $bid_status
 * @property-read \App\Enablement\Enums\IndividualDetailsStatus $broker_acknowledgement_status
 * @property-read string|null $external_link
 * @property-read bool $fact_find_enabled
 */
#[
    LodataIdentifier('People'),
    LodataTypeIdentifier('People'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataString(name: 'kind_id', source: 'kind_id'),
    LodataInt64(name: 'application_id', source: 'application_id'),
    LodataString(name: 'name', source: 'name'),
    LodataString(name: 'first_name', source: 'first_name'),
    LodataString(name: 'middle_name', source: 'middle_name'),
    LodataString(name: 'last_name', source: 'last_name'),
    LodataString(name: 'date_of_birth', source: 'date_of_birth'),
    LodataString(name: 'mobile_phone', source: 'mobile_phone'),
    LodataString(name: 'other_phone', source: 'other_phone'),
    LodataString(name: 'email', source: 'email'),
    LodataString(name: 'drivers_licence_number', source: 'drivers_licence_number'),
    LodataString(name: 'drivers_licence_card_number', source: 'drivers_licence_card_number'),
    LodataString(name: 'drivers_licence_state', source: 'drivers_licence_state'),
    LodataDateTimeOffset(name: 'drivers_licence_expiry', source: 'drivers_licence_expiry'),
    LodataDateTimeOffset(name: 'date_of_birth', source: 'date_of_birth'),
    LodataDateTimeOffset(name: 'created_at', source: 'created_at'),
    LodataDateTimeOffset(name: 'updated_at', source: 'updated_at'),
]
#[ObservedBy(PersonObserver::class)]
class Person extends Model implements CanHaveInsights, FamResource, Nameable
{
    use AttachesToPartTree;
    use CastsEnums;
    use ExternallyIdentifiable;
    use HasFactory;
    use HasInsights;
    use HasSnowflakes;
    use Notifiable;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'people_id';

    // default `type`
    public $type = 'people';

    // base `route`
    public $baseRoute = 'people';

    /** @var list<string> */
    protected $fillable = [
        'individual_id',
        'kind_id',
        'external_reference',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'marital_status',
        'number_of_dependants',
        'age_of_dependants',
        'mobile_phone',
        'other_phone',
        'email',
        'primary_country_of_citizenship',
        'secondary_country_of_citizenship',
        'visa_expiry_date',
        'previous_bankrupt',
        'bankruptcy_status',
        'bankruptcy_declared_date',
        'bankruptcy_discharge_date',
        'medicare_number',
        'medicare_expiry',
        'medicare_colour_of_card',
        'medicare_position_on_card',
        'drivers_licence_number',
        'drivers_licence_state',
        'drivers_licence_card_number',
        'drivers_licence_expiry',
        'passport_number',
        'passport_expiry',
        'passport_issue_date',
        'passport_country_of_issue',
        'proof_of_age_card_number',
        'proof_of_age_card_state',
        'gender',
        'credit_status',
        'visa',
        'comprehensive_credit_score',
        'one_score',
        'one_to_one_score',
        'negative_data_score',
        'lender',
        'lender_plenti_residency',
        'lender_plenti_forsee_repayment',
        'lender_pepper_residency',
        'lender_pepper_purpose',
        'lender_pepper_term_suit',
        'lender_pepper_term_suit_details',
        'lender_pepper_loan_looking_for',
        'lender_pepper_foreseeable_change',
        'lender_pepper_change_expected',
        'lender_pepper_loan_repayment_after_change',
        'lender_pepper_increase_loan_amount',
        'lender_pepper_is_balloon_payment',
        'lender_pepper_balloon_payment',
        'lender_pepper_reduced_payment',
        'lender_pepper_detailed_reason_for_refinance',
        'lender_pepper_is_planning_to_retire',
        'lender_pepper_response',
        'lender_pepper_details',
        'lender_pepper_relationship',
        'other_first_name',
        'other_middle_name',
        'other_last_name',
        'lender_society_one_visa_status',
        'lender_wisr_bank_statement_preference',
        'lender_wisr_illion_document',
        'lender_wisr_has_significant_plan',
        'lender_wisr_expense_increase_short_term',
        'lender_wisr_expense_increase_long_term',
        'lender_wisr_income_decrease_short_term',
        'lender_wisr_income_decrease_long_term',
        'commercial_role',
        'is_sole_trader',
        'abn',
        'abn_registration_date',
        'gst_registration_date',
        'anzsic_code',
        'primary_business_location_id',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'individual_id' => 'string',
        'application_id' => 'string',
        'kind_id' => 'string',
        'external_reference' => 'string',
        'first_name' => 'string',
        'middle_name' => 'string',
        'last_name' => 'string',
        'date_of_birth' => 'datetime:Y-m-d',
        'marital_status' => 'string',
        'number_of_dependants' => 'integer',
        'age_of_dependants' => 'string',
        'mobile_phone' => 'string',
        'other_phone' => 'string',
        'email' => 'string',
        'primary_country_of_citizenship' => 'string',
        'secondary_country_of_citizenship' => 'string',
        'visa_expiry_date' => 'datetime:Y-m-d',
        'previous_bankrupt' => 'string',
        'bankruptcy_status' => BankruptcyStatus::class,
        'bankruptcy_declared_date' => 'datetime:Y-m-d',
        'bankruptcy_discharge_date' => 'datetime:Y-m-d',
        'medicare_number' => 'string',
        'medicare_expiry' => 'date:Y-m-d',
        'medicare_colour_of_card' => 'string',
        'medicare_position_on_card' => 'integer',
        'drivers_licence_number' => 'string',
        'drivers_licence_state' => 'string',
        'drivers_licence_card_number' => 'string',
        'drivers_licence_expiry' => 'datetime:Y-m-d',
        'passport_number' => 'string',
        'passport_expiry' => 'datetime:Y-m-d',
        'passport_issue_date' => 'date:Y-m-d',
        'passport_country_of_issue' => 'string',
        'gender' => 'string',
        'credit_status' => 'string',
        'comprehensive_credit_score' => 'integer',
        'comprehensive_credit_score_source' => 'string',
        'visa' => 'string',
        'lender' => 'array',
        'lender_plenti_residency' => 'string',
        'lender_plenti_forsee_repayment' => 'integer',
        'lender_society_one_visa_status' => 'string',
        'lender_pepper_residency' => 'string',
        'lender_pepper_purpose' => 'string',
        'lender_pepper_term_suit' => 'string',
        'lender_pepper_term_suit_details' => 'string',
        'lender_pepper_loan_looking_for' => 'array',
        'lender_pepper_foreseeable_change' => 'integer',
        'lender_pepper_change_expected' => 'string',
        'lender_pepper_loan_repayment_after_change' => 'string',
        'lender_pepper_increase_loan_amount' => 'integer',
        'lender_pepper_is_balloon_payment' => 'integer',
        'lender_pepper_balloon_payment' => 'string',
        'lender_pepper_reduced_payment' => 'string',
        'lender_pepper_detailed_reason_for_refinance' => 'string',
        'lender_pepper_is_planning_to_retire' => 'integer',
        'lender_pepper_response' => 'string',
        'lender_pepper_details' => 'string',
        'lender_pepper_relationship' => 'string',
        'other_first_name' => 'string',
        'other_middle_name' => 'string',
        'other_last_name' => 'string',
        'lender_wisr_bank_statement_preference' => 'string',
        'lender_wisr_illion_document' => 'string',
        'lender_wisr_has_significant_plan' => 'boolean',
        'lender_wisr_expense_increase_short_term' => 'boolean',
        'lender_wisr_expense_increase_long_term' => 'boolean',
        'lender_wisr_income_decrease_short_term' => 'boolean',
        'lender_wisr_income_decrease_long_term' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'commercial_role' => 'string',
        'is_sole_trader' => 'boolean',
        'abn' => 'string',
        'abn_registration_date' => 'date:Y-m-d',
        'gst_registration_date' => 'date:Y-m-d',
        'anzsic_code' => AnzsicCode::class,
    ];

    public static function foreignKeyName()
    {
        return Person::FOREIGN_KEY_NAME;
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
            'incomes' => null,
            'assets' => null,
            'liabilities' => null,
            'expenses' => null,
            'occupancies' => null,
            'validations' => null,
            // ! [FLEX1-569]
            // 'parentBusinesses' => 'parent-businesses',
            // 'parentLoans'      => 'parent-loans',
            'kind' => null,
            'parentParts' => 'parent-parts',
            'commitments' => null,
            'flowStatuses' => 'flow-statuses',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @param  \App\Nodifi\Enum\Values\MedicareColourOfCard|string|null  $medicareColourOfCard
     *
     * @throws \BadMethodCallException
     */
    public function setMedicareColourOfCardAttribute($medicareColourOfCard)
    {
        $this->attributes['medicare_colour_of_card'] = $this->setEnum(MedicareColourOfCard::class, $medicareColourOfCard);
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getMedicareColourOfCardAttribute(): ?MedicareColourOfCard
    {
        return $this->getEnum(MedicareColourOfCard::class, $this->attributes['medicare_colour_of_card'] ?? null);
    }

    /**
     * @param  \App\Nodifi\Enum\Values\Country|string|null  $country
     *
     * @throws \BadMethodCallException
     */
    public function setPassportCountryOfIssueAttribute($country)
    {
        $this->attributes['passport_country_of_issue'] = $this->setEnum(Country::class, $country);
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getPassportCountryOfIssueAttribute(): ?Country
    {
        return $this->getEnum(Country::class, $this->attributes['passport_country_of_issue'] ?? null);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Crm\Individual, $this>
     */
    public function individual(): BelongsTo
    {
        return $this->belongsTo(Individual::class);
    }

    /**
     * Return application this person belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    #[LodataRelationship('Application')]
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Return incomes attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Income, $this>
     */
    public function incomes(): MorphToMany
    {
        return $this->morphToMany(Income::class, 'incomeable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Employment, $this>
     */
    public function employments(): MorphToMany
    {
        return $this->morphToMany(Employment::class, 'incomeable', relatedPivotKey: 'income_id');
    }

    /**
     * Return assets attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Asset, $this>
     */
    public function assets(): MorphToMany
    {
        return $this->morphToMany(Asset::class, 'assetable');
    }

    /**
     * Return liabilities attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Liability, $this>
     */
    public function liabilities(): MorphToMany
    {
        return $this->morphToMany(Liability::class, 'liabilityable');
    }

    /**
     * Return expenses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Expense, $this>
     */
    public function expenses(): MorphToMany
    {
        return $this->morphToMany(Expense::class, 'expenseable');
    }

    /**
     * Return occupancies attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Occupancy, $this>
     */
    public function occupancies(): HasMany
    {
        return $this->hasMany(Occupancy::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\PrivacyDisclosure, $this>
     */
    public function privacyDisclosure(): HasOne
    {
        return $this->hasOne(PrivacyDisclosure::class)->current()->latest();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\PrivacyDisclosure, $this>
     */
    public function privacyDisclosures(): HasMany
    {
        return $this->hasMany(PrivacyDisclosure::class);
    }

    /**
     * Return validations attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Validation, $this>
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    /**
     * Return kind attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Kind, $this>
     */
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Part, $this>
     */
    public function parentParts(): MorphMany
    {
        return $this->morphMany(Part::class, 'child_partable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Commitment, $this>
     */
    public function commitments(): MorphToMany
    {
        return $this->morphToMany(Commitment::class, 'commitmentable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Flex\FlowStatus, $this>
     */
    public function flowStatuses(): MorphMany
    {
        return $this->morphMany(FlowStatus::class, 'entity');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Calculator, $this>
     */
    public function calculators(): MorphToMany
    {
        return $this->morphToMany(Calculator::class, 'calculatable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\BrokerAcknowledgement, $this>
     */
    public function brokerAcknowledgement(): HasOne
    {
        return $this->hasOne(BrokerAcknowledgement::class)->latest();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\BrokerAcknowledgement, $this>
     */
    public function brokerAcknowledgements(): HasMany
    {
        return $this->hasMany(BrokerAcknowledgement::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\BankStatementRequest, $this>
     */
    public function bankStatementRequests(): HasMany
    {
        return $this->hasMany(BankStatementRequest::class, 'recipient_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\DocumentCollectionRequest, $this>
     */
    public function documentCollectionRequests(): HasMany
    {
        return $this->hasMany(DocumentCollectionRequest::class, 'recipient_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\EquifaxReport, $this>
     */
    public function equifaxReports(): BelongsToMany
    {
        return $this->belongsToMany(
            related: EquifaxReport::class,
            table: 'equifax_reports_people',
            foreignPivotKey: 'person_id',
            relatedPivotKey: 'equifax_report_id'
        )->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Address, $this>
     */
    public function primaryBusinessLocation(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function scopeOrphaned(Builder $query)
    {
        $query->whereDoesntHave('parentParts');
    }

    public function isPrimaryApplicant()
    {
        return $this->parentParts->filter(function (Part $part) {
            return $part->kind_id === (string) Kinds\Part::applicant()
                && $part->priority === 1;
        })->isNotEmpty();
    }

    public function isSecondaryPerson()
    {
        return $this->isNonPrimaryApplicant() || $this->isNonBorrower();
    }

    public function isNonPrimaryApplicant()
    {
        return $this->parentParts->filter(function (Part $part) {
            return $part->kind_id === (string) Kinds\Part::applicant()
                && $part->priority !== 1;
        })->isNotEmpty();
    }

    public function isNonBorrower()
    {
        return $this->parentParts
            ->filter(fn (Part $part) => $part->kind_id === (string) Kinds\Part::nonBorrowingSpouse())
            ->isNotEmpty();
    }

    public function isBorrower(): bool
    {
        if ($this->parentParts->isEmpty()) {
            return false;
        }

        return ($this->parentParts->first()->kind_id ?? null) !== Kinds\Part::nonBorrowingSpouse()->value;
    }

    public function isApplicant(): bool
    {
        return $this->parentParts->contains('kind_id', Kinds\Part::applicant());
    }

    public function isKeyContact(): bool
    {
        return $this->parentParts->contains('kind_id', Kinds\Part::keyContact());
    }

    public function isAdult(): bool
    {
        return ($this->date_of_birth->age ?? 0) >= 18;
    }

    public function financialScorecard(): ?Calculator
    {
        return $this->calculators->first->isFinancialScorecard();
    }

    public function scopePrimaryApplicant($query)
    {
        $query->whereHas('parentParts', function ($query) {
            $query
                ->whereHas('kind', fn ($q) => $q->where('name', 'Applicant'))
                ->where('priority', 1);
        });
    }

    public function name(): ?string
    {
        return Str::of("{$this->first_name} {$this->last_name}")->squish()->toString() ?: null;
    }

    public function fullname(): ?string
    {
        return Str::of("{$this->first_name} {$this->middle_name} {$this->last_name}")->squish()->toString() ?: null;
    }

    public function getNameAttribute(): ?string
    {
        return $this->fullname();
    }

    public function otherFullname(): ?string
    {
        return Str::of("{$this->other_first_name} {$this->other_middle_name} {$this->other_last_name}")->squish()->toString() ?: null;
    }

    public function getCurrentOccupancyAttribute(): Occupancy
    {
        return $this->occupancies->first->isCurrent() ?: Occupancy::make();
    }

    public function getPreviousOccupancyAttribute(): Occupancy
    {
        return $this->occupancies->sortByDesc('start_date')->first->isPrevious() ?: Occupancy::make();
    }

    public function getTitleAttribute(): string
    {
        if (Gender::tryFrom($this->gender)?->equals(Gender::female() ?: false)) {
            return (MaritalStatus::tryFrom($this->marital_status)?->equals(MaritalStatus::married()) ?: false) ? Title::Mrs->name : Title::Ms->name;
        }

        return Title::Mr->name;
    }

    public function hasDriversLicence(): bool
    {
        return Str::of($this->drivers_licence_state)->isNotEmpty()
            && Str::of($this->drivers_licence_expiry)->isNotEmpty()
            && Str::of($this->drivers_licence_number)->isNotEmpty()
            && Str::of($this->drivers_licence_card_number)->isNotEmpty();
    }

    public function hasMedicare(): bool
    {
        return Str::of($this->medicare_number)->isNotEmpty()
            && Str::of($this->medicare_expiry)->isNotEmpty()
            && Str::of($this->medicare_colour_of_card)->isNotEmpty()
            && Str::of($this->medicare_position_on_card)->isNotEmpty();
    }

    public function hasPassport(): bool
    {
        return Str::of($this->passport_expiry)->isNotEmpty()
            && Str::of($this->passport_number)->isNotEmpty()
            && Str::of((string) $this->passport_country_of_issue)->isNotEmpty();
    }

    public function hasProofOfAge(): bool
    {
        return filled($this->proof_of_age_card_number)
            && filled($this->proof_of_age_card_state);
    }

    public function isDriversLicencePopulated(): bool
    {
        return Str::of($this->drivers_licence_state)->isNotEmpty()
            || Str::of($this->drivers_licence_expiry)->isNotEmpty()
            || Str::of($this->drivers_licence_number)->isNotEmpty()
            || Str::of($this->drivers_licence_card_number)->isNotEmpty();
    }

    public function isMedicarePopulated(): bool
    {
        return Str::of($this->medicare_number)->isNotEmpty()
            || Str::of($this->medicare_expiry)->isNotEmpty()
            || Str::of($this->medicare_colour_of_card)->isNotEmpty()
            || Str::of($this->medicare_position_on_card)->isNotEmpty();
    }

    public function isPassportPopulated(): bool
    {
        return Str::of($this->passport_expiry)->isNotEmpty()
            || Str::of($this->passport_number)->isNotEmpty()
            || Str::of((string) $this->passport_country_of_issue)->isNotEmpty()
            || Str::of((string) $this->passport_issue_date)->isNotEmpty();
    }

    public function isProofOfAgePopulated(): bool
    {
        return filled($this->proof_of_age_card_number)
            || filled($this->proof_of_age_card_state);
    }

    public function hasOtherName(): bool
    {
        return filled($this->other_first_name)
            || filled($this->other_middle_name)
            || filled($this->other_last_name);
    }

    public function currentIncome(?Kinds\Income $kind = null): ?Income
    {
        return $this
            ->incomes
            ->when($kind, fn (Collection $incomes) => $incomes->where('kind_id', (string) $kind))
            ->sortBy('created_at')
            ->first->isCurrent();
    }

    public function hasOtherCitizenship(): bool
    {
        if (Str::of($this->primary_country_of_citizenship)->trim()->isEmpty()) {
            return false;
        }

        return ! in_array($this->primary_country_of_citizenship, [
            Country::australia(),
            Country::newZealand(),
        ]);
    }

    public function hasCreditCard(): bool
    {
        return $this->liabilities->filter->isCreditCard()->isNotEmpty();
    }

    public function hasPersonalLoan(): bool
    {
        return $this->liabilities->filter->isUnsecuredPersonalLoan()->isNotEmpty();
    }

    public function hasPersonalDetails(): bool
    {
        return filled($this->first_name)
            && filled($this->last_name)
            && filled($this->mobile_phone)
            && filled($this->email);
    }

    public function isSpouse(): bool
    {
        return $this->isNonPrimaryApplicant() && in_array($this->marital_status, [
            MaritalStatus::married()->value,
            MaritalStatus::deFacto()->value,
        ]);
    }

    public function isMarried(): bool
    {
        return in_array($this->marital_status, [
            MaritalStatus::married()->value,
            MaritalStatus::deFacto()->value,
        ]);
    }

    public function workPhone(): ?Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->currentPAYGIncome()?->employment_contact_phone,
        );
    }

    public function currentPAYGIncome(): ?Income
    {
        return $this->incomes
            ->filter(fn (Income $income) => $income->isPAYGEmployment() && $income->isCurrent())
            ->first();
    }

    public function hasMortgageInvestment(): bool
    {
        return $this->liabilities->filter->isMortgageInvestment()->isNotEmpty() ||
            $this->expenses->filter->isMortgageInvestment()->isNotEmpty();
    }

    public function isDirector(): bool
    {
        return $this->parentParts->contains('kind_id', Kinds\Part::director()) ?: false;
    }

    public function isTrustee(): bool
    {
        return $this->parentParts->contains('kind_id', Kinds\Part::trustee()) ?: false;
    }

    public function isPartnership(): bool
    {
        return $this->parentParts->contains('kind_id', Kinds\Part::partner());
    }

    public function isUnemployed(): bool
    {
        return $this->incomes->filter(fn (Income $income) => $income->isCurrent() && ! $income->isEmployed())->isNotEmpty();
    }

    public function isBeneficialOwner(): bool
    {
        return $this->parentParts->contains('kind_id', Kinds\Part::beneficialOwner()) ?: false;
    }

    public function isPartner(): bool
    {
        return $this->parentParts->contains('kind_id', Kinds\Part::partner()) ?: false;
    }

    public function isOrphan(): bool
    {
        return $this->parentParts->isEmpty();
    }

    public function isGuarantor(): bool
    {
        return $this->parentParts->contains('kind_id', Kinds\Part::guarantor());
    }

    public function hasAssetsOrLiabilities(): bool
    {
        return $this->assets->isNotEmpty() || $this->liabilities->isNotEmpty();
    }

    public function ownsProperty(): bool
    {
        return $this->assets->filter->isProperty()->isNotEmpty();
    }

    public function hasThreeYearsEmployment(): bool
    {
        return $this->incomes
            ->filter->isEmployed()
            ->sum(fn ($income) => $income->years) >= 3;
    }

    public function routeNotificationForMail(): array
    {
        return [$this->email ?: '' => $this->display_name];
    }

    public function routeNotificationForSms(): string
    {
        return $this->mobile_phone ?: '';
    }

    /**
     * @throws \App\Exceptions\ApplicationException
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
            'first_name' => 'string',
            'middle_name' => 'string',
            'last_name' => 'string',
            'date_of_birth' => 'datetime:Y-m-d',
            'marital_status' => 'string',
            'number_of_dependants' => 'integer',
            'age_of_dependants' => 'string',
            'mobile_phone' => 'string',
            'other_phone' => 'string',
            'email' => 'string',
            'primary_country_of_citizenship' => 'string',
            'secondary_country_of_citizenship' => 'string',
            'visa_expiry_date' => 'datetime:Y-m-d',
            'previous_bankrupt' => 'string',
            'bankruptcy_status' => BankruptcyStatus::class,
            'bankruptcy_declared_date' => 'datetime:Y-m-d',
            'bankruptcy_discharge_date' => 'datetime:Y-m-d',
            'medicare_number' => 'string',
            'medicare_expiry' => 'date:Y-m-d',
            'medicare_colour_of_card' => 'string',
            'medicare_position_on_card' => 'integer',
            'drivers_licence_number' => 'string',
            'drivers_licence_state' => 'string',
            'drivers_licence_card_number' => 'string',
            'drivers_licence_expiry' => 'datetime:Y-m-d',
            'passport_number' => 'string',
            'passport_expiry' => 'datetime:Y-m-d',
            'passport_issue_date' => 'date:Y-m-d',
            'passport_country_of_issue' => 'string',
            'gender' => 'string',
            'credit_status' => 'string',
            'comprehensive_credit_score' => 'integer',
            'comprehensive_credit_score_source' => 'string',
            'visa' => 'string',
            'lender' => 'array',
            'lender_plenti_residency' => 'string',
            'lender_plenti_forsee_repayment' => 'integer',
            'lender_society_one_visa_status' => 'string',
            'lender_pepper_residency' => 'string',
            'lender_pepper_purpose' => 'string',
            'lender_pepper_term_suit' => 'string',
            'lender_pepper_term_suit_details' => 'string',
            'lender_pepper_loan_looking_for' => 'array',
            'lender_pepper_foreseeable_change' => 'integer',
            'lender_pepper_change_expected' => 'string',
            'lender_pepper_loan_repayment_after_change' => 'string',
            'lender_pepper_increase_loan_amount' => 'integer',
            'lender_pepper_is_balloon_payment' => 'integer',
            'lender_pepper_balloon_payment' => 'string',
            'lender_pepper_reduced_payment' => 'string',
            'lender_pepper_detailed_reason_for_refinance' => 'string',
            'lender_pepper_is_planning_to_retire' => 'integer',
            'lender_pepper_response' => 'string',
            'lender_pepper_details' => 'string',
            'lender_pepper_relationship' => 'string',
            'other_first_name' => 'string',
            'other_middle_name' => 'string',
            'other_last_name' => 'string',
            'lender_wisr_bank_statement_preference' => 'string',
            'lender_wisr_illion_document' => 'string',
            'lender_wisr_has_significant_plan' => 'boolean',
            'lender_wisr_expense_increase_short_term' => 'boolean',
            'lender_wisr_expense_increase_long_term' => 'boolean',
            'lender_wisr_income_decrease_short_term' => 'boolean',
            'lender_wisr_income_decrease_long_term' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'commercial_role' => 'string',
        ];
    }

    protected function currentEmployment(): Attribute
    {
        return Attribute::make(
            get: fn () => $this
                ->employments
                ->filter->isCurrent()
                ->first(),
        );
    }

    protected function secondaryIncomes(): Attribute
    {
        return Attribute::make(
            get: fn () => $this
                ->incomes
                ->filter((fn ($income) => $income->isCurrent() || $income->isSecondary()))
                ->reject(fn (Income $income) => $income->id === $this->currentIncome()?->id),
        );
    }

    protected function previousEmployment(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->incomes->filter(fn (Income $income) => $income->isPrevious() && $income->isEmployed())->first(),
        );
    }

    protected function lender(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): LenderPerson => LenderPerson::fromLenderField($attributes),
            set: fn (LenderPerson|array|null $value) => [
                'lender' => $value ? json_encode((array) $value) : $value,
            ]
        );
    }

    protected function currentUnemployedIncome(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->incomes->filter(fn (Income $income) => $income->isCurrent() && ! $income->isEmployed())->first(),
        );
    }

    protected function currentAddress(): Attribute
    {
        return Attribute::make(
            get: fn () => $this
                ->occupancies
                ->where('occupancy_situation', OccupancySituation::current()->value)
                ->sortByDesc->created_at
                ->first()
                ?->address
        );
    }

    protected function bankruptcyClaimed(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (is_null($this->previous_bankrupt)) {
                    return null;
                }

                $previousBankrupt = YesNo::from($this->previous_bankrupt)->toBoolean();

                return match (true) {
                    ! $previousBankrupt => BankruptcyClaimed::Never,
                    $this->bankruptcy_status?->isDischarged() => BankruptcyClaimed::Discharged,
                    $this->bankruptcy_status?->isCurrent() => BankruptcyClaimed::Current,
                    default => null
                };
            },
        );
    }

    protected function bankruptcyIsPart9(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->previous_bankrupt === YesNo::Yes->value && $this->bankruptcy_status?->isPart9(),
        );
    }

    protected function kindType(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getEnum(Kinds\Person::class, $this->kind_id)
        );
    }

    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: fn () => trim($this->name ?: "Person {$this->id}")
        );
    }

    protected function totalEmploymentHistory(): Attribute
    {
        return Attribute::make(
            get: function () {
                $latestPeriod = DateWindows::collect(
                    $this->incomes
                        ->filter->start_date
                        ->filter(fn (Income $income) => filled($income->end_date) || ($income->isCurrent() || $income->isSecondary()))
                        ->values()
                        ->map(DateTuple::fromIncome(...))
                )
                    ->overlap()
                    ->latest();

                return filled($latestPeriod) && $latestPeriod->endDate->isToday()
                    ? $latestPeriod->toInterval()
                    : CarbonInterval::years(0);
            }
        );
    }

    protected function totalOccupancyDuration(): Attribute
    {
        return Attribute::make(
            get: function () {
                $start = $this->occupancies
                    ->sortBy->start_date
                    ->first()?->start_date;

                $end = ($this->occupancies->filter->isCurrent()->isNotEmpty())
                    ? Date::now()
                    : $this->occupancies
                        ->sortByDesc->end_date
                        ->first()?->end_date;

                return filled($start) && filled($end)
                    ? CarbonInterval::make($start->diff($end))
                    : CarbonInterval::years(0);
            }
        );
    }

    protected function totalMonthlyIncome(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make(0)->add(
                ...$this
                    ->incomes
                    ->filter(fn ($income) => $income->isCurrent() || $income->isSecondary())
                    ->map(fn (Income $income) => match (true) {
                        IncomeSplit::make($income)->isSplit() && $this->isPrimaryApplicant() => IncomeSplit::make($income)->primarySplitMonthlyAmount(),
                        IncomeSplit::make($income)->isSplit() && $this->isSecondaryPerson() => IncomeSplit::make($income)->secondarySplitMonthlyAmount(),
                        default => $income->total_monthly_amount,
                    })
            )
        );
    }

    protected function privacyDisclosureStatus(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                $this
                    ->commitments
                    ->filter->hasTerm(
                        TermSlug::PrivacyAndCreditGuideQuoteManuallySigned,
                        TermSlug::PrivacyManuallySigned,
                    )
                    ->isNotEmpty() => IndividualDetailsStatus::ManuallySigned,
                $this->privacyDisclosures()->latest()->first()?->isVoid() => IndividualDetailsStatus::Void,
                $this->privacyDisclosure?->isExpiring(),
                $this->privacyDisclosures()->latest()->first()?->isExpired() => IndividualDetailsStatus::Expired,
                $this->privacyDisclosure?->isSigned() => IndividualDetailsStatus::Signed,
                $this->privacyDisclosure?->isSent() => IndividualDetailsStatus::Sent,
                default => IndividualDetailsStatus::NotSigned
            }
        );
    }

    protected function creditGuideAndQuoteStatus(): Attribute
    {
        return Attribute::get(
            fn () => match (true) {
                $this->application?->isCommercial() => null,
                $this
                    ->commitments
                    ->filter->hasTerm(TermSlug::PrivacyAndCreditGuideQuoteManuallySigned)
                    ->isNotEmpty() => IndividualDetailsStatus::ManuallySigned,
                $this->privacyDisclosure?->isSigned() => IndividualDetailsStatus::Signed,
                $this->privacyDisclosure?->isSent() => IndividualDetailsStatus::Sent,
                $this->privacyDisclosures()->latest()->first()?->isVoid() => IndividualDetailsStatus::Void,
                default => IndividualDetailsStatus::NotSigned
            }
        );
    }

    protected function factFindStatus(): Attribute
    {
        return Attribute::get(
            fn () => match (true) {
                $this->application?->application_form_type === ApplicationFormType::Commercial => null,
                $this->application?->users?->pluck('email')->contains($this->email) => IndividualDetailsStatus::Sent,
                default => IndividualDetailsStatus::NotSent
            }
        );
    }

    protected function brokerAcknowledgementStatus(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                $this->brokerAcknowledgement?->isVoid() => IndividualDetailsStatus::Void,
                $this->brokerAcknowledgement?->isExpiring() => IndividualDetailsStatus::Expired,
                $this->brokerAcknowledgement?->isSigned() => IndividualDetailsStatus::Signed,
                $this->brokerAcknowledgement?->isSent() => IndividualDetailsStatus::Sent,
                default => IndividualDetailsStatus::NotSent
            }
        );
    }

    protected function activeDocumentCollectionRequest(): Attribute
    {
        return Attribute::get(
            fn () => $this->documentCollectionRequests
                ->filter->is_active
                ->sortByDesc('created_at')
                ->first()
        );
    }

    protected function externalLink(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            blank($this->external_reference) => null,
            $this->application?->group?->usesMyCrm() => vsprintf('%s/%s', [
                rtrim(config('services.mycrm.nodifi.url'), '/'),
                str_replace('{personId}', $this->external_reference, ltrim(config('services.mycrm.links.contact_person'), '/')),
            ]),
            $this->application?->group?->usesNodifiCrm() => vsprintf('%s/%s', [
                rtrim(config('services.salesforce.instances.nodificrm.base_url'), '/'),
                str_replace('{personId}', $this->external_reference, ltrim(config('services.salesforce.instances.nodificrm.links.contact_person'), '/')),
            ]),
            default => null,
        });
    }

    protected function factFindEnabled(): Attribute
    {
        return Attribute::get(fn () => $this->belongsToMany(Application::class, 'application_user')
            ->using(ApplicationUser::class)
            ->withPivot('fact_find_enabled')
            ->wherePivot('application_id', $this->application_id)
            ->first()
            ?->pivot->fact_find_enabled ?? false
        );
    }

    protected function bidStatus(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                ! $this->application?->requiresBid() => null,
                $this
                    ->commitments
                    ->filter->hasTerm(TermSlug::BidDocumentManuallySigned)
                    ->isNotEmpty() => IndividualDetailsStatus::ManuallySigned,
                default => $this->application->bid_status,
            },
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\Illuminate\Support\Collection<int, \App\Nodifi\Enum\Kinds\Part>, never>
     */
    protected function roles(): Attribute
    {
        return Attribute::get(fn () => $this
            ->parentParts
            ->map(fn (Part $part) => $part->kind_type)
            ->unique()
            ->filter()
            ->values()
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<bool, never>
     */
    protected function isLinkedToCrm(): Attribute
    {
        return Attribute::get(fn () => filled($this->individual));
    }
}
