<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Calculation extends Model
{
    // No mass assignment.
    protected $fillable = [];

    protected $casts = [
        'application_id'         => 'integer',
        'application_type'       => 'string',
        'loan_type'              => 'string',
        'primary_applicant_id'   => 'integer',
        'primary_applicant_type' => 'string',
        'created_at'             => 'datetime',
        'updated_at'             => 'datetime'
    ];

    static $excludeFromSchemaAttributes = [];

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
            'application'    => null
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

    public function primaryApplicantId()
    {
        return $this->application()->primaryApplicant()->id;
    }

    public function primaryBusiness()
    {
        return $this->application()->loan()->childParts('Applicant');
    }

    public function primaryBusinessId()
    {
        return $this->application()->loan()->childParts('Applicant')->id;
    }

    public function applicationType()
    {
        if ($this->isConsumer()) {
            if (count($this->application()->people()) > 1) {
                return "Consumer - Joint";
            }
            return "Consumer - Individual";
        } else if ($this->isCommercial()) {
            switch ($this->application()->loan()->kind()->id) {
                // is commercial loan
                case "2-2" : return "Commercial - Company";
                            break;
                case "2-3" : return "Commercial - Partnership";
                            break;
                // is trust loan
                case "2-4" :  $trustee = $this->primaryBusiness()->part("Trustee")->child();

                            if ($trustee->kind()->id == "4-2") {
                                // trustee is individual
                                return "Commercial - Trust - Individual Trustee";
                            } else if ($trustee->kind()->id == "5-2") {
                                // trustee is business
                                return "Commercial - Trust - Company Trustree";
                            }
                            break;
                // is individual loan
                case "2-5" : return "Commercial - PAYG Chattel Mortgage";
                            break;
                case "2-6" : return "Commercial - Sole Trader";
                            break;
            }
        }
    }

    public function isCommercial()
    {
        return $this->application()->loan()->finance_for_business_purposes == "Yes" ? true : false;
    }

    public function isConsumer()
    {
        return !$this->isCommercial();
    }

    public function loanType()
    {
        if (count($this->application()->purchases() == 0)) {
            if ($this->isConsumer()) {
                return "Unsecured Personal Loan";
            } else if ($this->isCommercial()) {
                return "Business Funding";
            }
        }
        return "Asset Finance";

        // Note: will add support for property finance in the future
    }

    public static function foreignKeyName()
    {
        return Calculation::FOREIGN_KEY_NAME;
    }
}
