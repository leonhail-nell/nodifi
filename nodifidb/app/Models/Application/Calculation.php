<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\CastsEnums;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\AppLoanType;

class Calculation extends Model
{
    use CastsEnums;
    // No mass assignment.
    protected $fillable = [];

    protected $casts = [
        'application_id'         => 'integer',
        'application_type'       => 'string',
        'loan_amount'            => 'double',
        'primary_applicant_id'   => 'integer',
        'primary_applicant_type' => 'string',
        'app_loan_type'          => 'string',
        'application_name'       => 'string',
        'created_at'             => 'datetime',
        'updated_at'             => 'datetime',
    ];

    public static $excludeFromSchemaAttributes = [];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'calculation_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application'    => null,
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
        return Calculation::FOREIGN_KEY_NAME;
    }

    public static function createdEvent()
    {
        return 'run.calculate';
    }

     /**
     * @throws \BadMethodCallException
     */
    public function getApplicationTypeAttribute(): ?ApplicationType
    {
        return $this->getEnum(ApplicationType::class, $this->attributes['application_type']);
    }

     /**
     * @throws \BadMethodCallException
     */
    public function getAppLoanTypeAttribute(): ?AppLoanType
    {
        return $this->getEnum(AppLoanType::class, $this->attributes['app_loan_type']);
    }
}
