<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\PartTree\PartTree;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read \App\Nodifi\Money\Money $existing_amount_financed
 * @property-read \App\Nodifi\Money\Money $existing_monthly_repayment
 * @property-read \App\Nodifi\Money\Money $existing_annual_repayment
 * @property-read \App\Nodifi\Money\Money $existing_buffered_monthly_repayment
 * @property-read \App\Nodifi\Money\Money $proposed_amount_financed
 * @property-read \App\Nodifi\Money\Money $proposed_annual_repayment
 * @property-read \App\Nodifi\Money\Money $proposed_monthly_repayment
 * @property-read \App\Nodifi\Money\Money $proposed_buffered_monthly_repayment
 * @property-read \App\Nodifi\Money\Money $proposed_annual_estimated_interest_paid
 * @property-read \App\Models\Application\Business|\App\Models\Application\Person|null $entity
 * @property-read int $total_facilities
 */
class CommercialScenarioEntity extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    protected $casts = [
        'id' => 'string',
        'commercial_scenario_id' => 'string',
        'business_id' => 'string',
        'person_id' => 'string',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\CommercialScenario, $this>
     */
    public function commercialScenario(): BelongsTo
    {
        return $this->belongsTo(CommercialScenario::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Business, $this>
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Person, $this>
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function isInPartTree(): bool
    {
        return PartTree::make($this->commercialScenario->application)->has($this->business);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\CommercialScenarioFacility, $this>
     */
    public function commercialScenarioFacilities(): HasMany
    {
        return $this->hasMany(CommercialScenarioFacility::class)->orderBy('created_at');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\CommercialScenarioSecurity, $this>
     */
    public function commercialScenarioSecurities(): HasMany
    {
        return $this->hasMany(CommercialScenarioSecurity::class)->orderBy('created_at');
    }

    protected function entity(): Attribute
    {
        return Attribute::get(
            fn () => $this->business ?? $this->person,
        );
    }

    protected function existingAmountFinanced(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make(0)->add(...$this
                ->commercialScenarioFacilities
                ->filter->hasExistingFinancials()
                ->map->existing_amount_financed
                ->filter()
            )
        );
    }

    protected function existingMonthlyRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make(0)->add(...$this
                ->commercialScenarioFacilities
                ->filter->hasExistingFinancials()
                ->map->existing_monthly_repayment
            )
        );
    }

    protected function existingAnnualRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make(0)->add(...$this
                ->commercialScenarioFacilities
                ->filter->hasExistingFinancials()
                ->map->existing_annual_repayment
            )
        );
    }

    protected function existingBufferedMonthlyRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make(0)->add(...$this
                ->commercialScenarioFacilities
                ->filter->hasExistingFinancials()
                ->map->existing_buffered_monthly_repayment
            )
        );
    }

    protected function proposedAmountFinanced(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make(0)->add(...$this
                ->commercialScenarioFacilities
                ->filter->hasProposedFinancials()
                ->map->proposed_amount_financed
                ->filter()
            )
        );
    }

    protected function proposedMonthlyRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make(0)->add(...$this
                ->commercialScenarioFacilities
                ->filter->hasProposedFinancials()
                ->map->proposed_monthly_repayment
            )
        );
    }

    protected function proposedAnnualRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make(0)->add(...$this
                ->commercialScenarioFacilities
                ->filter->hasProposedFinancials()
                ->map->proposed_annual_repayment
            )
        );
    }

    protected function proposedAnnualEstimatedInterestPaid(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make(0)->add(...$this
                ->commercialScenarioFacilities
                ->filter->hasProposedFinancials()
                ->map->proposed_annual_estimated_interest_paid
            )
        );
    }

    protected function proposedBufferedMonthlyRepayment(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make(0)->add(...$this
                ->commercialScenarioFacilities
                ->filter->hasProposedFinancials()
                ->map->proposed_buffered_monthly_repayment
            )
        );
    }

    protected function totalFacilities(): Attribute
    {
        return Attribute::make(
            get: fn () => $this
                ->commercialScenarioFacilities->count()
        );
    }
}
