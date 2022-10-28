<?php

namespace App\Models\Application;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Concerns\CastsEnums;
use App\Models\Flex\Step;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\Form;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Application extends Model
{
    use CastsEnums;

    protected $fillable = [
        'guid',
        'meta_data',
        'archived_at',
        'tnf',
        'hybrid_tnf',
        'edited',
        'locked',
        'status',
        'stage',
        'credit_officer_name',
        'settlement_date',
        'approval_date',
        'closed_date',
        'approval_condition',
        'settlement_docs_req',
        'source_external_reference',
        'settlement_officer_name',
        'submitted_to_assister_date',
        'submitted_to_lender_date',
    ];

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'bigInteger';

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            // Only generate a guid if one has not already been set
            $model->guid = blank($model->guid) ? (string) Str::uuid() : $model->guid;
            $model->status = ApplicationStatus::draft();
            $model->stage = ApplicationStage::active();
        });
    }

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                        => 'integer',
        'guid'                      => 'string',
        'group_id'                  => 'integer',
        'owner_user_id'             => 'integer',
        'clone'                     => 'integer',
        'source_application_id'     => 'integer',
        'meta_data'                 => 'string',
        'tnf'                       => 'integer',
        'hybrid_tnf'                => 'integer',
        'target'                    => 'string',
        'source_external_reference' => 'string',
        'edited'                    => 'integer',
        'locked'                    => 'integer',
        'status'                    => 'string',
        'stage'                     => 'string',
        'credit_officer_name'       => 'string',
        'settlement_officer_name'   => 'string',
        'settlement_date'           => 'date:Y-m-d',
        'approval_date'             => 'date:Y-m-d',
        'closed_date'               => 'date:Y-m-d',
        'approval_condition'        => 'string',
        'settlement_docs_req'       => 'string',
        'submitted_to_assister_date'=> 'date:Y-m-d',
        'submitted_to_lender_date'  => 'date:Y-m-d',
        'created_at'                => 'datetime',
        'updated_at'                => 'datetime',
        'archived_at'               => 'datetime',
    ];

    // default `type`
    const TYPE = 'applications';
    // base `route`
    public $baseRoute = 'applications';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'application_id';

    const EVENTS = [
        'created'   => 'applications.created',
        'updated'   => 'applications.updated',
        'invite'    => 'run.invite',
        'clone'     => 'run.clone',
        'template'  => 'run.template',
        'convert'   => 'run.convert',
        'submitted' => 'applications.submitted',
        'adopted'   => 'applications.adopted',
    ];

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'owner'        => null,
            'users'          => null,
            'loan'           => null,
            'box'            => null,
            'purchases'      => null,
            'addresses'      => null,
            'occupancies'    => null,
            'people'         => null,
            'businesses'     => null,
            'references'     => null,
            'assets'         => null,
            'liabilities'    => null,
            'incomes'        => null,
            'expenses'       => null,
            'validations'    => null,
            'group'          => null,
            'flowStatuses'   => 'flow-statuses',
            'stepStatuses'   => 'step-statuses',
            'parts'          => null,
            'sub'            => null,
            'bid'            => null,
            'bidLenders'     => 'bid-lenders',
            'leads'          => null,
            'calculation'    => null,
            'quote'          => null,
            'mappingResults' => 'mapping-results',
            'fileNotes'      => 'file-notes',
            'eventLogs'      => 'event-logs',
            'commitments'    => null,
            'assisterSubmissions' => 'assister-submissions',
            'lenderSubmissions' => 'lender-submissions',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Set the application's meta data.
     *
     * @param  string  $value
     * @return void
     */
    public function setMetaDataAttribute($value)
    {
        $this->attributes['meta_data'] = json_encode(json_encode($value));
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
     * Return user attached.
     */
    public function owner()
    {
        return $this->belongsTo('\App\User', 'owner_user_id', 'id');
    }

    public function users()
    {
        return $this->belongsToMany('\App\User', 'application_user');
    }

    /**
     * Return loan attached.
     */
    public function loan()
    {
        return $this->hasOne('\App\Models\Application\Loan');
    }

    /**
     * Return box attached.
     */
    public function box()
    {
        return $this->hasOne('\App\Models\Application\Box');
    }

    /**
     * Return purchases attached.
     */
    public function purchases()
    {
        return $this->hasMany('\App\Models\Application\Purchase');
    }

    /**
     * Return addresses attached.
     */
    public function addresses()
    {
        return $this->hasMany('\App\Models\Application\Address');
    }

    /**
     * Return occupancies attached.
     */
    public function occupancies()
    {
        return $this->hasMany('\App\Models\Application\Occupancy');
    }

    /**
     * Return people attached.
     */
    public function people()
    {
        return $this->hasMany('\App\Models\Application\Person');
    }

    /**
     * Return businesses attached.
     */
    public function businesses()
    {
        return $this->hasMany('\App\Models\Application\Business');
    }

    /**
     * Return occupancies attached.
     */
    public function references()
    {
        return $this->hasMany('\App\Models\Application\Reference');
    }

    /**
     * Return assets attached.
     */
    public function assets()
    {
        return $this->hasMany('\App\Models\Application\Asset');
    }

    /**
     * Return liabilities attached.
     */
    public function liabilities()
    {
        return $this->hasMany('\App\Models\Application\Liability');
    }

    /**
     * Return incomes attached.
     */
    public function incomes()
    {
        return $this->hasMany('\App\Models\Application\Income');
    }

    /**
     * Return expenses attached.
     */
    public function expenses()
    {
        return $this->hasMany('\App\Models\Application\Expense');
    }

    /**
     * Return validations attached.
     */
    public function validations()
    {
        return $this->hasMany('\App\Models\Application\Validation');
    }

    /*
     *  groups
     * */

    public function group()
    {
        return $this->belongsTo('\App\Models\Application\Group');
    }

    public function flowStatuses()
    {
        return $this->hasMany('App\Models\Flex\FlowStatus');
    }

    public function stepStatuses()
    {
        return $this->hasManyThrough('App\Models\Flex\StepStatus', 'App\Models\Flex\FlowStatus');
    }

    public function parts()
    {
        return $this->hasMany('App\Models\Application\Part');
    }

    public function eventLogs()
    {
        return $this->hasMany('\App\Models\Application\EventLog');
    }

    public function sub()
    {
        return $this->hasOne('\App\Models\Application\Sub');
    }

    public function bid()
    {
        return $this->hasOne('\App\Models\Application\Bid');
    }

    public function bidLenders()
    {
        return $this->hasManyThrough('\App\Models\Application\BidLender', 'App\Models\Application\Bid');
    }

    public function leads()
    {
        return $this->hasMany('App\Models\Application\Lead');
    }

    public function calculation()
    {
        return $this->hasOne('\App\Models\Application\Calculation');
    }

    public function quote()
    {
        return $this->morphOne(Quote::class, 'quoteable');
    }

    public function mappingResults()
    {
        return $this->hasMany('\App\Models\Application\MappingResult');
    }

    public function fileNotes()
    {
        return $this->hasMany('\App\Models\Application\FileNote');
    }

    public function commitments()
    {
        return $this->hasMany('\App\Models\Application\Commitment');
    }

    public function assisterSubmissions()
    {
        return $this->hasMany('\App\Models\Application\AssisterSubmission');
    }

    public function lenderSubmissions()
    {
        return $this->hasMany('\App\Models\Application\LenderSubmission');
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
    public function members($filter = null) : Collection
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

    public static function foreignKeyName()
    {
        return Application::FOREIGN_KEY_NAME;
    }

    private function formatMember($type, $attributes)
    {
        return [
                'id' => $attributes->id,
                'type' => $type,
                'attributes' => $attributes,
                ];
    }

    // gets the primary application (person) through a person's priority in part

    public function primaryApplicant()
    {
        $people = $this->people()->with('parentParts.kind')->get();

        $primaryApplicant = null;
        foreach ($people as $person) {
            if ($person->isPrimaryApplicant()) {
                $primaryApplicant = $person;
                break;
            }
        }

        return $primaryApplicant;
    }

    // the same as the primary applicant, instead of a person, the business is the primary applicant

    public function primaryBusiness()
    {
        $businesses = $this->businesses()->get();

        $primaryBusiness = null;
        foreach ($businesses as $business) {
            if ($business->isPrimaryBusiness()) {
                $primaryBusiness = $business;
                break;
            }
        }

        return $primaryBusiness;
    }

    public function primaryApplicantId()
    {
        return ! is_null($this->primaryApplicant()) ? $this->primaryApplicant()->id : (! is_null($this->primaryBusiness()) ? $this->primaryBusiness()->id : null);
    }

    public function applicationType()
    {
        if ($this->isConsumer()) {
            return $this->consumerAppType();
        } elseif ($this->isCommercial()) {
            return $this->commercialAppType();
        }
    }

    public function isCommercial()
    {
        // ! will return false if no loan is present
        return ($this->loan->finance_for_business_purposes ?? 'No') === 'Yes';
    }

    public function isConsumer()
    {
        return ! $this->isCommercial();
    }

    public function consumerAppType()
    {
        $personApplicantCount = 0;
        $nonBorrowingSpouseCount = 0;

        if ($this->people()->exists()) {
            foreach ($this->people()->get() as $person) {
                if ($person->parentParts()->exists() && $person->parentParts()->first()->kind()->exists()) {
                    if ($person->parentParts()->first()->kind->id == '3-2') {
                        $personApplicantCount++;
                    }

                    if ($person->parentParts()->first()->kind->id == '3-6') {
                        $nonBorrowingSpouseCount++;
                    }
                }
            }

            if ($personApplicantCount === 1 && $nonBorrowingSpouseCount === 1) {
                return 'Consumer - Individual - Non Borrowing Spouse';
            } elseif ($personApplicantCount > 1) {
                return 'Consumer - Joint';
            } elseif ($personApplicantCount === 1) {
                return 'Consumer - Individual';
            }
        }
        // ! is consumer but no applicant
    }

    public function commercialAppType()
    {
        if ($this->loan()->exists() && $this->loan()->first()->kind()->exists()) {
            switch ($this->loan()->first()->kind->id) {
                // is commercial loan
                case '2-2': return 'Commercial - Company';
                            break;
                case '2-3': return 'Commercial - Partnership';
                            break;
                // is trust loan
                case '2-4':  $trustee = $this->primaryBusiness()->childParts()->first()->child()->first();
                            if ($trustee->kind->id == '4-2') {
                                // trustee is individual
                                return 'Commercial - Trust - Individual Trustee';
                            } elseif ($trustee->kind->id == '5-2') {
                                // trustee is business
                                return 'Commercial - Trust - Company Trustee';
                            }
                            break;
                // is individual loan
                case '2-5': return 'Commercial - PAYG Chattel Mortgage';
                            break;
                case '2-6': return 'Commercial - Sole Trader';
                            break;
            }
        } else {
            // ! is commercial but no loan or kind in loan present
            return;
        }
    }

    public function primaryApplicantType()
    {
        return ! is_null($this->primaryApplicant()) ? ($this->primaryApplicant() instanceof \App\Models\Application\Person ? 'people' : 'businesses') :
                (! is_null($this->primaryBusiness()) ? 'businesses' : null);
    }

    public function getNonBorrower(): ?Person
    {
        return $this->people->first->isNonBorrower();
    }

    public function applicationName()
    {
        if ($this->primaryApplicantType() == 'people') {
            $name = $this->primaryApplicant()->name();

            // non-primary applicants and non-borrowing-spouses are only appended if primary applicant is found

            if ($name) {
                $people = $this->people()->with('parentParts')->get();
                foreach ($people as $person) {
                    if (($person->isNonPrimaryApplicant() || $person->isNonBorrower()) && $person->name()) {
                        $name .= ' and '.$person->name();
                    }
                }
            }

            return strlen($name) ? $name : null;
        }

        return optional($this->primaryBusiness())->name();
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
            }
        }

        switch ($this->loan->loan_type) {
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

    public function accessible($action, User $user = null)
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
            if ($this->isGuest() && Resources::hasBasePermissions($action, $resource, 'guest')) {
                return true;
            }
        }

        return false;
    }

    /*
     * FE REQUEST QUERY
     - filter[]=[archived-at=null;sub.sf-lead=null;loan!=null;users.active=1]
     */
    public function scopeDrafts($query)
    {
        $noSfLead = function ($query) {
            $query->whereNull('sf_lead');
        };

        $activeUsers = function ($query) {
            $query->where('active', 1);
        };

        return $query->whereNull('archived_at')->has('loan')->whereHas('sub', $noSfLead)->whereHas('users', $activeUsers);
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
            Resources::hasBasePermissions('read', 'applications', 'guest')) {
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

    public function getCreatedAttribute()
    {
        return $this->attributes['created_at'];
    }

    public function getUpdatedAttribute()
    {
        return $this->attributes['updated_at'];
    }

    public function getChannel()
    {
        $domain = tenant()->domains;
        $tenant = explode('.', array_pop($domain))[0];

        switch ($tenant) {
            case 'onlineloans':
                return 'OLOANS';
                break;
            case 'loanmarket':
            case 'plan':
            case 'choice':
            case 'fast':
                return 'LMAF';
                break;
            default:
                return 'NODIFI';
                break;
        }
    }

    public function getPartition()
    {
        $domain = tenant()->domains;
        $tenant = explode('.', array_pop($domain))[0];

        switch ($tenant) {
            case 'onlineloans':
                return 'Positive';
                break;
            default:
                return 'Nodifi';
                break;
        }
    }

    public function getMostRecentFlowStatus()
    {
        $flowStatus = $this->flowstatuses;

        return $flowStatus->sortByDesc('created_at')->first();
    }

    public function getPrimaryPerson()
    {
        if ($this->primaryApplicantType() != 'businesses') {
            $resource = $this->primaryApplicant();
        } else {

            // if Commercial, get related people record (Director)
            $childPartPeople = $this->parts()->where('child_partable_type', 'people')
                ->whereIn('kind_id', ['3-4', '3-7'])
                ->whereNotNull('child_partable_id')
                ->first();

            if (! empty($childPartPeople)) {
                $resource = $this->people()
                    ->where('id', $childPartPeople->child_partable_id)
                    ->first();
            } else {
                $resource = null;
            }
        }

        return $resource;
    }

    public function getActiveLenderSubmissionFromLenderSlug(string $lenderSlug): ?LenderSubmission
    {
        return $this->lenderSubmissions()->active()
            ->join('lender_quote_algorithms as lqa', 'lqa.lender_id', '=', 'lender_submissions.lender_id')
            ->where('lqa.slug', $lenderSlug)
            ->select('lender_submissions.*')
            ->with('lender')
            ->first();
    }

    public function getSalesforceReferralTypeAttribute(): string
    {
        if ($this->leads()->form(Form::tickNFlick())->exists()) {
            return 'Tick n Flick';
        }

        if ($this->hybrid_tnf == 1) {
            return 'Hybrid';
        }

        return 'Co-Pilot';
    }

    public function getCommittedTermsFromGroupSlug(string $termGroupSlug): ?Collection
    {
        return $this->commitments()->termsForGroup($termGroupSlug)
                    ->terms->pluck('slug');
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
        if (! (optional($this->target)->isAssister() ?: false)) {
            return false;
        }

        return ! is_null($this->loan->actual_lender_quote_algorithm_slug);
    }
}
