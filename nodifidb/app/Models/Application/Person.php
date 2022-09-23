<?php

namespace App\Models\Application;

use App\Models\Concerns\CastsEnums;
use App\Nodifi\Enum\Values\MaritalStatus;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use CastsEnums;

    protected $fillable = [
        'kind_id',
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
        'drivers_licence_number',
        'drivers_licence_state',
        'drivers_licence_card_number',
        'drivers_licence_expiry',
        'passport_number',
        'passport_expiry',
        'gender',
        'credit_status',
        'visa',
        'comprehensive_credit_score',
        'lender_plenti_residency',
        'lender_society_one_visa_status',
        'position_on_card',
        'lender_plenti_forsee_repayment',
    ];

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'bigInteger';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                                    => 'integer',
        'kind_id'                               => 'string',
        'first_name'                            => 'string',
        'middle_name'                           => 'string',
        'last_name'                             => 'string',
        'date_of_birth'                         => 'datetime:Y-m-d',
        'marital_status'                        => 'string',
        'number_of_dependants'                  => 'integer',
        'age_of_dependants'                     => 'string',
        'mobile_phone'                          => 'string',
        'other_phone'                           => 'string',
        'email'                                 => 'string',
        'primary_country_of_citizenship'        => 'string',
        'secondary_country_of_citizenship'      => 'string',
        'visa_expiry_date'                      => 'datetime:Y-m-d',
        'previous_bankrupt'                     => 'string',
        'bankruptcy_status'                     => 'string',
        'bankruptcy_declared_date'              => 'datetime:Y-m-d',
        'bankruptcy_discharge_date'             => 'datetime:Y-m-d',
        'medicare_number'                       => 'string',
        'drivers_licence_number'                => 'string',
        'drivers_licence_state'                 => 'string',
        'drivers_licence_card_number'           => 'string',
        'drivers_licence_expiry'                => 'datetime:Y-m-d',
        'passport_number'                       => 'string',
        'passport_expiry'                       => 'datetime:Y-m-d',
        'gender'                                => 'string',
        'credit_status'                         => 'string',
        'comprehensive_credit_score'            => 'integer',
        'comprehensive_credit_score_source'     => 'string',
        'visa'                                  => 'string',
        'lender_plenti_residency'               => 'string',
        'lender_society_one_visa_status'        => 'string',
        'created_at'                            => 'datetime',
        'updated_at'                            => 'datetime',
        'position_on_card'                      => 'integer',
        'lender_plenti_forsee_repayment'        => 'integer',
    ];

    // default `type`
    public $type = 'people';
    // base `route`
    public $baseRoute = 'people';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'people_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application'      => null,
            'incomes'          => null,
            'assets'           => null,
            'liabilities'      => null,
            'expenses'         => null,
            'occupancies'      => null,
            'validations'      => null,
            // ! [FLEX1-569]
            // 'parentBusinesses' => 'parent-businesses',
            // 'parentLoans'      => 'parent-loans',
            'kind'             => null,
            'parentParts'      => 'parent-parts',
            'commitments'      => null,
            'flowStatuses'     => 'flow-statuses',
        ];
    }

    /**
     * @param  \App\Nodifi\Enum\Values\MaritalStatus|string|null  $status
     *
     * @throws \BadMethodCallException
     */
    public function setMaritalStatusAttribute($status)
    {
        $this->attributes['marital_status'] = $this->setEnum(MaritalStatus::class, $status);
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getMaritalStatusAttribute(): ?MaritalStatus
    {
        return $this->getEnum(MaritalStatus::class, data_get($this->attributes, 'marital_status'));
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Return application this person belongs to.
     */
    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    /**
     * Return incomes attached.
     */
    public function incomes()
    {
        return $this->morphToMany('\App\Models\Application\Income', 'incomeable');
//            ->withPivot('start_date', 'end_date', 'situation'); TODO: Notifi Dave that `situation` field does not exist in `incomeables` table
    }

    /**
     * Return assets attached.
     */
    public function assets()
    {
        return $this->morphToMany('\App\Models\Application\Asset', 'assetable');
    }

    /**
     * Return liabilities attached.
     */
    public function liabilities()
    {
        return $this->morphToMany('\App\Models\Application\Liability', 'liabilityable');
    }

    /**
     * Return expenses attached.
     */
    public function expenses()
    {
        return $this->morphToMany('\App\Models\Application\Expense', 'expenseable');
    }

    /**
     * Return occupancies attached.
     */
    public function occupancies()
    {
        return $this->hasMany('\App\Models\Application\Occupancy');
    }

    /**
     * Return validations attached.
     */
    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    /**
     * Return businesses attached as parents to this person.
     */
    // ! [FLEX1-569]
    // public function parentBusinesses()
    // {
    //     return $this->morphedByMany('\App\Models\Application\Business', 'personable')
    //         ->withPivot('role_id');
    // }

    /**
     * Return loans attached as parents to this person.
     */
    // ! [FLEX1-569]
    // public function parentLoans()
    // {
    //     return $this->morphedByMany('\App\Models\Application\Loan', 'personable')
    //         ->withPivot('role_id');
    // }

    /**
     * Return kind attached.
     */
    public function kind()
    {
        return $this->belongsTo('\App\Models\Application\Kind');
    }

    public function parentParts()
    {
        return $this->morphMany('App\Models\Application\Part', 'child_partable');
    }

    public function commitments()
    {
        return $this->morphToMany('\App\Models\Application\Commitment', 'commitmentable');
    }

    public function flowStatuses()
    {
        return $this->morphMany('\App\Models\Flex\FlowStatus', 'entity');
    }

    public static function foreignKeyName()
    {
        return Person::FOREIGN_KEY_NAME;
    }

    public function isPrimaryApplicant()
    {
        $part = $this->parentParts->firstWhere('priority', 1); // added where clause to look for priority 1
        if (! $part) { // added checking if part is existing
            return false;
        }

        return $part->kind->name == 'Applicant' && $part->priority == 1;
    }

    public function isNonPrimaryApplicant()
    {
        $parts = $this->parentParts()->get();
        foreach ($parts as $part) {
            if ($part->kind->name == 'Applicant' && $part->priority != 1) {
                return true;
            }
        }

        return false;
    }

    public function isNonBorrower()
    {
        $part = $this->parentParts()->first();
        if (! $part) { // added checking if part is existing
            return false;
        }
        $kind = $part->kind()->first();

        return $kind->name == 'Non-Borrowing Spouse';
    }

    public function scopePrimaryApplicant($query)
    {
        $query->whereHas('parentParts', function ($query) {
            $query
                ->whereHas('kind', fn ($q) => $q->where('name', 'Applicant'))
                ->where('priority', 1);
        });
    }

    public function name()
    {
        $name = trim("$this->first_name $this->last_name");

        return strlen($name) ? $name : null;
    }
}
