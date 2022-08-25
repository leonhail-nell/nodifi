<?php

namespace App\Models\Application;

use App\Models\Concerns\CastsEnums;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Traits\PatchesJsonAttribute;
use Illuminate\Database\Eloquent\Model;

class LenderSubmission extends Model
{
    use PatchesJsonAttribute, CastsEnums;

    protected $fillable = [
        'other_lender_name',
        'external_reference',
        'active',
        'status',
        'external_data',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
       'id'                    => 'integer',
       'application_id'        => 'integer',
       'lender_id'             => 'integer',
       'other_lender_name'     => 'string',
       'active'                => 'integer',
       'status'                => 'string',
       'external_reference'    => 'string',
       'external_data'         => 'array',
       'created_at'            => 'datetime',
       'updated_at'            => 'datetime',
   ];

    // default `type`
    public $type = 'lender_submissions';
    // base `route`
    public $baseRoute = 'lender_submissions';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'lender_submission_id';

    const EVENTS = [
        'submitted'   => 'run.lenderSubmit',
    ];

    /*
    * ****************************************
    ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
    'relationshipName' => 'relationship-name'
    * ****************************************
    */
    public function getRelated()
    {
        return [
            'application'       => null,
            'lender'            => null,
            'validations'       => null,
        ];
    }

    /**
     * @param  \App\Nodifi\Enum\Values\LenderSubmissionStatus|string|null  $status
     *
     * @throws \BadMethodCallException
     */
    public function setStatusAttribute($status)
    {
        $this->attributes['status'] = $this->setEnum(LenderSubmissionStatus::class, $status);
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getStatusAttribute(): ?LenderSubmissionStatus
    {
        return $this->getEnum(LenderSubmissionStatus::class, data_get($this->attributes, 'status'));
    }

    // Relationships

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    public function lender()
    {
        return $this->belongsTo('\App\Models\Application\Lender');
    }

    // ---------------------------------------------

    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return SELF::FOREIGN_KEY_NAME;
    }

    public function setExternalDataAttribute($value)
    {
        $this->attributes['external_data'] = $this->patchField('external_data', $value);
    }

    /**
     * Return validations attached.
     */
    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }
}
