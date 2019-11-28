<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Liability extends Model
{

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
        'id'                         => 'integer',
        'type_id'                    => 'integer',
        'amount_financed'            => 'double',
        'amount_owing'               => 'double',
        'credit_limit'               => 'double',
        'description_other'          => 'string',
        'end_date'                   => 'datetime:Y-m-d',
        'financial_institution_pvid' => 'integer',
        'interest_rate'              => 'double',
        'liability_description'      => 'string',
        'loan_account_number'        => 'string',
        'mortgage_structure_pvid'    => 'integer',
        'other_institution'          => 'string',
        'to_be_paid_out_pvid'        => 'integer',
        'created_at'                 => 'datetime',
        'updated_at'                 => 'datetime',
    ];

    // default `type`
    public $type = 'liabilities';
    // base `route`
    public $baseRoute = 'liabilities';
    // foreign key name
    const FOREIGN_KEY_NAME = 'liability_id';

    /**
     * Return Application attached
     */

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    /**
     * Return businesses attached
     */

    public function businesses()
    {
        return $this->morphedByMany('\App\Models\Application\Business', 'liabilityable');
    }

    /**
     * Return people attached
     */

    public function people()
    {
        return $this->morphedByMany('\App\Models\Application\Person', 'liabilityable');
    }

    /**
     * Return assets attached
     */

    public function assets()
    {
        return $this->belongsToMany('\App\Models\Application\Asset', 'asset_liability');
    }

    /**
     * Return expenses attached
     */

    public function expenses()
    {
        return $this->belongsToMany('\App\Models\Application\Expense', 'expense_liability');
    }

    public static function getRelated()
    {
        return [
        ];
    }
}
