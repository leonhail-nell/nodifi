<?php

namespace App\Models\Application;

use App\Models\JsonFieldModel;
use Illuminate\Database\Eloquent\Model;

class AssisterSubmission extends JsonFieldModel
{
    protected $fillable = [
        'active',
        'external_reference',
        'external_data'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                 => 'integer',
        'application_id'     => 'integer',
        'assister_id'        => 'integer',
        'active'             => 'integer',
        'external_reference' => 'string',
        'external_data'      => 'array',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
    ];

    
    protected const FOREIGN_KEY_NAME = 'assister_submission_id';

    /**
     * The fields that needs to be check in the JsonFieldModel.
     * This is where we put the fields that don't need to be overwrite the value.
     * @var array
     */
    protected $noOverwriteJsonFields = ['external_data'];

    /*
     * ****************************************
     ! ADD RELATIONSHIPS IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            'assister'    => null,
        ];
    }

    public function application() 
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    public function assister()
    {
        return $this->belongsTo('\App\Models\Application\Assister');
    }


    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return Self::FOREIGN_KEY_NAME;
    }

}
