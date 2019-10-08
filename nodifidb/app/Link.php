<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    /**
     * Primary key is non-autoincrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * Do not automatically manage timestamps by Eloquent.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
    'asset_id'=>'integer',
    'liability_id'=>'integer',
    'income_id'=>'integer',
    'expense_id'=>'integer',
  ];

    public function asset()
    {
        return $this->belongsTo('\App\Asset', 'asset_id', 'id');
    }

    public function liability()
    {
        return $this->belongsTo('\App\Liability', 'liability_id', 'id');
    }

    public function income()
    {
        return $this->belongsTo('\App\Income', 'income_id', 'id');
    }

    public function expense()
    {
        return $this->belongsTo('\App\Expense', 'expense_id', 'id');
    }
}
