<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Lead extends Model
{
    protected $fillable = [
        'kind_id',
        'finance_for_business_purposes',
        'applicant_1_first_name',
        'applicant_1_middle_name',
        'applicant_1_last_name',
        'applicant_1_email',
        'applicant_1_mobile',
        'applicant_1_other_phone',
        'notes'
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
        'id'                            => 'integer',
        'kind_id'                       => 'string',
        'finance_for_business_purposes' => 'string',
        'applicant_1_first_name'        => 'string',
        'applicant_1_middle_name'       => 'string',
        'applicant_1_last_name'         => 'string',
        'applicant_1_email'             => 'string',
        'applicant_1_mobile'            => 'string',
        'applicant_1_other_phone'       => 'string',
        'notes'                         => 'string',
        'created_at'                    => 'datetime',
        'updated_at'                    => 'datetime',
    ];

    // default `type`
    //public $type = 'leads';
    // base `route`
    //public $baseRoute = 'leads';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'lead_id';

    public static function foreignKeyName()
    {
        return Lead::FOREIGN_KEY_NAME;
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
            'kind'        => null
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
     * Return kinds attached
     */

    public function kind()
    {
        return $this->belongsTo('\App\Models\Application\Kind');
    }
}