<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Calculators\CalculatorType;
use App\Calculators\Data\CalculatorInput;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'person_id' => 'string',
        'business_id' => 'string',
        'type' => CalculatorType::class,
        'input' => CalculatorInput::class,
    ];

    protected $guarded = [];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->person?->name ?: $this->business?->name
        );
    }

    public function scopeFinancialScorecards(Builder $query)
    {
        $query->where('type', CalculatorType::FinancialScorecard);
    }

    public function scopeForApplication(Builder $query, Application $application)
    {
        $query->where('application_id', $application->id);
    }

    public function scopeForBusinesses(Builder $query, Business ...$businesses)
    {
        $query->whereIn('business_id', array_map(
            fn ($business) => $business->id,
            $businesses
        ));
    }

    public function isForApplication(): bool
    {
        return ! ($this->isForPerson() || $this->isForBusiness());
    }

    public function isForBusiness(): bool
    {
        return filled($this->business_id);
    }

    public function isForPerson(): bool
    {
        return filled($this->person_id);
    }
}
