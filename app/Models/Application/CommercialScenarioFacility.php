<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Casts\Money;
use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Enums\CommercialLending\RepaymentType;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommercialScenarioFacility extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [
        'id',
    ];

    protected $casts = [
        'id' => 'integer',
        'key' => 'string',
        'type' => FacilityType::class,
        'lender' => 'string',
        'product' => Product::class,
        'existing_loan_amount' => Money::class,
        'existing_loan_repayment' => Money::class,
        'proposed_loan_amount' => Money::class,
        'proposed_loan_repayment' => Money::class,
        'amount_required' => Money::class,
        'term' => 'integer',
        'repayment_type' => RepaymentType::class,
        'interest_rate' => 'double',
        'interest_rate_buffer' => 'double',
        'loan_reference' => 'string',
        'use_of_funds' => 'string',
        'has_manual_repayments_calculation' => 'boolean',
        'manual_actual_monthly_repayment' => Money::class,
        'manual_actual_annual_repayment' => Money::class,
        'manual_buffered_monthly_repayment' => Money::class,
        'manual_buffered_annual_repayment' => Money::class,
    ];

    public function commercialScenario(): BelongsTo
    {
        return $this->belongsTo(CommercialScenario::class);
    }

    public function commercialScenarioEntity(): BelongsTo
    {
        return $this->belongsTo(CommercialScenarioEntity::class);
    }

    public function commercialScenarioSecurities(): BelongsToMany
    {
        return $this->belongsToMany(
            related: CommercialScenarioSecurity::class,
            table: 'commercial_scenario_facilities_securities',
        );
    }
}
