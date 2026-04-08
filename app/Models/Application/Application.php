<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\DataTransferObjects\Lender\Application as LenderApplication;
use App\Enablement\Enums\IndividualDetailsStatus;
use App\Enablement\Support\LoanDetails;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ClosedReason;
use App\Enums\Applications\ProductType;
use App\Enums\LoanTerm;
use App\Enums\ReferralType;
use App\Enums\TermSlug;
use App\Exceptions\ApplicationException;

use App\Models\Concerns\CastsEnums;
use App\Models\Concerns\HasScratchpad;
use App\Models\Crm\RelatedContact;
use App\Models\Flex\FlowStatus;
use App\Models\Flex\Step;
use App\Models\Flex\StepStatus;
use App\Models\Model;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\PartTree\PartTree;
use App\Nodifi\Support\SplitCalculator;
use App\Observers\Application\ApplicationObserver;
use App\Role;
use App\User;
use App\Webhooks\Observers\ApplicationObserver as WebhookApplicationObserver;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * @property string $guid
 * @property string|null $enquiry_reference
 * @property \App\Nodifi\Enum\Values\ApplicationType|null $type
 * @property-read \App\Enums\ReferralType $referral_type
 * @property-read \App\User|null $loan_writer
 * @property-read string|null $sms_sender
 * @property-read bool $is_archived
 * @property-read \App\Enablement\Enums\IndividualDetailsStatus|null $bid_status
 * @property-read \App\Enablement\Enums\IndividualDetailsStatus|null $cpd_status
 * @property-read \App\Nodifi\Enum\ApplicantType|null $applicant_type
 * @property-read \Carbon\CarbonInterface|null $actual_early_payout_date
 * @property-read \App\Models\Application\ReferralHubAgreement|null $associated_referral_hub_agreement
 * @property-read \App\Nodifi\Money\Money $purchase_deposit_trade_in_amount
 * @property-read \App\Nodifi\Money\Money $purchase_payment_payout_amount
 * @property-read \App\Nodifi\Money\Money $purchase_price
 * @property-read \App\Nodifi\Money\Money $purchase_deposit
 * @property-read \App\Nodifi\Money\Money $purchase_trade_in_amount
 * @property-read \App\Nodifi\Money\Money $purchase_payout_amount
 * @property-read \App\Nodifi\Money\Money $upfront_policies_amount
 * @property-read \App\Nodifi\Money\Money $financed_policies_amount
 * @property-read \App\Enums\Applications\ApplicationFormType|null $application_form_type
 * @property-read \Illuminate\Support\Collection<array-key, \App\Models\Application\Person> $fact_find_applicants
 * @property float $actual_partner_split
 * @property string|null $name
 * @property string $display_name
 * @property-read string $display_description
 * @property-read string $file_path
 * @property-read string|null $normalised_external_reference
 */
#[ObservedBy([ApplicationObserver::class, WebhookApplicationObserver::class])]
class Application extends Model
{
    use CastsEnums;
    use HasFactory;
    use HasScratchpad;
    use HasSnowflakes;
    use LogsActivity;

    // default `type`
    const TYPE = 'applications';

    const EVENTS = [
        'created' => 'applications.created',
        'updated' => 'applications.updated',
        'clone' => 'run.clone',
        'template' => 'run.template',
        'convert' => 'run.convert',
        'submitted' => 'applications.submitted',
        'adopted' => 'applications.adopted',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'application_id';

    public static $excludeFromSchemaAttributes = [
        'engagement_external_reference',
    ];

    // base `route`
    public $baseRoute = 'applications';

    /** @var list<string> */
    protected $fillable = [
        'guid',
        'enquiry_reference',
        'description',
        'meta_data',
        'archived_at',
        'tnf',
        'hybrid_tnf',
        'edited',
        'locked',
        'status',
        'stage',
        'credit_officer_name',
        'credit_officer_user_id',
        'settlement_date',
        'approval_date',
        'closed_date',
        'closed_reason',
        'approval_condition',
        'settlement_docs_req',
        'source_external_reference',
        'settlement_officer_name',
        'submitted_to_assister_date',
        'submitted_to_lender_date',
        'lender',
        'notes',
        'actual_early_payout_date',
        'engagement_external_reference',
        'fact_find_locked',
        'actual_partner_split',
        'approval_conditions',
        'settlement_conditions',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'guid' => 'string',
        'enquiry_reference' => 'string',
        'description' => 'string',
        'group_id' => 'string',
        'owner_user_id' => 'string',
        'clone' => 'integer',
        'source_application_id' => 'string',
        'meta_data' => 'json',
        'tnf' => 'integer',
        'hybrid_tnf' => 'integer',
        'target' => 'string',
        'source_external_reference' => 'string',
        'edited' => 'integer',
        'locked' => 'integer',
        'type' => 'string',
        'status' => 'string',
        'stage' => 'string',
        'credit_officer_name' => 'string',
        'credit_officer_user_id' => 'string',
        'settlement_officer_name' => 'string',
        'settlement_date' => 'date:Y-m-d',
        'approval_date' => 'date:Y-m-d',
        'closed_date' => 'date:Y-m-d',
        'approval_condition' => 'string',
        'settlement_docs_req' => 'string',
        'submitted_to_assister_date' => 'date:Y-m-d',
        'submitted_to_lender_date' => 'date:Y-m-d',
        'closed_reason' => ClosedReason::class,
        'lender' => 'array',
        'notes' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'archived_at' => 'datetime',
        'referred_by_id' => 'string',
        'referred_by_support_id' => 'string',
        'referred_to_id' => 'string',
        'actual_early_payout_date' => 'date:Y-m-d',
        'engagement_external_reference' => 'string',
        'fact_find_locked' => 'boolean',
    ];

    public static function foreignKeyName()
    {
        return Application::FOREIGN_KEY_NAME;
    }

    /**************************************************
     * ! ATTENTION:
     * * These functions are used by other classes.
     * * Please be aware when updating these functions.
     *
     * * Please search for any other uses of these.
     */
    public static function allAccessible($user): Collection
    {
        $records = collect();

        if (($guids = getMiddlewareData('StoreKeys', 'keys.guids')) &&
            Role::basePermissions('read', 'applications', 'guest')->exists()
        ) {
            $records = $records->merge(self::whereDoesntHave('users')->whereIn('guid', $guids)->get());
        }

        if (is_null($user)) {
            return $records;
        }

        if ($user->canRead('all', self::TYPE)) {
            return $records->merge(self::all());
        }

        $groups = [];

        if ($user->canRead('group', self::TYPE)) {
            $groups = $user->groups->pluck('id')->toArray();
        }

        if ($groups) {
            $_filterByGroups = function ($query) use ($groups) {
                $query->whereIn('id', $groups);
            };

            $records = $records->merge(self::whereHas('group', $_filterByGroups)->get());
        }

        if ($user->canRead('own', self::TYPE)) {
            $records = $records->merge(self::whereHas('owner', function ($query) use ($user) {
                $query->where('id', $user->id);
            })->get());

            $records = $records->merge(self::whereHas('users', function ($query) use ($user) {
                $query->where('id', $user->id);
            })->get());
        }

        return $records;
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
            'owner' => null,
            'users' => null,
            'loan' => null,
            'box' => null,
            'purchases' => null,
            'addresses' => null,
            'occupancies' => null,
            'people' => null,
            'businesses' => null,
            'references' => null,
            'assets' => null,
            'liabilities' => null,
            'incomes' => null,
            'expenses' => null,
            'validations' => null,
            'group' => null,
            'flowStatuses' => 'flow-statuses',
            'stepStatuses' => 'step-statuses',
            'parts' => null,
            'sub' => null,
            'bid' => null,
            'bidLenders' => 'bid-lenders',
            'leads' => null,
            'calculation' => null,
            'quote' => null,
            'mappingResults' => 'mapping-results',
            'fileNotes' => 'file-notes',
            'eventLogs' => 'event-logs',
            'commitments' => null,
            'assisterSubmissions' => 'assister-submissions',
            'lenderSubmissions' => 'lender-submissions',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @param  \App\Nodifi\Enum\Values\ApplicationStage|string|null  $stage
     *
     * @throws \BadMethodCallException
     */
    public function setStageAttribute($stage)
    {
        $this->attributes['stage'] = $this->setEnum(ApplicationStage::class, $stage);
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getStageAttribute(): ?ApplicationStage
    {
        return $this->getEnum(ApplicationStage::class, $this->attributes['stage']);
    }

    /**
     * @param  \App\Nodifi\Enum\Values\ApplicationStatus|string|null  $status
     *
     * @throws \BadMethodCallException
     */
    public function setStatusAttribute($status)
    {
        $this->attributes['status'] = $this->setEnum(ApplicationStatus::class, $status);
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getStatusAttribute(): ?ApplicationStatus
    {
        return $this->getEnum(ApplicationStatus::class, $this->attributes['status']);
    }

    /**
     * @param  \App\Nodifi\Enum\Values\ApplicationTarget|string|null  $target
     *
     * @throws \BadMethodCallException
     */
    public function setTargetAttribute($target)
    {
        $this->attributes['target'] = $this->setEnum(ApplicationTarget::class, $target);
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getTargetAttribute(): ?ApplicationTarget
    {
        return $this->getEnum(ApplicationTarget::class, data_get($this->attributes, 'target'));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\User, $this, \App\Models\Application\ApplicationUser>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->using(ApplicationUser::class)
            ->withPivot([
                'person_id',
                'fact_find_enabled',
            ])
            ->withTimestamps();
    }

    /**
     * Return loan attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\Loan, $this>
     */
    public function loan(): HasOne
    {
        return $this->hasOne(Loan::class);
    }

    /**
     * Return box attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\Box, $this>
     */
    public function box(): HasOne
    {
        return $this->hasOne(Box::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\CreditProposalDisclosure, $this>
     */
    public function creditProposalDisclosure(): HasOne
    {
        return $this->hasOne(CreditProposalDisclosure::class)->current()->latest();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\CreditProposalDisclosure, $this>
     */
    public function creditProposalDisclosures(): HasMany
    {
        return $this->hasMany(CreditProposalDisclosure::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\PrivacyDisclosure, $this>
     */
    public function privacyDisclosures(): HasMany
    {
        return $this->hasMany(PrivacyDisclosure::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\BrokerAcknowledgement, $this>
     */
    public function brokerAcknowledgements(): HasMany
    {
        return $this->hasMany(BrokerAcknowledgement::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Purchase, $this>
     */
    public function purchasesAndPolicies(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Return purchases attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Purchase, $this>
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class)->withoutPolicies();
    }

    /**
     * Return policies attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Purchase, $this>
     */
    public function policies(): HasMany
    {
        return $this->hasMany(Purchase::class)->policies();
    }

    /**
     * Return addresses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Address, $this>
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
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
     * Return people attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Person, $this>
     */
    public function people(): HasMany
    {
        return $this->hasMany(Person::class);
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Person>
     */
    public function peopleOnPartTree(): Collection
    {
        return PartTree::make($this)->people();
    }

    /**
     * Return businesses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Business, $this>
     */
    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Business>
     */
    public function businessesOnPartTree(): Collection
    {
        return PartTree::make($this)->businesses();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Trust, $this>
     */
    public function trusts(): HasMany
    {
        return $this->hasMany(Trust::class);
    }

    /**
     * Return occupancies attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Reference, $this>
     */
    public function references(): HasMany
    {
        return $this->hasMany(Reference::class);
    }

    /**
     * Return assets attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Asset, $this>
     */
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    /**
     * Return liabilities attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Liability, $this>
     */
    public function liabilities(): HasMany
    {
        return $this->hasMany(Liability::class);
    }

    /**
     * Return incomes attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Income, $this>
     */
    public function incomes(): HasMany
    {
        return $this->hasMany(Income::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Employment, $this>
     */
    public function employments(): HasMany
    {
        return $this->hasMany(Employment::class);
    }

    /**
     * Return expenses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Expense, $this>
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    /**
     * Return validations attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Validation, $this>
     */
    public function validations(): HasMany
    {
        return $this->hasMany(Validation::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Flex\FlowStatus, $this>
     */
    public function flowStatuses(): HasMany
    {
        return $this->hasMany(FlowStatus::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough<\App\Models\Flex\StepStatus, \App\Models\Flex\FlowStatus, $this>
     */
    public function stepStatuses(): HasManyThrough
    {
        return $this->hasManyThrough(StepStatus::class, FlowStatus::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Part, $this>
     */
    public function parts(): HasMany
    {
        return $this->hasMany(Part::class);
    }

    public function applicants(): HasMany
    {
        return $this->parts()->where('kind_id', Kinds\Part::applicant());
    }

    public function beneficiaries(): HasMany
    {
        return $this->parts()->where('kind_id', Kinds\Part::beneficialOwner());
    }

    public function directors(): HasMany
    {
        return $this->parts()->where('kind_id', Kinds\Part::director());
    }

    public function guarantors(): HasMany
    {
        return $this->parts()->where('kind_id', Kinds\Part::guarantor());
    }

    public function trustees(): HasMany
    {
        return $this->parts()->where('kind_id', Kinds\Part::trustee());
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\EventLog, $this>
     */
    public function eventLogs(): HasMany
    {
        return $this->hasMany(EventLog::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\Sub, $this>
     */
    public function sub(): HasOne
    {
        return $this->hasOne(Sub::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\Bid, $this>
     */
    public function bid(): HasOne
    {
        return $this->hasOne(Bid::class)->latest();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Bid, $this>
     */
    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough<\App\Models\Application\BidLender, \App\Models\Application\Bid, $this>
     */
    public function bidLenders(): HasManyThrough
    {
        return $this->hasManyThrough(BidLender::class, Bid::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\Lead, $this>
     */
    public function lead(): HasOne
    {
        return $this->hasOne(Lead::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Lead, $this>
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\Calculation, $this>
     */
    public function calculation(): HasOne
    {
        return $this->hasOne(Calculation::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne<\App\Models\Application\Quote, $this>
     */
    public function quote(): MorphOne
    {
        return $this->morphOne(Quote::class, 'quoteable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\MappingResult, $this>
     */
    public function mappingResults(): HasMany
    {
        return $this->hasMany(MappingResult::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\FileNote, $this>
     */
    public function fileNotes(): HasMany
    {
        return $this->hasMany(FileNote::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Commitment, $this>
     */
    public function commitments(): HasMany
    {
        return $this->hasMany(Commitment::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\AssisterSubmission, $this>
     */
    public function assisterSubmissions(): HasMany
    {
        return $this->hasMany(AssisterSubmission::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\LenderSubmission, $this>
     */
    public function lenderSubmission(): HasOne
    {
        return $this->lenderSubmissions()->active()->latest()->one();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\LenderSubmission, $this>
     */
    public function lenderSubmissions(): HasMany
    {
        return $this->hasMany(LenderSubmission::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\CommercialScenario, $this>
     */
    public function commercialScenarios(): HasMany
    {
        return $this->hasMany(CommercialScenario::class);
    }

    public function primaryCommercialScenario(): HasOne
    {
        return $this->hasOne(CommercialScenario::class)->where('is_primary', true);
    }

    public function successfulLenderSubmission(): ?LenderSubmission
    {
        return $this->lenderSubmissions()->firstWhere('status', LenderSubmissionStatus::lenderSubmissionSuccessful());
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\FinancialLog, $this>
     */
    public function financialLogs(): HasMany
    {
        return $this->hasMany(FinancialLog::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\SmsMessage, $this>
     */
    public function smsMessages(): HasMany
    {
        return $this->hasMany(SmsMessage::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\EquifaxReport, $this>
     */
    public function equifaxReports(): HasMany
    {
        return $this->hasMany(EquifaxReport::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\BankStatementRequest, $this>
     */
    public function bankStatementRequests(): HasMany
    {
        return $this->hasMany(BankStatementRequest::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\DocumentCollectionRequest, $this>
     */
    public function documentCollectionRequests(): HasMany
    {
        return $this->hasMany(DocumentCollectionRequest::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->setDescriptionForEvent(fn (string $eventName) => "This model has been {$eventName}")
            ->logAll()
            ->logOnlyDirty();
    }

    /**
     * Return all members as a Collection (or just those specified in filter).
     *
     * usage:
     *
     * $application->members(); // get all members (any type)
     * $application->members(["loans"]); // get loans only
     * $application->members(["people", "businesses"]); get people and businesses only
     */
    public function members($filter = null): Collection
    {
        if (! $filter) { // include all by default
            $filter = [
                'loans',
                'boxes',
                'purchase',
                'businesses',
                'people',
                'references',
                'addresses',
                'occupancies',
                'assets',
                'liabilities',
                'expenses',
                'incomes',
            ];
        }

        $members = collect();

        // loan	(one)

        if (in_array('loans', $filter)) {
            $loans = $this->loan()->get();

            foreach ($loans as $attributes) {
                $members->add($this->formatMember('loans', $attributes));
            }
        }

        // businesses (many)

        if (in_array('businesses', $filter)) {
            $businesses = $this->businesses()->get();

            foreach ($businesses as $attributes) {
                $members->add($this->formatMember('businesses', $attributes));
            }
        }

        // people (many)

        if (in_array('people', $filter)) {
            $people = $this->people()->get();

            foreach ($people as $attributes) {
                $members->add($this->formatMember('people', $attributes));
            }
        }

        // references (many)

        if (in_array('references', $filter)) {
            $references = $this->references()->get();

            foreach ($references as $attributes) {
                $members->add($this->formatMember('references', $attributes));
            }
        }

        // box (one)

        if (in_array('boxes', $filter)) {
            $boxes = $this->box()->get();

            foreach ($boxes as $attributes) {
                $members->add($this->formatMember('boxes', $attributes));
            }
        }

        // purchases (many)

        if (in_array('purchases', $filter)) {
            $purchases = $this->purchases()->get();

            foreach ($purchases as $attributes) {
                $members->add($this->formatMember('purchases', $attributes));
            }
        }

        // occupancies (many)

        if (in_array('occupancies', $filter)) {
            $occupancies = $this->occupancies()->get();

            foreach ($occupancies as $attributes) {
                $members->add($this->formatMember('occupancies', $attributes));
            }
        }

        // addresses (many)

        if (in_array('addresses', $filter)) {
            $addresses = $this->addresses()->get();

            foreach ($addresses as $attributes) {
                $members->add($this->formatMember('addresses', $attributes));
            }
        }

        // assets (many)

        if (in_array('assets', $filter)) {
            $assets = $this->assets()->get();

            foreach ($assets as $attributes) {
                $members->add($this->formatMember('assets', $attributes));
            }
        }

        // liabilities (many)

        if (in_array('liabilities', $filter)) {
            $liabilities = $this->liabilities()->get();

            foreach ($liabilities as $attributes) {
                $members->add($this->formatMember('liabilities', $attributes));
            }
        }

        // incomes (many)

        if (in_array('incomes', $filter)) {
            $incomes = $this->incomes()->get();

            foreach ($incomes as $attributes) {
                $members->add($this->formatMember('incomes', $attributes));
            }
        }

        // expenses (many)

        if (in_array('expenses', $filter)) {
            $expenses = $this->expenses()->get();

            foreach ($expenses as $attributes) {
                $members->add($this->formatMember('expenses', $attributes));
            }
        }

        return $members;
    }

    // gets the primary application (person) through a person's priority in part

    public function primaryApplicant(): ?Person
    {
        return $this->people->first->isPrimaryApplicant();
    }

    public function secondaryPerson(): ?Person
    {
        return $this->people->first->isSecondaryPerson();
    }

    // the same as the primary applicant, instead of a person, the business is the primary applicant

    public function primaryBusiness(): ?Business
    {
        return $this->businesses->first->isPrimaryBusiness();
    }

    public function primaryApplicantId()
    {
        return ! is_null($this->primaryApplicant()) ? $this->primaryApplicant()->id : (! is_null($this->primaryBusiness()) ? $this->primaryBusiness()->id : null);
    }

    public function primaryPurchase(): ?Purchase
    {
        return $this->purchases->first();
    }

    public function applicationType(): ?string
    {
        if (($this->attributes['type'] ?? null) === ApplicationType::commercialLending()->value) {
            return (string) $this->attributes['type'];
        }

        if ($this->isConsumer()) {
            return $this->consumerAppType();
        }

        if ($this->isCommercial()) {
            return $this->commercialAppType();
        }

        return null;
    }

    public function isCommercial(): bool
    {
        return $this->loan?->isCommercial() ?: false;
    }

    public function isConsumer(): bool
    {
        return $this->isCommercial() === false;
    }

    public function consumerAppType(): ?string
    {
        [$applicants, $nbs] = $this->people->loadMissing('parentParts')
            ->filter(function (Person $person) {
                return $person->parentParts->pluck('kind_id')->contains(fn (?string $kindId) => in_array($kindId, [
                    Kinds\Part::applicant(),
                    Kinds\Part::nonBorrowingSpouse(),
                ]));
            })
            ->partition(fn (Person $person) => $person->parentParts->contains('kind_id', Kinds\Part::applicant()));

        if (($applicants?->count() ?? 0) === 1 && ($nbs?->count() ?? 0) === 1) {
            return (string) ApplicationType::consumerIndividualNonBorrowingSpouse();
        }

        if (($applicants?->count() ?? 0) > 1) {
            return (string) ApplicationType::consumerJoint();
        }

        if (($applicants?->count() ?? 0) === 1) {
            return (string) ApplicationType::consumerIndividual();
        }

        return null;
    }

    public function commercialAppType(): ?string
    {
        return match (Kinds\Loan::tryFrom($this->loan?->kind_id)) {
            Kinds\Loan::company() => (string) ApplicationType::commercialCompany(),
            Kinds\Loan::partnership() => (string) ApplicationType::commercialPartnership(),
            Kinds\Loan::individual() => (string) ApplicationType::commercialPAYGChattelMortgage(),
            Kinds\Loan::soleTrader() => (string) ApplicationType::commercialSoleTrader(),
            Kinds\Loan::trust() => match ($this->primaryBusiness()?->childParts->first()?->child?->kind_id) {
                (string) Kinds\Person::individual() => (string) ApplicationType::commercialTrustIndividualTrustee(),
                default => (string) ApplicationType::commercialTrustCompanyTrustee(),
            },
            default => null,
        };
    }

    public function primaryApplicantType(): ?string
    {
        if (is_null($this->primaryApplicant()) && is_null($this->primaryBusiness())) {
            return null;
        }

        if ($this->primaryApplicant()) {
            return (string) ApplicantType::person();
        }

        return (string) ApplicantType::business();
    }

    public function getNonBorrower(): ?Person
    {
        return $this->people->first->isNonBorrower();
    }

    public function applicationName()
    {
        if ($this->primaryApplicantType() === (string) ApplicantType::person()) {
            $name = $this->primaryApplicant()->name();

            // non-primary applicants and non-borrowing-spouses are only appended if primary applicant is found

            if ($name) {
                $people = $this->people->loadMissing('parentParts');

                foreach ($people as $person) {
                    if (($person->isNonPrimaryApplicant() || $person->isNonBorrower()) && $person->name()) {
                        $name .= ' and '.$person->name();
                    }
                }
            }

            return Str::of((string) $name)->isNotEmpty() ? $name : null;
        }

        return $this->primaryBusiness()?->name();
    }

    public function loanAmount()
    {
        return $this->loan->requested_required_loan_amount ?? 0;
    }

    public function appLoanType()
    {
        if ($this->isCommercial()) {
            switch ($this->loan->loan_type) {
                case 'Asset Finance':
                case 'Novated Lease':
                case 'Property Finance':
                    return 'Commercial Asset';

                case 'Unsecured':
                    return 'Business Funding';

                case 'Commercial Lending':
                    return 'Commercial Lending';
            }
        }

        switch ($this->loan?->loan_type) {
            case 'Asset Finance':
            case 'Novated Lease':
            case 'Property Finance':
                return 'Consumer Asset';

            case 'Unsecured':
                return 'Personal Loan';
        }
    }

    public function getlastFlowStep()
    {
        $flowStatus = $this->flowStatuses()->first();
        $flow = $flowStatus->flow;

        $last_step = Step::where('flow_id', $flow->id)->max('index');

        if ($last_step) {
            return $last_step;
        }
    }

    // * Definition found here: https://positivegroup.atlassian.net/browse/FLEX1-5871
    public function isGuest()
    {
        return $this->owner()->doesntExist();
    }

    public function isMine($user = null)
    {
        $authUser = null;

        if (! $this->isGuest()) {
            $authUser = ! is_null($user) ? $user->id : Auth::user()->id;
        }

        return ! $this->isGuest() && $this->owner->id == $authUser;
    }

    public function accessible($action, ?User $user = null)
    {
        $resource = 'applications';

        // an application is accesible to a user if the application is:
        /*
         * 1) a guest app or
         * 2) the auth user has permission to access them.
         */
        if ($user ??= Auth::user()) {
            if ($user->hasPermission($action, $resource, 'all')) {
                return true;
            }

            if ($user->hasPermission($action, $resource, 'group')) {
                $appGroup = $this->group()->first();

                if ($user->groups()->where('id', $appGroup->id)->exists()) {
                    return true;
                }
            }

            if ($user->hasPermission($action, $resource, 'own')) {
                $ownerAndUsers = array_merge(
                    $this->owner()->pluck('id')->toArray(),
                    $this->users()->pluck('id')->toArray()
                );

                if (in_array($user->id, $ownerAndUsers)) {
                    return true;
                }
            }

            if ($this->isGuest() && $user->hasPermission($action, $resource, 'guest')) {
                return true;
            }
        } else {
            if ($this->isGuest() && Role::basePermissions($action, $resource, 'guest')->exists()) {
                return true;
            }
        }

        return false;
    }

    public function scopeAccessible(Builder $query, User $user)
    {
        if ($user->canRead('all', self::TYPE)) {
            return;
        }

        $query->where(function (Builder $query) use ($user) {
            $groups = $user->groups->pluck('id')->toArray();

            if ($groups && $user->canRead('group', self::TYPE)) {
                $query->whereHas('groups', function ($query) use ($groups) {
                    $query->whereIntegerInRaw('id', $groups);
                });
            }

            if ($user->canRead('own', self::TYPE)) {
                $query->orWhere('id', $user->id);
            }
        });
    }

    public function scopeGuestApps($query)
    {
        // $authUser = Auth::user();

        // $filterUsers = function($query) use ($authUser)
        // {
        //     $authUserGroups = $authUser->groups()->pluck('id')->toArray();

        //     $groupFilter = function ($query) use ($authUserGroups) {
        //         $query->whereIn('id', $authUserGroups);
        //     };

        //     $query->whereHas('group', $groupFilter);
        // };

        /*
         * note:
         * * when function - https://laravel.com/docs/6.x/queries#conditional-clauses
         */
        return $query->doesntHave('users')/* ->when($authUser, $filterUsers) */;
    }

    public function scopeGuid($query, $guid)
    {
        return $query->where('guid', $guid)->first();
    }

    public function scopeScenarios(Builder $query): void
    {
        $query
            ->whereHas('leads', fn ($query) => $query->where('form', Form::scenario()))
            ->whereNull('status')
            ->whereNull('stage')
            ->doesntHave('loan');
    }

    public function scopeDrafts($query)
    {
        $query
            ->where('status', ApplicationStatus::draft())
            ->whereNull('archived_at')
            ->has('loan')
            ->whereHas('owner', fn ($query) => $query->active());
    }

    public function scopeSubmissions(Builder $query): void
    {
        $query
            ->where(fn ($query) => $query
                ->where('status', ApplicationStatus::review())
                ->orWhere('status', ApplicationStatus::submitted())
                ->orWhere('status', ApplicationStatus::approved())
                ->orWhere('status', ApplicationStatus::committed()))
            ->whereNull('archived_at');
    }

    public function scopeSettled(Builder $query): void
    {
        $query
            ->where('status', ApplicationStatus::closedWon())
            ->whereNull('archived_at');
    }

    public function scopeLost(Builder $query): void
    {
        $query
            ->where('status', ApplicationStatus::closedLost())
            ->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): void
    {
        $query
            ->whereNotNull('archived_at');
    }

    public function scopeWithoutArchived(Builder $query): void
    {
        $query
            ->whereNull('archived_at');
    }

    public function scopeActive(Builder $query): void
    {
        $query
            ->whereNot(fn ($query) => $query
                ->where('status', ApplicationStatus::closedWon())
                ->orWhere('status', ApplicationStatus::closedLost()))
            ->whereNull('archived_at');
    }

    public function scopeWhereNameLike(Builder $query, string $partialName): void
    {
        // There are a few places the application name can be derived from. Here
        // we query for that name.
        $query->where(
            fn ($query) => $query
                ->whereHas(
                    'leads',
                    fn ($query) => $query
                        ->where('name', 'like', "%{$partialName}%")
                        ->orWhere('person_1_first_name', 'like', $partialName.'%')
                        ->orWhere('person_1_last_name', 'like', $partialName.'%')
                        ->orWhereRaw('CONCAT_WS(" ", `person_1_first_name`, `person_1_last_name`) LIKE ?', $partialName.'%')
                )
                ->orWhereHas(
                    'businesses',
                    fn ($query) => $query
                        ->where('registered_business_name', 'like', "%{$partialName}%")
                        ->orWhere('business_legal_name', 'like', "%{$partialName}%")
                )
                ->orWhereHas(
                    'people',
                    fn ($query) => $query
                        ->where('first_name', 'like', $partialName.'%')
                        ->orWhere('last_name', 'like', $partialName.'%')
                        ->orWhereRaw("CONCAT_WS(' ', `first_name`, `last_name`) LIKE ?", $partialName.'%')
                )
        );
    }

    public function scopeCommercialLending(Builder $query): void
    {
        $query
            ->whereNotNull('type')
            ->where('type', ApplicationType::commercialLending());
    }

    public function scopeReferrals(Builder $query, User $user): void
    {
        $query
            ->whereNotNull('referred_by_id')
            ->where(function ($query) use ($user) {
                $query->whereHas('owner', fn ($query) => $query->active()->accessible($user))
                    ->orWhereHas('referredBy', fn ($query) => $query->active()->accessible($user));
            });
    }

    public function isReferral(): bool
    {
        return filled($this->referred_to_id) && filled($this->referred_by_id);
    }

    public function getCreatedAttribute()
    {
        return $this->attributes['created_at'];
    }

    public function getUpdatedAttribute()
    {
        return $this->attributes['updated_at'];
    }

    public function getChannel(): string
    {
        return match (getCurrentTenantSubDomain()) {
            'onlineloans' => 'OLOANS',
            'loanmarket', 'plan', 'choice', 'fast', 'byob' => 'LMAF',
            default => 'NODIFI',
        };
    }

    public function getPartition(): string
    {
        return match (getCurrentTenantSubDomain()) {
            'onlineloans' => 'Positive',
            default => 'Nodifi'
        };
    }

    public function getMostRecentFlowStatus()
    {
        $flowStatus = $this->flowstatuses;

        return $flowStatus->sortByDesc('created_at')->first();
    }

    public function getPrimaryPerson(): ?Person
    {
        if ($this->primaryApplicantType() === (string) ApplicantType::business()) {
            return $this->parts->first(fn ($part) => $part->isPeople() && $part->isBusinessPrimaryPerson())?->child;
        }

        return $this->primaryApplicant();
    }

    public function getActiveLenderSubmissionFromLender(Lender $lender): ?LenderSubmission
    {
        return $this->lenderSubmissions()->active()->with('lender')->firstWhere('lender_id', $lender->id);
    }

    public function getSalesforceReferralTypeAttribute(): string
    {
        if ($this->leads->whereIn('form', [
            Form::agilityReferral(),
            Form::tickNFlick(),
            Form::nodifiCx(),
            Form::afxTickFlick(),
            Form::myCrmTickFlick(),
            Form::introducerPortalTickFlick(),
            Form::unbounce(),
        ])->isNotEmpty()) {
            return 'Tick n Flick';
        }

        if ($this->hybrid_tnf == 1) {
            return 'Hybrid';
        }

        return 'Co-Pilot';
    }

    public function getCommittedTermsFromGroupSlug(string $termGroupSlug): ?Collection
    {
        return collect($this->commitments()->termsForGroup($termGroupSlug)->get())
            ->map(function ($term, $value) {
                return $term->terms?->pluck('slug');
            })
            ->flatten()
            ?: collect();
    }

    public function selectionLenderQuoteAlgorithm(): ?LenderQuoteAlgorithm
    {
        if (! $this->loan) {
            return null;
        }

        if ($this->shouldSubmitToActualLender()) {
            return $this->loan->actualLenderQuoteAlgorithm;
        }

        return $this->loan->selectedLenderQuoteAlgorithm;
    }

    public function shouldSubmitToActualLender(): bool
    {
        if (! ($this->target?->equals(ApplicationTarget::assister()) ?: false)) {
            return false;
        }

        return ! is_null($this->loan->actual_lender_quote_algorithm_slug);
    }

    /* This is to determine what field should we use according to the application target */
    public function targetField(): string
    {
        if ($this->target?->equals(ApplicationTarget::assister()) ?: false) {
            return 'actual';
        }

        return 'quoted';
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function creditOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'credit_officer_user_id');
    }

    public function userConnector(): BelongsTo
    {
        if ($this->target?->equals(ApplicationTarget::assister()) ?: false) {
            return $this->creditOfficer();
        }

        return $this->owner();
    }

    public function lixiId(): ?string
    {
        if (! ($lixiId = Str::of((string) $this->source_external_reference))->startsWith('Lixi-')) {
            return null;
        }

        return $lixiId->after('Lixi-')->before(' ')->toString();
    }

    public function myCrmExternalReference(): ?string
    {
        if (! $this->lixiId()) {
            return null;
        }

        return Str::of((string) $this->source_external_reference)->between('(', ')')->toString();
    }

    public function securityType(): ?string
    {
        if ($this->purchases->first()?->kind_id == Kinds\Purchase::motorVehicle()->value) {
            return Kinds\Purchase::motorVehicle()->label;
        }

        return $this->purchases->first()?->kind?->parent?->name;
    }

    public function ownerNotificationEmail(): array
    {
        return [$this->owner?->email];
    }

    public function getActiveAssisterSubmission(): ?AssisterSubmission
    {
        return $this->assisterSubmissions()->active()->first();
    }

    public function getActiveLenderSubmission(): ?LenderSubmission
    {
        return $this->lenderSubmissions()->active()->first();
    }

    public function accessibleToUser(User|string $user): bool
    {
        $id = $user instanceof User ? $user->id : $user;

        return $this->users->pluck('id')->contains($id);
    }

    public function isNonBorrowingSpouse(): bool
    {
        return ApplicationType::tryFrom($this->calculation->application_type)?->equals(ApplicationType::consumerIndividualNonBorrowingSpouse()) ?: false;
    }

    public function isCommercialIndividual(): bool
    {
        return in_array($this->type ?: $this->calculation?->application_type, [
            ApplicationType::commercialSoleTrader(),
            ApplicationType::commercialPAYGChattelMortgage(),
        ]);
    }

    public function isNotCommercialIndividual(): bool
    {
        return ! $this->isCommercialIndividual();
    }

    public function isCoPilotReferredBy(User $user): bool
    {
        return $this->isReferredBy($user)
            && $this->isCoPilot();
    }

    public function isCoPilot(): bool
    {
        return $this->referral_type === ReferralType::CoPilot
            && filled($this->referred_to_id)
            && filled($this->referred_by_id);
    }

    public function isReferredBy(User $user): bool
    {
        return filled($referrer = $this->referredBy)
            && ($referrer->is($user)
                || $user->groups->contains('id', $referrer->default_group_id));
    }

    public function hasCreditOfficer(User $user): bool
    {
        return filled($creditOfficer = $this->creditOfficer)
            && $creditOfficer->is($user);
    }

    public function findPersonByCustomerUser(User $user): ?Person
    {
        if (! $user->isCustomerPortalUser() || ! $user->active) {
            return null;
        }

        /** @var \App\Models\Application\Person|null */
        return $this->users
            ->firstWhere('id', $user->id)
            ?->getRelationValue('pivot')
            ?->person;
    }

    public function isLocked(): bool
    {
        return (bool) $this->locked;
    }

    public function hasTickFlick(): bool
    {
        return $this->leads()->where(
            fn ($lead) => $lead->where('form', Form::tickNFlick())
                ->orWhere('form', Form::afxTickFlick())
                ->orWhere('form', Form::myCrmTickFlick())
        )->exists();
    }

    public function requiresBid(): bool
    {
        return $this->isConsumer() && ((bool) $this->loan_writer?->userSetting?->bid);
    }

    public function requiresCpdd(): bool
    {
        return $this->isConsumer() && ! ((bool) $this->loan_writer?->userSetting?->bid);
    }

    public function lixiPayload(): string
    {
        return rescue(
            fn () => Cache::rememberForever("lixi:{$this->guid}:{$this->lixiId()}", fn () => Crypt::decryptString(Storage::get("lixi-request-{$this->lixiId()}"))),
            ''
        );
    }

    public function relatedPeople(): HasMany
    {
        return $this->people()->has('parentParts');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\CommercialEnquiry, $this>
     */
    public function commercialEnquiry(): HasOne
    {
        return $this->hasOne(CommercialEnquiry::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\CreditPaper, $this>
     */
    public function creditPapers(): HasMany
    {
        return $this->hasMany(CreditPaper::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Calculator, $this>
     */
    public function calculators(): HasMany
    {
        return $this->hasMany(Calculator::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\ApplicationQuote, $this>
     */
    public function applicationQuotes(): HasMany
    {
        return $this->hasMany(ApplicationQuote::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\ReferralHub, $this>
     */
    public function referredTo(): BelongsTo
    {
        return $this->belongsTo(ReferralHub::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function referredBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function referredBySupport(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Insight, $this>
     */
    public function insights(): HasMany
    {
        return $this->hasMany(Insight::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Crm\RelatedContact, $this>
     */
    public function relatedContacts(): HasMany
    {
        return $this->hasMany(RelatedContact::class);
    }

    public function isClosed(): bool
    {
        return $this->status?->isClosedWon() || $this->status?->isClosedLost();
    }

    public function shouldUpdateNodifiCrm(): bool
    {
        return $this->group?->usesNodifiCrm() ?? false;
    }

    public function toggleLocked(): self
    {
        $this->update([
            'locked' => ! $this->isLocked(),
        ]);

        return $this;
    }

    public function toggleFactFindAccess(): self
    {
        $this->update([
            'fact_find_locked' => ! $this->fact_find_locked,
        ]);

        return $this;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Note, $this>
     */
    public function brokerNotes(): MorphMany
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Todo, $this>
     */
    public function todos(): HasMany
    {
        return $this->hasMany(Todo::class);
    }

    public function actualPartnerSplit(): Attribute
    {
        return Attribute::make(
            get: fn () => filled($this->loan) ? SplitCalculator::fromLoan($this->loan)->toFloat() : 0.00,
            set: function ($value) {
                if (filled($this->loan)) {
                    $this->loan->update(['actual_partner_split' => $value]);
                }

                return [];
            },
        );
    }

    /**
     * @throws \App\Exceptions\ApplicationException
     */
    public function groupOrFail(): Group
    {
        return filled($this->group)
            ? $this->group
            : throw ApplicationException::hasNoGroup($this);
    }

    /**
     * @throws \App\Exceptions\ApplicationException
     */
    public function loanOrFail(): Loan
    {
        return filled($this->loan)
            ? $this->loan
            : throw ApplicationException::hasNoLoan($this);
    }

    /**
     * @throws \App\Exceptions\ApplicationException
     */
    public function leadOrFail(): Lead
    {
        return filled($this->lead)
            ? $this->lead
            : throw ApplicationException::hasNoLead($this);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<bool, never>
     */
    protected function isArchived(): Attribute
    {
        return Attribute::get(fn () => filled($this->archived_at));
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn ($name) => $name ?: $this->applicationName(),
            set: fn ($name) => $name,
        );
    }

    protected function displayName(): Attribute
    {
        return Attribute::get(fn () => $this->name ?: sprintf('Application %s', $this->id));
    }

    protected function displayDescription(): Attribute
    {
        return Attribute::get(function () {
            if ($this->description) {
                return $this->description;
            }

            $loanDetails = LoanDetails::fromApplication($this);

            $amount = $loanDetails->amountRequired()->isPositive()
                ? $loanDetails->amountRequired()->toDollars(allowWholeNumber: true)
                : null;

            $description = match ($loanDetails->productType) {
                ProductType::BusinessFunding => 'Working Capital',
                default => $this->loan?->description,
            };

            return trim(implode(' ', array_filter([$amount, $description])));
        });
    }

    protected function filePath(): Attribute
    {
        return Attribute::make(
            get: fn () => "files/{$this->guid}"
        );
    }

    protected function applicationFormType(): Attribute
    {
        return Attribute::get(
            function () {
                if ($this->type === ApplicationType::commercialLending()) {
                    return ApplicationFormType::Commercial;
                }

                return match ($this->applicant_type) {
                    ApplicantType::person() => ApplicationFormType::Individual,
                    ApplicantType::business() => ApplicationFormType::Business,
                    default => null,
                };
            }
        );
    }

    protected function associatedReferralHubAgreement(): Attribute
    {
        return new Attribute(
            get: fn () => filled($this->referredTo) && filled($this->referredBy?->defaultGroup) && filled($this->created_at)
                ? ReferralHubAgreement::forHubAndGroup($this->referredTo, $this->referredBy->defaultGroup)
                    ->activeWhen($this->created_at)
                    ->first()
                : null
        );
    }

    protected function factFindApplicants(): Attribute
    {
        return Attribute::get(
            fn () => $this->users
                ->map(fn ($user) => $user->getRelationValue('pivot')?->person)
                ->filter()
                ->values()
        );
    }

    protected function lender(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): LenderApplication => LenderApplication::fromLenderField($attributes),
            set: fn (LenderApplication|array|null $value) => [
                'lender' => $value ? json_encode((array) $value) : $value,
            ]
        );
    }

    protected function referralType(): Attribute
    {
        return Attribute::make(
            get: fn () => ReferralType::from($this->getSalesforceReferralTypeAttribute())
        );
    }

    protected function type(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => ApplicationType::tryFromNull($this->applicationType() ?: $value),
            set: fn ($value) => ApplicationType::tryFromNull((string) $value)?->value,
        );
    }

    protected function smsSender(): Attribute
    {
        return new Attribute(
            get: fn () => ($this->creditOfficer ? 'LMG AF' : $this->group?->sms_from_name) ?? 'Broker'
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\App\User|null, never>
     */
    protected function loanWriter(): Attribute
    {
        return new Attribute(
            get: fn () => $this->creditOfficer ?: $this->owner
        );
    }

    protected function actualEarlyPayoutDate(): Attribute
    {
        return new Attribute(
            get: fn ($actualEarlyPayoutDate) => filled($actualEarlyPayoutDate)
                ? Date::parse($actualEarlyPayoutDate)
                : $this->settlement_date?->addMonths($this->loan?->actual_term_months ?: LoanTerm::TERM_60_MONTHS->value)->setTime(0, 0)
        );
    }

    protected function bidStatus(): Attribute
    {
        return Attribute::get(function () {
            $people = $this->peopleOnPartTree();

            return match (true) {
                ! $this->requiresBid() => null,
                $people->isNotEmpty() && $people
                    ->reject(
                        fn ($person) => $person
                            ->commitments
                            ->filter->hasTerm(TermSlug::BidDocumentManuallySigned)
                            ->isNotEmpty()
                    )
                    ->isEmpty() => IndividualDetailsStatus::ManuallySigned,
                $this->bid?->isVoid() => IndividualDetailsStatus::Void,
                $this->bid?->isSigned() => IndividualDetailsStatus::Signed,
                $this->bid?->isSent() => IndividualDetailsStatus::Sent,
                default => IndividualDetailsStatus::NotSent,
            };
        });
    }

    protected function cpdStatus(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                $this->requiresBid() => null,
                filled($this->creditProposalDisclosure) => IndividualDetailsStatus::Sent,
                $this
                    ->creditProposalDisclosures
                    ->sortByDesc->created_at
                    ->first()
                    ?->isVoid() => IndividualDetailsStatus::Void,
                default => IndividualDetailsStatus::NotSent,
            },
        );
    }

    protected function purchaseDepositTradeInAmount(): Attribute
    {
        return new Attribute(
            get: fn () => Money::make($this->purchases->sum->cash_deposit)
                ->add(Money::make($this->purchases->sum->trade_in_amount))
        );
    }

    protected function purchasePaymentPayoutAmount(): Attribute
    {
        return new Attribute(
            get: fn () => Money::make($this->purchases->sum->purchase_price)
                ->add(Money::make($this->purchases->sum->payout_amount))
        );
    }

    protected function purchasePrice(): Attribute
    {
        return Attribute::get(
            fn () => Money::make($this->purchases->sum->purchase_price ?: $this->loan?->sum_purchase_price)
        );
    }

    protected function purchaseDeposit(): Attribute
    {
        return Attribute::get(
            fn () => Money::make($this->purchases->sum->cash_deposit)
        );
    }

    protected function purchaseTradeInAmount(): Attribute
    {
        return Attribute::get(
            fn () => Money::make($this->purchases->sum->trade_in_amount)
        );
    }

    protected function purchasePayoutAmount(): Attribute
    {
        return Attribute::get(
            fn () => Money::make($this->purchases->sum->payout_amount)
        );
    }

    protected function financedPoliciesAmount(): Attribute
    {
        return Attribute::get(
            fn () => Money::make($this->policies->filter->is_financed->sum->purchase_price)
        );
    }

    protected function upfrontPoliciesAmount(): Attribute
    {
        return Attribute::get(
            fn () => Money::make($this->policies->reject->is_financed->sum->purchase_price)
        );
    }

    protected function applicantType(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                filled($this->primaryApplicant()),
                $this->type?->isConsumerIndividual(),
                $this->type?->isConsumerIndividualNonBorrowingSpouse(),
                $this->type?->isConsumerJoint(),
                $this->type?->isCommercialPAYGChattelMortgage(),
                $this->type?->isCommercialSoleTrader() => ApplicantType::person(),
                filled($this->primaryBusiness()),
                $this->type?->isCommercialCompany(),
                $this->type?->isCommercialPartnership(),
                $this->type?->isCommercialTrustCompanyTrustee(),
                $this->type?->isCommercialTrustIndividualTrustee(),
                $this->type?->isCommercialLending() => ApplicantType::business(),
                default => ApplicantType::tryFromNull($this->primaryApplicantType()),
            }
        );
    }

    protected function normalisedExternalReference(): Attribute
    {
        return Attribute::get(
            fn () => Str::of((string) $this->source_external_reference)
                ->after('Lixi-')
                ->after(' ')
                ->between('(', ')')
                ->value() ?: null
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string|null, string|null>
     */
    protected function approvalConditions(): Attribute
    {
        return Attribute::make(
            get: fn () => filled($this->approval_condition) ? Str::squish(Purifier::clean($this->approval_condition)) : null,
            set: fn (?string $value) => [
                'approval_condition' => filled($value) ? Str::squish(Purifier::clean($value)) : null,
            ],
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string|null, string|null>
     */
    protected function settlementConditions(): Attribute
    {
        return Attribute::make(
            get: fn () => filled($this->settlement_docs_req) ? Str::squish(Purifier::clean($this->settlement_docs_req)) : null,
            set: fn (?string $value) => [
                'settlement_docs_req' => filled($value) ? Str::squish(Purifier::clean($value)) : null,
            ],
        );
    }

    private function formatMember($type, $attributes)
    {
        return [
            'id' => $attributes->id,
            'type' => $type,
            'attributes' => $attributes,
        ];
    }
}
