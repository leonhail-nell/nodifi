<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class AssisterSubmission extends JsonFieldService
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

    public static function updateJsonData($resource, $record)
    {
        $resourceType = strtolower($resource->type);
        $resourceToCheck = [
            'assister-submissions'
        ];

        if (!in_array($resourceType, $resourceToCheck)){
            return;
        }

        if ($resourceType ==  'assister-submissions' &&  !empty($record->external_data)) {
            $originalRecord = $record->getOriginal();
            $originalExternalData = json_decode($originalRecord['external_data'], true);
            $incomingExternalData  = $record->external_data;
            $newExternalData = array_replace_recursive($originalExternalData,  $incomingExternalData);
            $record->external_data =  $newExternalData;
        }
    }

}
