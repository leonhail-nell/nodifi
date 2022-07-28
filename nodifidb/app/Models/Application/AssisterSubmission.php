<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class AssisterSubmission extends Model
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

    const EVENTS = [
        'submitted'   => 'run.assisterSubmit',
    ];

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

    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

}
