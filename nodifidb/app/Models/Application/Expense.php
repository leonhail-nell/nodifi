<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Expense extends Model
{
    protected $fillable = [
        'type_id',
        'lead_expense_type_pvid',
        'expense_group_pvid',
        'payment_amount',
        'payment_frequency_pvid',
        'financial_institution_pvid',
        'other_institution',
        'to_be_paid_out_pvid',
        'address_id',
        'living_food_and_clothing',
        'living_transport',
        'living_utilities_and_rates',
        'living_lifestyle',
        'living_tv_and_communications',
        'living_child_care_fees',
        'living_family_maintenance',
        'living_insurance',
        'living_education',
        'living_other_living_expenses',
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
        'id'                           => 'integer',
        'type_id'                      => 'integer',
        'lead_expense_type_pvid'       => 'integer',
        'expense_group_pvid'           => 'integer',
        'payment_amount'               => 'double',
        'payment_frequency_pvid'       => 'integer',
        'financial_institution_pvid'   => 'integer',
        'other_institution'            => 'string',
        'to_be_paid_out_pvid'          => 'integer',
        'address_id'                   => 'integer',
        'living_food_and_clothing'     => 'double',
        'living_transport'             => 'double',
        'living_utilities_and_rates'   => 'double',
        'living_lifestyle'             => 'double',
        'living_tv_and_communications' => 'double',
        'living_child_care_fees'       => 'double',
        'living_family_maintenance'    => 'double',
        'living_insurance'             => 'double',
        'living_education'             => 'double',
        'living_other_living_expenses' => 'double',
        'created_at'                   => 'datetime',
        'updated_at'                   => 'datetime',
    ];

    // default `type`
    public $type = 'expenses';
    // base `route`
    public $baseRoute = 'expenses';
    // foreign key name
    const FOREIGN_KEY_NAME = 'expense_id';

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
        return $this->morphedByMany('\App\Models\Application\Business', 'expenseable');
    }

    /**
     * Return people attached
     */

    public function people()
    {
        return $this->morphedByMany('\App\Models\Application\Person', 'expenseable');
    }

    /**
     * Return addresses attached
     */

    public function address()
    {
        return $this->belongsTo('\App\Models\Application\Address');
    }

    /**
     * Return assets attached
     */

    public function assets()
    {
        return $this->morphToMany('\App\Models\Application\Asset', 'assetable');
    }

    /**
     * Return liabilities attached
     */

    public function liabilities()
    {
        return $this->morphedByMany('\App\Models\Application\Liability', 'expenseable');
    }

    public static function getRelated()
    {
        return [
        ];
    }
}
