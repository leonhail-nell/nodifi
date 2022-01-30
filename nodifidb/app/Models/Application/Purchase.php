<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'kind_id',
        'purchase_known',
        'purchase_price',
        'cash_deposit',
        'trade_in_amount',
        'trade_in_description',
        'payout_amount',
        'payout_to',
        'required_loan_amount',
        'description',
        'condition',
        'year_of_manufacture',
        'make',
        'make_code',
        'model',
        'model_code',
        'variant',
        'variant_code',
        'vin',
        'hin',
        'serial_number',
        'engine_number',
        'registration_number',
        'registration_state',
        'nvic',
        'transmission',
        'fuel_type',
        'body_type',
        'colour',
        'odometer',
        'hours',
        'vendor_known',
        'vendor_name',
        'vendor_phone',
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
        'id'                      => 'integer',
        'kind_id'                 => 'string',
        'purchase_known'          => 'string',
        'purchase_price'          => 'double',
        'cash_deposit'            => 'double',
        'trade_in_amount'         => 'double',
        'trade_in_description'    => 'string',
        'payout_amount'           => 'double',
        'payout_to'               => 'string',
        'required_loan_amount'    => 'double',
        'description'             => 'string',
        'condition'               => 'string',
        'year_of_manufacture'     => 'integer',
        'make'                    => 'string',
        'make_code'               => 'string',
        'model'                   => 'string',
        'model_code'              => 'string',
        'variant'                 => 'string',
        'variant_code'            => 'string',
        'vin'                     => 'string',
        'hin'                     => 'string',
        'serial_number'           => 'string',
        'engine_number'           => 'string',
        'registration_number'     => 'string',
        'registration_state'      => 'string',
        'nvic'                    => 'string',
        'transmission'            => 'string',
        'fuel_type'               => 'string',
        'body_type'               => 'string',
        'colour'                  => 'string',
        'odometer'                => 'integer',
        'hours'                   => 'integer',
        'created_at'              => 'datetime',
        'updated_at'              => 'datetime',
        'vendor_known'            => 'string',
        'vendor_name'             => 'string',
        'vendor_phone'            => 'string',
    ];

    // default `type`
    public $type = 'purchases';
    // base `route`
    public $baseRoute = 'purchases';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'purchase_id';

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
            'kind'        => null,
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    /**
     * Return kind attached.
     */
    public function kind()
    {
        return $this->belongsTo('\App\Models\Application\Kind');
    }

    /**
     * Return validations attached.
     */
    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    public static function foreignKeyName()
    {
        return Purchase::FOREIGN_KEY_NAME;
    }
}
