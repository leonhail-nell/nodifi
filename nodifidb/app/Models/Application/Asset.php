<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Asset extends Model
{
    protected $fillable = [
        'kind_id',
        'address_id',
        'asset_description',
        'asset_value',
        'bank_account_name',
        'bank_account_number',
        'bsb_number',
        'being_refinanced',
        'being_sold_traded',
        'covered_by_insurance',
        'description_other',
        'financial_institution',
        'make',
        'model',
        'other_institution',
        'year_of_manufacture',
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
        'id'                      =>'integer',
        'kind_id'                 =>'integer',
        'address_id'              =>'integer',
        'asset_description'       =>'string',
        'asset_value'             =>'double',
        'bank_account_name'       =>'string',
        'bank_account_number'     =>'string',
        'bsb_number'              =>'string',
        'being_refinanced'        =>'string',
        'being_sold_traded'       =>'string',
        'covered_by_insurance'    =>'string',
        'description_other'       =>'string',
        'financial_institution'   =>'string',
        'make'                    =>'string',
        'model'                   =>'string',
        'other_institution'       =>'string',
        'year_of_manufacture'     =>'string',
        'created_at'              =>'datetime',
        'updated_at'              =>'datetime',
    ];

    // default `type`
    public $type = 'assets';
    // base `route`
    public $baseRoute = 'assets';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'asset_id';

    public static function foreignKeyName()
    {
        return Asset::FOREIGN_KEY_NAME;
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
            'businesses'  => null,
            'people'      => null,
            'address'     => null,
            'incomes'     => null,
            'liabilities' => null,
            'expenses'    => null,
            'kind'        => null,
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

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
     * Return incomes attached
     */

    public function incomes()
    {
        return $this->morphedByMany('\App\Models\Application\Income', 'assetable');
    }

    /**
     * Return liabilities attached
     */

    public function liabilities()
    {
        return $this->morphedByMany('\App\Models\Application\Liability', 'assetable');
    }

    /**
     * Return expenses attached
     */

    public function expenses()
    {
        return $this->morphedByMany('\App\Models\Application\Expense', 'assetable');
    }

    /**
     * Return kinds attached
     */

    public function kind()
    {
        return $this->belongsTo('\App\Models\Application\Kind');
    }

    /**
     * Return validations attached
     */

    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }
}
