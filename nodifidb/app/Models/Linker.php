<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Linker extends Model
{
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
	    'id'=>'integer',
	    'asset_id'=>'integer',
	    'liability_id'=>'integer',
	    'income_id'=>'integer',
	    'expense_id'=>'integer',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
	];

    public function asset()
    {
        return $this->belongsTo('\App\Models\Asset', 'asset_id', 'id');
    }

    public function liability()
    {
        return $this->belongsTo('\App\Models\Liability', 'liability_id', 'id');
    }

    public function income()
    {
        return $this->belongsTo('\App\Models\Income', 'income_id', 'id');
    }

    public function expense()
    {
        return $this->belongsTo('\App\Models\Expense', 'expense_id', 'id');
    }
}
