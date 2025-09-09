<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Enums\DataSource;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Collection;

/**
 * @property-read string|null $name
 * @property-read string $description
 * @property-read \DateTimeImmutable $created_at
 */
class Calculator extends Model
{
    use CastsEnums;
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'user_id' => 'string',
        'type' => CalculatorType::class,
        'aggregate_children' => 'array',
        'input' => CalculatorInput::class,
        'data_source' => DataSource::class,
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\AmortisationSchedule, $this>
     */
    public function amortisationSchedule(): HasMany
    {
        return $this->hasMany(AmortisationSchedule::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\FinancialAnalysis, $this>
     */
    public function analysis(): HasOne
    {
        return $this->hasOne(FinancialAnalysis::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\ApplicationQuote, $this>
     */
    public function applicationQuote(): HasOne
    {
        return $this->hasOne(ApplicationQuote::class, 'loan_calculator_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Business, $this>
     */
    public function businesses(): MorphToMany
    {
        return $this->morphedByMany(Business::class, 'calculatable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Person, $this>
     */
    public function people(): MorphToMany
    {
        return $this->morphedByMany(Person::class, 'calculatable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isAggregateRoot(): bool
    {
        return ! empty($this->aggregate_children);
    }

    public function isFinancialScorecard(): bool
    {
        return $this->type === CalculatorType::FinancialScorecard;
    }

    public function isAmortisationCalculator(): bool
    {
        return $this->type === CalculatorType::AmortisationCalculator;
    }

    public function isBusinessActivityStatement(): bool
    {
        return $this->type === CalculatorType::BusinessActivityStatement;
    }

    public function isStatementOfPosition(): bool
    {
        return $this->type === CalculatorType::StatementOfPosition;
    }

    public function isPropertyDevelopmentFundingWorksheet(): bool
    {
        return $this->type === CalculatorType::PropertyDevelopmentFundingWorksheet;
    }

    public function isWeightedAverageLeaseExpiry(): bool
    {
        return $this->type === CalculatorType::WeightedAverageLeaseExpiry;
    }

    public function isForApplication(): bool
    {
        return ! ($this->isForPerson() || $this->isForBusiness());
    }

    public function isForBusiness(): bool
    {
        return $this->businesses->isNotEmpty();
    }

    public function isForPerson(): bool
    {
        return $this->people->isNotEmpty();
    }

    public function isForLoan(): bool
    {
        return is_null($this->applicationQuote) && ! is_null($this->application);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<\App\Models\Application\Calculator>
     */
    public function children(): Collection
    {
        if (! $this->isAggregateRoot()) {
            return collect();
        }

        return $this->newModelQuery()
            ->financialScorecards()
            ->whereIn('id', $this->aggregate_children)
            ->get();
    }

    public function parent(): ?Calculator
    {
        return $this->newModelQuery()
            ->financialScorecards()
            ->forApplication(Application::make()->forceFill(['id' => $this->application_id]))
            ->whereJsonContains('aggregate_children', $this->id)
            ->first();
    }

    public function shouldAggregate(): bool
    {
        return $this->isFinancialScorecard() && $this->isForApplication();
    }

    public function scopeAggregateRoot(Builder $query): void
    {
        $query->whereNotNull('aggregate_children');
    }

    public function scopeAmortisationSchedule(Builder $query)
    {
        $query->where('type', CalculatorType::AmortisationCalculator);
    }

    public function scopeForLoan(Builder $query)
    {
        $query->doesntHave('applicationQuote');
    }

    public function scopeFinancialScorecards(Builder $query)
    {
        $query->where('type', CalculatorType::FinancialScorecard);
    }

    public function scopeForApplication(Builder $query, Application $application)
    {
        $query->where('application_id', $application->id);
    }

    public function scopeForConsolidatedGroup(Builder $query)
    {
        $query
            ->whereNotNull('application_id')
            ->whereDoesntHave('businesses')
            ->whereDoesntHave('people');
    }

    public function scopeForBusinesses(Builder $query, Business|string ...$businesses)
    {
        $isBusinessArray = ! empty($businesses) && $businesses[0] instanceof Business;

        $query->whereHas(
            'businesses',
            fn (Builder $query) => $query->whereIn(
                'calculatable_id',
                $isBusinessArray
                    ? collect($businesses)->pluck('id')
                    : $businesses
            )
        );
    }

    public function scopeAccessible(Builder $query, User $user)
    {
        $query->whereHas(
            'user',
            fn ($query) => $query->active()->accessible($user)
        );
    }

    public function scopeStandalone(Builder $query)
    {
        $query->whereDoesntHave('application');
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->people
                ->concat($this->businesses)
                ->filter(fn ($entity) => ! empty($entity->name))
                ->map(fn ($entity) => $entity->name)
                ->implode(', ')
        );
    }
}
