<?php

namespace App\Models\Application;

use App\User;
use Illuminate\Database\Eloquent\Model;

class QuoteSetting extends Model
{
    protected $fillable = [
        'active',
        'loan_product',
        'amount_required',
        'term_requested',
        'balloon_requested',
        'asset_type',
        'sub_asset_type',
        'vendor_type',
        'vehicle_condition',
        'vehicle_year',
        'nvic',
        'trade_low',
        'trade_value',
        'retail_value',
        'applicant_type',
        'residential_status',
        'employment_type',
        'credit_history',
        'requested_broker_fee',
        'requested_writing_rate',
        'term_current_employment',
        'previous_bankrupt',
        'vehicle_purchase_price',
        'deposit',
        'cheapest_payment_id_ref',
        'biggest_earn_id',
        'term_current_residential',
        'payout_amount',
        'business_in_operation_term',
        'abn_registered_term',
        'gst_registered_term',
        'term_previous_residential',
        'term_previous_employment',
        'gap_between_jobs',
        'vehicle_make',
        'vehicle_model',
        'vehicle_variant',
        'vehicle_series',
        'vehicle_transmission',
        'vehicle_fuel_type',
        'vehicle_body_type',
        'vehicle_glasses_description',
        'vehicle_doors',
        'vehicle_gross_mass',
        'vehicle_rrp',
        'selected_lender',
        'quoted_alternative_lender',
        'business_income_verification_method',
        'status',
        'applicant1_firstname',
        'applicant1_lastname',
        'date_of_birth',
        'legal_entity_name',
        'description',
        'credit_score_range',
        'payment_terms',
        'preferred_call_time',
        'email',
        'mobile',
        'postcode',
        'customer_discount_rate',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'active'                              => 'integer',
        'loan_product'                        => 'string',
        'amount_required'                     => 'double',
        'term_requested'                      => 'string',
        'balloon_requested'                   => 'double',
        'asset_type'                          => 'string',
        'sub_asset_type'                      => 'string',
        'vendor_type'                         => 'string',
        'vehicle_condition'                   => 'string',
        'vehicle_year'                        => 'string',
        'nvic'                                => 'string',
        'trade_low'                           => 'double',
        'trade_value'                         => 'double',
        'retail_value'                        => 'double',
        'applicant_type'                      => 'string',
        'residential_status'                  => 'string',
        'employment_type'                     => 'string',
        'credit_history'                      => 'string',
        'requested_broker_fee'                => 'string',
        'requested_writing_rate'              => 'string',
        'term_current_employment'             => 'string',
        'previous_bankrupt'                   => 'string',
        'vehicle_purchase_price'              => 'double',
        'deposit'                             => 'double',
        'cheapest_payment_id_ref'             => 'integer',
        'biggest_earn_id'                     => 'integer',
        'term_current_residential'            => 'string',
        'payout_amount'                       => 'double',
        'business_in_operation_term'          => 'string',
        'abn_registered_term'                 => 'string',
        'gst_registered_term'                 => 'string',
        'term_previous_residential'           => 'string',
        'term_previous_employment'            => 'string',
        'gap_between_jobs'                    => 'string',
        'vehicle_make'                        => 'string',
        'vehicle_model'                       => 'string',
        'vehicle_variant'                     => 'string',
        'vehicle_series'                      => 'string',
        'vehicle_transmission'                => 'string',
        'vehicle_fuel_type'                   => 'string',
        'vehicle_body_type'                   => 'string',
        'vehicle_glasses_description'         => 'string',
        'vehicle_doors'                       => 'string',
        'vehicle_gross_mass'                  => 'string',
        'vehicle_rrp'                         => 'string',
        'selected_lender'                     => 'string',
        'quoted_alternative_lender'           => 'string',
        'business_income_verification_method' => 'string',
        'status'                              => 'string',
        'applicant1_firstname'                => 'string',
        'applicant1_lastname'                 => 'string',
        'date_of_birth'                       => 'date',
        'legal_entity_name'                   => 'string',
        'description'                         => 'string',
        'credit_score_range'                  => 'string',
        'payment_terms'                       => 'string',
        'preferred_call_time'                 => 'string',
        'email'                               => 'string',
        'mobile'                              => 'string',
        'postcode'                            => 'string',
        'customer_discount_rate'              => 'string',
        'created_at'                          => 'datetime',
        'updated_at'                          => 'datetime',
    ];

    static $excludeFromSchemaAttributes = [];

    // default `type`
    const TYPE = 'quote-settings';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'quote_setting_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'creator' => null,
            'quote'   => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function quote()
    {
        return $this->morphOne(Quote::class, 'quoteable');
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public static function filterToLevel($authUser, $query, $hasBasePermission)
    {
        $ids = [-1]; // default, no records

        if ($authUser->canRead('organisation', self::TYPE)) {
            // todo $query filter all records under organisation
        }

        else if ($authUser->canRead('group', self::TYPE)) {
            // todo $query filter all records under group
        }

        else if ($authUser->canRead('own', self::TYPE))
        {
            $ids = self::whereHas('creator', function($query) use ($authUser) {
                $query->where('id', $authUser->id);
            })->pluck('id')->toArray();
        }

        return $query->whereIn('id', array_unique($ids));
    }
}
