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
     * Return linker attached to this ID
     */

    public function linker()
    {
        return $this->hasOne('\App\Models\Application\Linker', 'liability_id', 'id');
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
     *
     * Linked financial object custom methods
     *
     * Unlike the standard laravel relationship methods, these return instances of the linked objects (e.g. App\Income etc), NOT the relationship object (e.g. BelongsTo).
     * So you can't chain them. They will return the linked object, or null.
     *
     * Usage example: $liability->linkedIncome(); // gets linked income from liability
     *
     */

    /**
     * Get the asset that's attached to this records linker.
     */
    public function linkedAsset()
    {
        return $this->linker()->first() == null ? null : $this->linker()->first()->asset()->first();
    }

    /**
     * Get the expense that's attached to this records linker.
     */
    public function linkedExpense()
    {
        return $this->linker()->first() == null ? null : $this->linker()->first()->expense()->first();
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
                    "assets"   => $linker->asset()->first(),
                    "expenses" => $linker->expense()->first(),
                    "incomes"  => $linker->income()->first()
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
