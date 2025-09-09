<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Casts;
use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Enums\CommercialLending\RepaymentType;
use App\Models\Model;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\CommercialScenarioFacilityCalculation;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read \App\Nodifi\Money\Money $additional_funds
 * @property-read \App\Nodifi\Money\Money $amount_financed
 * @property-read string $lender
 * @property-read \App\Nodifi\Money\Money $existing_monthly_repayment
 * @property-read \App\Nodifi\Money\Money $existing_annual_repayment
 * @property-read \App\Nodifi\Money\Money $existing_buffered_monthly_repayment
 * @property-read \App\Nodifi\Money\Money $existing_buffered_annual_repayment
 * @property-read \App\Nodifi\Money\Money $proposed_monthly_repayment
 * @property-read \App\Nodifi\Money\Money $proposed_annual_repayment
 * @property-read \App\Nodifi\Money\Money $proposed_buffered_monthly_repayment
 * @property-read \App\Nodifi\Money\Money $proposed_buffered_annual_repayment
 * @property-read \App\Nodifi\Money\Money $proposed_annual_estimated_interest_paid
 */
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
        'use_of_funds' => 'string',

        'existing_lender' => 'string',
        'existing_product' => Product::class,
        'existing_amount_financed' => Casts\Money::class,
        'existing_term' => 'integer',
        'existing_repayment_type' => RepaymentType::class,
        'existing_interest_rate' => 'double',
        'existing_interest_rate_buffer' => 'double',
        'existing_loan_reference' => 'string',
        'existing_has_manual_repayments_calculation' => 'boolean',
        'existing_manual_monthly_repayment' => Casts\Money::class,
        'existing_manual_annual_repayment' => Casts\Money::class,
        'existing_manual_buffered_monthly_repayment' => Casts\Money::class,
        'existing_manual_buffered_annual_repayment' => Casts\Money::class,

        'proposed_lender' => 'string',
        'proposed_product' => Product::class,
        'proposed_amount_financed' => Casts\Money::class,
        'proposed_term' => 'integer',
        'proposed_repayment_type' => RepaymentType::class,
        'proposed_interest_rate' => 'double',
        'proposed_interest_rate_buffer' => 'double',
        'proposed_has_manual_repayments_calculation' => 'boolean',
        'proposed_manual_monthly_repayment' => Casts\Money::class,
        'proposed_manual_annual_repayment' => Casts\Money::class,
        'proposed_manual_buffered_monthly_repayment' => Casts\Money::class,
        'proposed_manual_buffered_annual_repayment' => Casts\Money::class,
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\CommercialScenario, $this>
     */
    public function commercialScenario(): BelongsTo
    {
        return $this->belongsTo(CommercialScenario::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\CommercialScenarioEntity, $this>
     */
    public function commercialScenarioEntity(): BelongsTo
    {
        return $this->belongsTo(CommercialScenarioEntity::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\CommercialScenarioSecurity, $this>
     */
    public function commercialScenarioSecurities(): BelongsToMany
    {
        return $this
            ->belongsToMany(
                related: CommercialScenarioSecurity::class,
                table: 'commercial_scenario_facilities_securities',
            )
            ->orderBy('created_at');
    }

    public function hasExistingFinancials(): bool
    {
        return $this->type->hasExistingFinancials();
    }

    public function hasProposedFinancials(): bool
    {
        return $this->type->hasProposedFinancials();
    }

    public function additionalFunds(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->type) {
                FacilityType::New => $this->proposed_amount_financed,
                FacilityType::ExistingToBeUpdated => $this->existingToBeUpdatedAdditionalFunds(),
                default => Money::make(0)
            }
        );
    }

    public function amountFinanced(): Attribute
    {
        return Attribute::get(
            fn () => $this->hasProposedFinancials()
                ? $this->proposed_amount_financed
                : $this->existing_amount_financed
        );
    }

    public function lender(): Attribute
    {
        return Attribute::get(
            fn () => $this->hasProposedFinancials()
                ? $this->proposed_lender
                : $this->existing_lender
        );
    }

    protected function existingMonthlyRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->existing_has_manual_repayments_calculation)
                ? $this->existing_manual_monthly_repayment
                : CommercialScenarioFacilityCalculation::forExistingFacility($this)->actualMonthlyRepayment()
        );
    }

    protected function existingAnnualRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->existing_has_manual_repayments_calculation)
                ? $this->existing_manual_annual_repayment
                : CommercialScenarioFacilityCalculation::forExistingFacility($this)->actualAnnualRepayment()
        );
    }

    protected function existingBufferedMonthlyRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->existing_has_manual_repayments_calculation)
                ? $this->existing_manual_buffered_monthly_repayment
                : CommercialScenarioFacilityCalculation::forExistingFacility($this)->bufferMonthlyRepayment()
        );
    }

    protected function existingBufferedAnnualRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->existing_has_manual_repayments_calculation)
                ? $this->existing_manual_buffered_annual_repayment
                : CommercialScenarioFacilityCalculation::forExistingFacility($this)->bufferAnnualRepayment()
        );
    }

    protected function proposedMonthlyRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->proposed_has_manual_repayments_calculation)
                ? $this->proposed_manual_monthly_repayment
                : CommercialScenarioFacilityCalculation::forProposedFacility($this)->actualMonthlyRepayment()
        );
    }

    protected function proposedAnnualRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->proposed_has_manual_repayments_calculation)
                ? $this->proposed_manual_annual_repayment
                : CommercialScenarioFacilityCalculation::forProposedFacility($this)->actualAnnualRepayment()
        );
    }

    protected function proposedBufferedMonthlyRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->proposed_has_manual_repayments_calculation)
                ? $this->proposed_manual_buffered_monthly_repayment
                : CommercialScenarioFacilityCalculation::forProposedFacility($this)->bufferMonthlyRepayment()
        );
    }

    protected function proposedBufferedAnnualRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->proposed_has_manual_repayments_calculation)
                ? $this->proposed_manual_buffered_annual_repayment
                : CommercialScenarioFacilityCalculation::forProposedFacility($this)->bufferAnnualRepayment()
        );
    }

    protected function proposedAnnualEstimatedInterestPaid(): Attribute
    {
        return Attribute::make(
            get: fn () => CommercialScenarioFacilityCalculation::forProposedFacility($this)->actualAnnualEstimatedInterestPaid(),
        );
    }

    // A valid state is that an existing facility may be updated with less funds,
    // in this case there are no "additional funds" as this will produce a negative number.
    private function existingToBeUpdatedAdditionalFunds(): Money
    {
        $existingAmountFinanced = $this->existing_amount_financed ?: Money::make(0);
        $proposedAmountFinanced = $this->proposed_amount_financed ?: Money::make(0);

        return $proposedAmountFinanced->minus($existingAmountFinanced)->isGreaterThan(0)
            ? $proposedAmountFinanced->minus($existingAmountFinanced)
            : Money::make(0);
    }
}
