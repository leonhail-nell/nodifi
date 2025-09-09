<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Model;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\LaravelData\DataCollection;

/**
 * @property-read \Spatie\LaravelData\DataCollection<\App\ReferralHubs\Data\ReferralFees\FlatFeeData|\App\ReferralHubs\Data\ReferralFees\PercentageFeeData>|null $fees
 */
class ReferralHubAgreementFee extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'referral_hub_agreement_id' => 'string',
        'loan_type' => ReferralHubLoanType::class,
        'fee_type' => ReferralHubFeeType::class,
        'flat_fees' => DataCollection::class.':'.FlatFeeData::class,
        'percentage_fees' => DataCollection::class.':'.PercentageFeeData::class,
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\ReferralHubAgreement, $this>
     */
    public function agreement(): BelongsTo
    {
        return $this->belongsTo(ReferralHubAgreement::class);
    }

    protected function fees(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->fee_type) {
                ReferralHubFeeType::FlatFee => $this->flat_fees,
                ReferralHubFeeType::Percentage => $this->percentage_fees,
            }
        );
    }
}
