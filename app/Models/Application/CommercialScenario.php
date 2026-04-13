<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Model;
use App\Nodifi\Money\Money;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;

/**
 * @property-read Collection<array-key, CommercialScenarioFacility> $sources_of_additional_funds
 * @property-read Money $total_additional_funds
 * @property-read Money $total_amount_financed
 * @property-read Money $total_existing_amount_financed
 * @property-read Money $total_existing_monthly_repayment
 * @property-read Money $total_proposed_amount_financed
 * @property-read Money $total_proposed_monthly_repayment
 * @property-read Collection<array-key, Calculator> $debt_servicing_financial_scorecards
 * @property-read int $total_facility_count
 * @property-read Collection<array-key, CommercialScenarioFacility> $facilities
 */
class CommercialScenario extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'name',
        'description',
        'security_comments',
        'proposed_credit_conditions',
        'proposed_pricing',
        'recommendations',
        'debt_servicing_method',
        'is_primary',
    ];

    /**
     * @return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return HasMany<CommercialScenarioEntity, $this>
     */
    public function commercialScenarioEntities(): HasMany
    {
        return $this->hasMany(CommercialScenarioEntity::class);
    }

    /**
     * @return BelongsToMany<Business, $this>
     */
    public function businesses(): BelongsToMany
    {
        return $this->belongsToMany(Business::class, 'commercial_scenario_debt_servicing_entity');
    }

    /**
     * @return BelongsToMany<Person, $this>
     */
    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'commercial_scenario_debt_servicing_entity');
    }

    /**
     * @return HasMany<CommercialScenarioSecurity, $this>
     */
    public function commercialScenarioSecurities(): HasMany
    {
        return $this->hasMany(CommercialScenarioSecurity::class)->orderBy('created_at');
    }

    public function sourcesOfAdditionalFunds(): Attribute
    {
        return Attribute::get(fn () => $this
            ->commercialScenarioEntities
            ->flatMap(fn (CommercialScenarioEntity $entity) => $entity
                ->commercialScenarioFacilities
                ->reject(fn (CommercialScenarioFacility $facility) => $facility->additional_funds->isZero())
            )
        );
    }

    public function totalAdditionalFunds(): Attribute
    {
        return Attribute::get(fn () => Money::make(
            $this
                ->sources_of_additional_funds
                ->sum(fn ($facility) => $facility->additional_funds->toFloat())
        ));
    }

    public function totalAmountFinanced(): Attribute
    {
        return Attribute::get(fn () => Money::make(
            $this
                ->sources_of_additional_funds
                ->sum(fn ($facility) => $facility->amount_financed->toFloat())
        ));
    }

    public function totalExistingAmountFinanced(): Attribute
    {
        return Attribute::get(fn () => Money::make(0)->add(...$this
            ->commercialScenarioEntities
            ->map->existing_amount_financed
        ));
    }

    public function totalExistingMonthlyRepayment(): Attribute
    {
        return Attribute::get(fn () => Money::make(0)->add(...$this
            ->commercialScenarioEntities
            ->map->existing_monthly_repayment
        ));
    }

    public function totalProposedAmountFinanced(): Attribute
    {
        return Attribute::get(fn () => Money::make(0)->add(...$this
            ->commercialScenarioEntities
            ->map->proposed_amount_financed
        ));
    }

    public function totalProposedMonthlyRepayment(): Attribute
    {
        return Attribute::get(fn () => Money::make(0)->add(...$this
            ->commercialScenarioEntities
            ->map->proposed_monthly_repayment
        ));
    }

    public function totalFacilityCount(): Attribute
    {
        return Attribute::get(fn () => $this
            ->commercialScenarioEntities
            ->sum(fn ($entity) => $entity->commercialScenarioFacilities->count())
        );
    }

    public function scopePrimary(Builder $query)
    {
        return $query->where('is_primary', true);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'application_id' => 'string',
            'debt_servicing_method' => DebtServicingMethod::class,
            'is_primary' => 'boolean',
        ];
    }

    protected function debtServicingFinancialScorecards(): Attribute
    {
        return Attribute::get(fn () => $this
            ->people
            ->concat($this->businesses)
            ->map->financialScorecard()
            ->filter()
            ->values()
        );
    }
}
