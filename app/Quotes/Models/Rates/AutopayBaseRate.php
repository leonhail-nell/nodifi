<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Enums\YesNo;
use App\Quotes\Enums\BrokerType;
use App\Quotes\Enums\LoanType;
use App\Quotes\Institutions\Autopay\Enums\CreditScoreRange;
use App\Quotes\Institutions\Autopay\Enums\LoanToValueRatio;
use App\Quotes\Institutions\Autopay\Enums\VehicleAgeRange;
use App\Quotes\Models\Model;
use Illuminate\Database\Eloquent\Builder;

class AutopayBaseRate extends Model
{
    protected $casts = [
        'broker_type' => BrokerType::class,
        'has_property' => 'boolean',
        'credit_score' => CreditScoreRange::class,
        'age' => VehicleAgeRange::class,
        'lvr' => LoanToValueRatio::class,
        'rate' => 'double',
    ];

    public function scopeAssetBroker(Builder $query): void
    {
        $query
            ->whereNotNull('broker_type')
            ->where('broker_type', BrokerType::AssetBroker);
    }

    public function scopeCommercial(Builder $query): void
    {
        $query
            ->whereNotNull('loan_type')
            ->where('loan_type', LoanType::Commercial);
    }

    public function scopeForBrokerType(Builder $query, BrokerType $brokerType): void
    {
        $query->when(
            $brokerType === BrokerType::AssetBroker,
            fn ($query) => $this->scopeAssetBroker($query),
            fn ($query) => $this->scopeMortgageBroker($query)
        );
    }

    public function scopeMortgageBroker(Builder $query): void
    {
        $query
            ->whereNotNull('broker_type')
            ->where('broker_type', BrokerType::MortgageBroker);
    }

    public function scopeHasProperty(Builder $query, bool $isPropertyOwner): void
    {
        $query
            ->whereNotNull('has_property')
            ->where('has_property', $isPropertyOwner);
    }
}
