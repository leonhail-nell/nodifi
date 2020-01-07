<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $fillable = [
        'name'           => 'string',
        'parent_type_id' => 'integer',
        'app_object_id'  => 'integer',
        'deactivated_at' => 'datetime',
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
        'id'             => 'integer',
        'name'           => 'string',
        'parent_type_id' => 'integer',
        'app_object_id'  => 'integer',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
        'deactivated_at' => 'datetime',
    ];

    // default `type`
    public $type = 'types';
    // base `route`
    public $baseRoute = 'types';

    // foreign key name
    const FOREIGN_KEY_NAME = 'type_id';


    /*
        // dave note : disabling this for now. Thinking we will just store types as strings. Will be subject to testing.

        public function loans()
        {
            return $this->hasMany('\App\Loan');
        }
        public function people()
        {
            return $this->hasMany('\App\Person');
        }
        public function businesses()
        {
            return $this->hasMany('\App\Business');
        }
        public function purchases()
        {
            return $this->hasMany('\App\Purchase');
        }
        public function assets()
        {
            return $this->hasMany('\App\Asset');
        }
        public function liabilities()
        {
            return $this->hasMany('\App\Liability');
        }
        public function incomes()
        {
            return $this->hasMany('\App\Income');
        }
        public function expenses()
        {
            return $this->hasMany('\App\Expense');
        }
    */

    public function children() {
        return $this->hasMany(Type::class, 'parent_type_id');
    }

    public function parent() {
        return $this->belongsTo(Type::class, 'parent_type_id');
    }

    public static function getRelated()
    {
        return [
            'type|parent',
            'type|children'
        ];
    }
}
