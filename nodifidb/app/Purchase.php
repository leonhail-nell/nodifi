<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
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
        'purchase_price'=>'decimal',
        'cash_deposit'=>'decimal',
        'trade_in_amount'=>'decimal',
        'trade_in_description'=>'string',
        'payout_amount'=>'decimal',
        'payout_to'=>'string',
        'required_loan_amount'=>'decimal',
        'description'=>'string',
        'condition_pvid'=>'integer',
        'year_of_manufacture'=>'integer',
        'make'=>'string',
        'model'=>'string',
        'variant'=>'string',
        'vin'=>'string',
        'hin'=>'string',
        'serial_number'=>'string',
        'engine_number'=>'string',
        'registration_number'=>'string',
        'registration_state_pvid'=>'integer',
        'nvic'=>'string',
        'transmission'=>'string',
        'fuel_type'=>'string',
        'body_type'=>'string',
        'colour'=>'string',
        'odometer'=>'integer',
        'hours'=>'integer',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];
    
    public function application()
    {
        return $this->belongsTo('\App\Application');
    }
}
