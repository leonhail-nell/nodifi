<?php

namespace App\Models\Application;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Eloquent\Model;

class Kind extends Model
{
    public $incrementing = false;

    protected $fillable = [
        'name',
        'parent_kind_id',
        'deactivated_at',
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
        'id'             => 'string',
        'name'           => 'string',
        'record_type'    => 'string',
        'parent_kind_id' => 'string',
        'deactivated_at' => 'datetime',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    // default `type`
    public $type = 'kinds';
    // base `route`
    public $baseRoute = 'kinds';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'kind_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'loans'       => null,
            'people'      => null,
            'businesses'  => null,
            'purchases'   => null,
            'assets'      => null,
            'liabilities' => null,
            'incomes'     => null,
            'expenses'    => null,
            'references'  => null,
            'parts'  	  => null,
            'parent'      => null,
            'children'    => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function loans()
    {
        return $this->hasMany('\App\Models\Application\Loan');
    }

    public function people()
    {
        return $this->hasMany('\App\Models\Application\Person');
    }

    public function businesses()
    {
        return $this->hasMany('\App\Models\Application\Business');
    }

    public function purchases()
    {
        return $this->hasMany('\App\Models\Application\Purchase');
    }

    public function assets()
    {
        return $this->hasMany('\App\Models\Application\Asset');
    }

    public function liabilities()
    {
        return $this->hasMany('\App\Models\Application\Liability');
    }

    public function incomes()
    {
        return $this->hasMany('\App\Models\Application\Income');
    }

    public function expenses()
    {
        return $this->hasMany('\App\Models\Application\Expense');
    }

    public function references()
    {
        return $this->hasMany('\App\Models\Application\Reference');
    }

    public function parts()
    {
        return $this->hasMany('\App\Models\Application\Part');
    }

    public function parent() {
        return $this->belongsTo(Kind::class, 'parent_kind_id');
    }

    public function children() {
        return $this->hasMany(Kind::class, 'parent_kind_id');
    }

    public static function foreignKeyName()
    {
        return Kind::FOREIGN_KEY_NAME;
    }

    // * NOTE: We instead of having prefixed ids, what we can do is have UNIQUE CONSTRAINTS
    // * https://tinyurl.com/y62984ay (Explanation)
    // * https://tinyurl.com/y66cvwb6 (Laravel implementation)
    public static function resource($name, $id)
    {
        $prefix = Resources::getReferencePrefix($name);
        $id = "$prefix-" . strval($id);

        return SELF::where([
            'id' => $id,
            'record_type' => $name
        ])->first();
    }
}
