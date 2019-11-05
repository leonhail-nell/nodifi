<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Expense extends Model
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
     * Return linker attached to this ID
     */

    public function linker()
    {
        return $this->hasOne('\App\Models\Application\Linker', 'expense_id', 'id');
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
     *
     * Linked financial object custom methods
     *
     * Unlike the standard laravel relationship methods, these return instances of the linked objects (e.g. App\Income etc), NOT the relationship object (e.g. BelongsTo).
     * So you can't chain them. They will return the linked object, or null.
     *
     * Usage example: $expense->linkedIncome(); // gets linked income from expense
     *
     */

    /**
     * Get the liability that's attached to this records linker.
     */
    public function linkedLiability()
    {
        return $this->linker()->first() == null ? null : $this->linker()->first()->liability()->first();
    }

    /**
     * Get the asset that's attached to this records linker.
     */
    public function linkedAsset()
    {
        return $this->linker()->first() == null ? null : $this->linker()->first()->asset()->first();
    }

    /**
     * Get the income that's attached to this records linker.
     */
    public function linkedIncome()
    {
        return $this->linker()->first() == null ? null : $this->linker()->first()->income()->first();
    }

    /**
     * Get the other financial objects that're linked to this record via the linker.
     */
    public function linked(): Collection
    {
        $linker = $this->linker()->first();

        if ($linker == null) {
            return collect([]);
        } else {
            return collect(
                [
                    "assets"      => $linker->asset()->first(),
                    "liabilities" => $linker->liability()->first(),
                    "incomes"     => $linker->income()->first()
                ]
            );
        }

    }

    public static function getRelated()
    {
        return [
            'linker'
        ];
    }
}
