<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Asset extends Model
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
        'id'=>'integer',
        'type_id'=>'integer',
        'address_id'=>'integer',
        'asset_description'=>'string',
        'asset_value'=>'double',
        'bank_account_name'=>'string',
        'bank_account_number'=>'string',
        'bsb_number'=>'string',
        'being_refinanced_pvid'=>'integer',
        'being_sold_traded_pvid'=>'integer',
        'covered_by_insurance_pvid'=>'integer',
        'description_other'=>'string',
        'financial_institution_pvid'=>'integer',
        'make'=>'string',
        'model'=>'string',
        'other_institution'=>'string',
        'year_of_manufacture'=>'string',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];

    // default `type`
    public $type = 'assets';
    // base `route`
    public $baseRoute = 'assets';
    // foreign key name
    const FOREIGN_KEY_NAME = 'asset_id';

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
        return $this->hasOne('\App\Models\Application\Linker', 'asset_id', 'id');
    }

    /**
     * Return businesses attached
     */

    public function businesses()
    {
        return $this->morphedByMany('\App\Models\Application\Business', 'assetable');
    }

    /**
     * Return people attached
     */

    public function people()
    {
        return $this->morphedByMany('\App\Models\Application\Person', 'assetable');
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
     * Usage example: $asset->linkedIncome(); // gets linked income from asset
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
    public function linked() : Collection
    {
        $linker = $this->linker()->first();

        if ($linker == null) {
	        return collect([]);
	    } else {
		    return collect(
			    [
			    "expenses" => $linker->expense()->first(),
			    "liabilities" => $linker->liability()->first(),
			    "incomes" => $linker->income()->first()
			    ]
		    );
	    }

    }

    public static function getRelated()
    {
        return [
        ];
    }
}
