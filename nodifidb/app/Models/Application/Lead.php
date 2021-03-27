<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Lead extends Model
{
    protected $fillable = [
        'application_type',
        'loan_type',
        'form',
        'form_version',
        'expanded',
        'finance_for_business_purposes',
        'person_1_first_name',
        'person_1_middle_name',
        'person_1_last_name',
        'person_1_email',
        'person_1_mobile',
        'person_1_other_phone',
        'business_1_abn_number',
        'business_1_gst_registered',
        'person_1_parent_part_kind_id',
        'notes',
        'name',
        'description',
        'strengths',
        'concerns'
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
        'application_type'              => 'string',
        'loan_type'                     => 'string',
        'form'                          => 'string',
        'form_version'                  => 'integer',
        'expanded'                      => 'integer',
        'finance_for_business_purposes' => 'string',
        'person_1_first_name'           => 'string',
        'person_1_middle_name'          => 'string',
        'person_1_last_name'            => 'string',
        'person_1_email'                => 'string',
        'person_1_mobile'               => 'string',
        'person_1_other_phone'          => 'string',
        'business_1_abn_number'         => 'string',
        'business_1_gst_registered'     => 'string',
        'person_1_parent_part_kind_id'  => 'string',
        'notes'                         => 'string',
        'name'                          => 'string',
        'description'                   => 'string',
        'strengths'                     => 'string',
        'concerns'                      => 'string',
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
            'application' => null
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

    public static function createdEvent()
    {
        return 'leads.created';
    }
}