<?php

namespace App\Models\Application;

use App\Http\Helpers\JsonApi\Resources;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Webpatser\Uuid\Uuid;

class QuoteSetting extends Model
{
    protected $fillable = [
        'active',
        'name',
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
        'property_owner',
        'employment_type',
        'credit_history',
        'requested_broker_fee',
        'requested_writing_rate',
        'term_current_employment',
        'previous_bankrupt',
        'vehicle_purchase_price',
        'deposit',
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
        'business_income_verification_method',
        'status',
        'date_of_birth',
        'description',
        'credit_score_range',
        'payment_terms',
        'customer_discount_rate',
    ];

    /**
     *  Setup model event hooks for guid
     */

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->guid = (string) Uuid::generate(4);
        });
    }

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'guid'                                => 'string',
        'active'                              => 'integer',
        'name'                                => 'string',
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
        'property_owner'                      => 'string',
        'employment_type'                     => 'string',
        'credit_history'                      => 'string',
        'requested_broker_fee'                => 'string',
        'requested_writing_rate'              => 'string',
        'term_current_employment'             => 'string',
        'previous_bankrupt'                   => 'string',
        'vehicle_purchase_price'              => 'double',
        'deposit'                             => 'double',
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
        'business_income_verification_method' => 'string',
        'status'                              => 'string',
        'date_of_birth'                       => 'date',
        'description'                         => 'string',
        'credit_score_range'                  => 'string',
        'payment_terms'                       => 'string',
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
            'owner' => null,
            'quote'   => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function owner()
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

    public static function allAccessible($user): Collection
    {
        $records = collect([]);

        if ( is_null($user) ) return $records;

        if ($user->canRead('organisation', self::TYPE)) {
            $users = $user->organisation->users->pluck('id')->toArray();
        }

        else if ($user->canRead('group', self::TYPE)) {

            $groups = $user->groups()->pluck('id')->toArray();
            $users = Resources::getClass('users')::ofGroups($groups)->pluck('id')->toArray();
        }

        else if ($user->canRead('own', self::TYPE)) {
            $users = [$user->id];
        }

        $records = $records->merge(self::whereHas('owner', function($query) use ($users) {
            $query->whereIn('id', $users);
        })->get());

        return $records;
    }
}
