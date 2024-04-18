<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * @property-read string|null $name
 */
class Calculator extends Model
{
    use CastsEnums;
    use HasFactory;
    use HasSnowflakes;

    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'type' => CalculatorType::class,
        'aggregate_children' => 'array',
        'input' => CalculatorInput::class,
    ];

    protected $guarded = [];

    public function analysis(): HasOne
    {
        return $this->hasOne(FinancialAnalysis::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function businesses(): MorphToMany
    {
        return $this->morphedByMany(Business::class, 'calculatable');
    }

    public function people(): MorphToMany
    {
        return $this->morphedByMany(Person::class, 'calculatable');
    }

    public function isFinancialScorecard(): bool
    {
        return $this->type === CalculatorType::FinancialScorecard;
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

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->people->first()?->name ?: $this->businesses->first()?->name
        );
    }
}
