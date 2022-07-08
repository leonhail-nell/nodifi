<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\AwsS3v3\AwsS3Adapter;

class Bid extends Model
{
    protected $fillable = [
        'guid',
        'recommendation_cost',
        'recommendation_priorities',
        'recommendation_needs_objectives',
        'recommendation_circumstances',
        'recommendation_other',
        'alternative_summary',
        'client_lender_preference',
        'why_this_lender',
        'client_budgeted_monthly_repayment',
        'client_additional_payments',
        'client_settlement',
        'customer_priorities_ratings',
        'other_priorities',
        'referral_partner_name',
        'referral_fee_estimate',
        'client_found_asset',
        'asset_preference_type',
        'file_url',
        'tmd_client_fit',
        'tmd_client_recommendation_reason',
        'tmd_client_recommendation_reason_other',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                                     => 'integer',
        'guid'                                   => 'string',
        'application_id'                         => 'integer',
        'recommendation_cost'                    => 'string',
        'recommendation_priorities'              => 'string',
        'recommendation_needs_objectives'        => 'string',
        'recommendation_circumstances'           => 'string',
        'recommendation_other'                   => 'string',
        'alternative_summary'                    => 'string',
        'client_lender_preference'               => 'string',
        'why_this_lender'                        => 'string',
        'client_budgeted_monthly_repayment'      => 'integer',
        'client_additional_payments'             => 'string',
        'client_settlement'                      => 'string',
        'customer_priorities_ratings'            => 'string',
        'other_priorities'                       => 'string',
        'referral_partner_name'                  => 'string',
        'referral_fee_estimate'                  => 'decimal:2',
        'client_found_asset'                     => 'integer',
        'asset_preference_type'                  => 'string',
        'file_url'                               => 'string',
        'tmd_client_fit'                         => 'string',
        'tmd_client_recommendation_reason'       => 'string',
        'tmd_client_recommendation_reason_other' => 'string',
        'created_at'                             => 'datetime',
        'updated_at'                             => 'datetime',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'bid_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            'bidLenders'  => 'bid-lenders',
            'validations' => null,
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

    public function bidLenders()
    {
        return $this->hasMany('\App\Models\Application\BidLender');
    }

    /**
     * Return validations attached.
     */
    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    public static function foreignKeyName()
    {
        return Bid::FOREIGN_KEY_NAME;
    }

    public function getFileUrlAttribute(): ?string
    {
        if (! isset($this->attributes['file_url']) || blank($this->attributes['file_url'])) {
            return null;
        }

        if (Storage::disk()->getAdapter() instanceof AwsS3Adapter) {
            return Storage::temporaryUrl($this->attributes['file_url'], now()->addMinutes(5), [
                'ResponseContentType' => 'application/pdf',
            ]);
        }

        return asset($this->attributes['file_url']);
    }

    public static function generatedPdfEvent()
    {
        return 'run.bid';
    }
}
