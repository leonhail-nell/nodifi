<?php

namespace App\Models\Salesforce;

use Illuminate\Database\Eloquent\Model;

class SalesforceCase extends SalesforceModel
{
    protected $fillable = [
        'application_id',
        'account_name',
        'application_type',
        'status',
        'stage',
        'required_loan_amount',
        'case_number',
        'case_owner_name',
        'settlement_date',
        'case_created_date',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}cases";

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                               => 'integer',
        'application_id'                   => 'integer',
        'account_name'                     => 'string',
        'application_type'                 => 'string',
        'status'                           => 'string',
        'stage'                            => 'string',
        'required_loan_amount'             => 'double',
        'case_number'                      => 'string',
        'case_owner_name'                  => 'string',
        'settlement_date'                  => 'datetime:Y-m-d',
        'case_created_date'                => 'datetime:Y-m-d',
        'created_at'                       => 'datetime',
        'updated_at'                       => 'datetime',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'salesforce_case_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null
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

    public static function foreignKeyName()
    {
        return SalesforceCase::FOREIGN_KEY_NAME;
    }
}
