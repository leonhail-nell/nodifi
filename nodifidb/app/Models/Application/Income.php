<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Income extends Model
{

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
        'id'                                => 'integer',
        'type_id'                           => 'integer',
        'lead_employment_type_pvid'         => 'integer',
        'lead_income_type_pvid'             => 'integer',
        'abn'                               => 'string',
        'additional_notes'                  => 'string',
        'benefit_amount'                    => 'double',
        'bonus_monthly_net'                 => 'double',
        'business_address_id'               => 'integer',
        'business_name'                     => 'string',
        'commission_monthly_net'            => 'double',
        'contact_person_direct_mobile'      => 'string',
        'depreciation'                      => 'double',
        'employer_address_id'               => 'integer',
        'employer_name'                     => 'string',
        'employment_contact_person'         => 'string',
        'employment_job_status_pvid'        => 'integer',
        'employment_on_probation_pvid'      => 'integer',
        'gross_annual_income'               => 'double',
        'income_additional_comments'        => 'string',
        'income_period_pvid'                => 'integer',
        'investment_income'                 => 'double',
        'investment_property_address_id'    => 'integer',
        'job_title'                         => 'string',
        'lead_employment_situation_pvid'    => 'integer',
        'nature_of_business'                => 'string',
        'net_income'                        => 'double',
        'net_monthly_amount'                => 'double',
        'net_standard_pay'                  => 'double',
        'no_income_reason_pvid'             => 'integer',
        'other_benefit_description'         => 'string',
        'overtime_pay_monthly_net'          => 'double',
        'profit_before_tax_annual'          => 'double',
        'reporting_period_pvid'             => 'integer',
        'revenue'                           => 'double',
        'same_industry_pvid'                => 'integer',
        'self_employed_date_registered_abn' => 'datetime:Y-m-d',
        'self_employed_date_registered_gst' => 'datetime:Y-m-d',
        'self_employed_gst_registered_pvid' => 'integer',
        'work_allowance_net_monthly'        => 'double',
        'created_at'                        => 'datetime',
        'updated_at'                        => 'datetime',
    ];

    // default `type`
    public $type = 'incomes';
    // base `route`
    public $baseRoute = 'incomes';
    // foreign key name
    const FOREIGN_KEY_NAME = 'income_id';

    /**
     * Return Application attached
     */

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    /**
     * Return linker attached to this ID
     */
    public function linker()
    {
        return $this->hasOne('\App\Models\Application\Linker', 'income_id', 'id');
    }

    /**
     * Return businesses attached
     */

    public function businesses()
    {
        return $this->morphedByMany('\App\Models\Application\Business', 'incomeable');
    }

    /**
     * Return people attached
     */

    public function people()
    {
        return $this->morphedByMany('\App\Models\Application\Person', 'incomeable');
    }

    /**
     * Return addresses attached
     */

    public function address()
    {
        return $this->belongsTo('\App\Models\Application\Address');
    }

    /**
     *
     * Linked financial object custom methods
     *
     * Unlike the standard laravel relationship methods, these return instances of the linked objects (e.g. App\Income etc), NOT the relationship object (e.g. BelongsTo).
     * So you can't chain them. They will return the linked object, or null.
     *
     * Usage example: $income->linkedAsset(); // gets linked asset from income
     *
     */

    /**
     * Get the liability that's attached to this records linker.
     */
    public function linkedLiability()
    {
        return $this->linker()->first() == null ? null : $this->linker()->first()->liability()->first();
    }

    /**
     * Get the expense that's attached to this records linker.
     */
    public function linkedExpense()
    {
        return $this->linker()->first() == null ? null : $this->linker()->first()->expense()->first();
    }

    /**
     * Get the asset that's attached to this records linker.
     */
    public function linkedAsset()
    {
        return $this->linker()->first() == null ? null : $this->linker()->first()->asset()->first();
    }

    /**
     * Get the other financial objects that're linked to this record via the linker.
     */
    public function linked(): Collection
    {
        $linker = $this->linker()->first();

        if ($linker == null) {
            return collect([]);
        } else {
            return collect(
                [
                    "assets"      => $linker->asset()->first(),
                    "expenses"    => $linker->expense()->first(),
                    "liabilities" => $linker->liability()->first()
                ]
            );
        }

    }

    public static function getRelated()
    {
        return [
            'linker'
        ];
    }
}
