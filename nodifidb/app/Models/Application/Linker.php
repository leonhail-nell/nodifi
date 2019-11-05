<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Linker extends Model
{

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'           => 'integer',
        'asset_id'     => 'integer',
        'liability_id' => 'integer',
        'income_id'    => 'integer',
        'expense_id'   => 'integer',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    // default `type`
    public $type = 'linkers';
    // base `route`
    public $baseRoute = 'linkers';
    // foreign key name
    const FOREIGN_KEY_NAME = 'linker_id';

    public function asset()
    {
        return $this->belongsTo('\App\Models\Application\Asset', 'asset_id', 'id');
    }

    public function liability()
    {
        return $this->belongsTo('\App\Models\Application\Liability', 'liability_id', 'id');
    }

    public function income()
    {
        return $this->belongsTo('\App\Models\Application\Income', 'income_id', 'id');
    }

    public function expense()
    {
        return $this->belongsTo('\App\Models\Application\Expense', 'expense_id', 'id');
    }

    public static function getRelated()
    {
        return [
            'asset',
            'liability',
            'income',
            'expense'
        ];
    }
}
