<?php

namespace App\Models\Application;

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
        'id'                      => 'integer',
        'type_id'                 => 'integer',
        'purchase_price'          => 'double',
        'cash_deposit'            => 'double',
        'trade_in_amount'         => 'double',
        'trade_in_description'    => 'string',
        'payout_amount'           => 'double',
        'payout_to'               => 'string',
        'required_loan_amount'    => 'double',
        'description'             => 'string',
        'condition_pvid'          => 'integer',
        'year_of_manufacture'     => 'integer',
        'make'                    => 'string',
        'model'                   => 'string',
        'variant'                 => 'string',
        'vin'                     => 'string',
        'hin'                     => 'string',
        'serial_number'           => 'string',
        'engine_number'           => 'string',
        'registration_number'     => 'string',
        'registration_state_pvid' => 'integer',
        'nvic'                    => 'string',
        'transmission'            => 'string',
        'fuel_type'               => 'string',
        'body_type'               => 'string',
        'colour'                  => 'string',
        'odometer'                => 'integer',
        'hours'                   => 'integer',
        'created_at'              => 'datetime',
        'updated_at'              => 'datetime',
    ];

    // default `type`
    public $type = 'purchases';
    // base `route`
    public $baseRoute = 'purchases';
    // foreign key name
    const FOREIGN_KEY_NAME = 'purchase_id';

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    public static function getRelated()
    {
        return [
        ];
    }
}
