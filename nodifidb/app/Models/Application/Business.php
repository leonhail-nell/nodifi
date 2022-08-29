<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = [
        'kind_id',
        'business_legal_name',
        'abn_number',
        'acn_number',
        'business_phone_number',
        'registered_business_name',
        'nature_of_business',
        'date_registered_abn',
        'date_registered_gst',
        'gst_registered',
        'deposit_available',
        'last_tax_return_available',
        'cash_flow_forecast_available',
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
        'id'                                => 'integer',
        'kind_id'                           => 'string',
        'business_legal_name'               => 'string',
        'abn_number'                        => 'string',
        'acn_number'                        => 'string',
        'business_phone_number'             => 'string',
        'registered_business_name'          => 'string',
        'nature_of_business'                => 'string',
        'date_registered_abn'               => 'datetime:Y-m-d',
        'date_registered_gst'               => 'datetime:Y-m-d',
        'gst_registered'                    => 'string',
        'deposit_available'                 => 'string',
        'last_tax_return_available'         => 'string',
        'cash_flow_forecast_available'      => 'string',
        'created_at'                        => 'datetime',
        'updated_at'                        => 'datetime',
    ];

    // default `type`
    public $type = 'businesses';
    // base `route`
    public $baseRoute = 'businesses';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'business_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application'       => null,
            'kind'              => null,
            'addresses'         => null,
            'incomes'           => null,
            'assets'            => null,
            'liabilities'       => null,
            'expenses'          => null,
            // ! [FLEX1-569]
            // 'people'            => null,
            // 'businesses'        => null,
            // 'parentBusinesses'  => 'parent-businesses',
            // 'parentLoans'       => 'parent-loans',
            'parentParts'       => 'parent-parts',
            'childParts'        => 'child-parts',
            'validations'       => null,
            'commitments'       => null,
            'flowStatuses'      => 'flow-statuses'
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Return application this business belongs to.
     */
    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    /**
     * Return kind this business belongs to.
     */
    public function kind()
    {
        return $this->belongsTo('\App\Models\Application\Kind');
    }

    /**
     * Return addresses attached.
     */
    public function addresses()
    {
        return $this->morphToMany('\App\Models\Application\Address', 'addressable');
//            ->withPivot('start_date', 'end_date', 'residential_situation_pvid'); TODO: Notifi Dave that this column fields does not exist in `addressables` table
    }

    /**
     * Return incomes attached.
     */
    public function incomes()
    {
        return $this->morphToMany('\App\Models\Application\Income', 'incomeable');
//            ->withPivot('start_date', 'end_date', 'situation_pvid'); TODO: Notifi Dave that `situation_pvid` field does not exist in `incomeables` table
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
     * Return validations attached.
     */
    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    public function commitments()
    {
        return $this->morphToMany('\App\Models\Application\Commitment', 'commitmentable');
    }

    public function flowStatuses()
    {
        return $this->morphMany('\App\Models\Flex\FlowStatus', 'entity');
    }

    /**
     * Return people attached as children to this business.
     */
    // ! [FLEX1-569]
    // public function people()
    // {
    //     return $this->morphToMany('\App\Models\Application\Person', 'personable')
    //         ->withPivot('role_id');
    // }

    /**
     * Return businesses attached as children to this business.
     */
    // ! [FLEX1-569]
    // public function businesses()
    // {
    //     return $this->morphToMany('\App\Models\Application\Business', 'businessable')
    //         ->withPivot('role_id');
    // }

    /**
     * Return businesses attached as parents to this business.
     */
    // ! [FLEX1-569]
    // public function parentBusinesses()
    // {
    //     return $this->morphedByMany('\App\Models\Application\Business', 'businessable')
    //         ->withPivot('role_id');
    // }

    /**
     * Return loans attached as parents to this person.
     */
    // ! [FLEX1-569]
    // public function parentLoans()
    // {
    //     return $this->morphedByMany('\App\Models\Application\Loan', 'businessable')
    //         ->withPivot('role_id');
    // }

    public function parentParts()
    {
        return $this->morphMany('App\Models\Application\Part', 'child_partable');
    }

    public function childParts()
    {
        return $this->morphMany('App\Models\Application\Part', 'parent_partable');
    }

    public function isPrimaryBusiness()
    {
        $part = $this->parentParts()->where('priority', 1)->first(); // added where clause to look for priority 1

        if (! isset($part)) {
            return false;
        }

        $kind = $part->kind()->first();

        return $kind->name == 'Applicant';
    }

    public static function foreignKeyName()
    {
        return Business::FOREIGN_KEY_NAME;
    }

    public function name() {

        $name = trim($this->business_legal_name);

        return strlen($name) ? $name : null;

    }

    public function scopePrimaryBusiness($query)
    {
        $query->whereHas('parentParts', function ($query) {
            $query
                ->whereHas('kind', fn ($q) => $q->where('name', 'Applicant'))
                ->where('priority', 1);
        });
    }
}
