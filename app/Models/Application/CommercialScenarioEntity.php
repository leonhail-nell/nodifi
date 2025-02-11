<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Data\CommercialScenarios\FacilityData;
use App\Data\CommercialScenarios\SecurityData;
use App\Models\Model;
use App\Nodifi\Support\PartTree\PartTree;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Spatie\LaravelData\DataCollection;

/**
 * @property-read \Spatie\LaravelData\DataCollection<array-key, \App\Data\CommercialScenarios\FacilityData> $facilities
 * @property-read \Spatie\LaravelData\DataCollection<array-key, \App\Data\CommercialScenarios\SecurityData> $securities
 */
class CommercialScenarioEntity extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    protected $fillable = [
        'facilities',
        'securities',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'commercial_scenario_id' => 'string',
        'business_id' => 'string',
        'securities' => DataCollection::class.':'.SecurityData::class.',default',
        'facilities' => DataCollection::class.':'.FacilityData::class.',default',
    ];

    public function commercialScenario(): BelongsTo
    {
        return $this->belongsTo(CommercialScenario::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function isInPartTree(): bool
    {
        return PartTree::make($this->commercialScenario->application)->has($this->business);
    }

    public function commercialScenarioFacilities(): HasMany
    {
        return $this->hasMany(CommercialScenarioFacility::class);
    }

    public function commercialScenarioSecurities(): HasMany
    {
        return $this->hasMany(CommercialScenarioSecurity::class);
    }

    public function facilitiesWithPrettyKeys(): Collection
    {
        return collect(
            $this
                ->facilities
                ->map(fn ($facility, $index) => $this
                    ->securityMappings()
                    ->reduce(fn ($facility, $newKey, $oldKey) => $facility->replaceSecurity($oldKey, $newKey), $facility)
                    ->withKey(sprintf('F%s', $index + 1))
                )
                ->toCollection()
        );
    }

    public function securitiesWithPrettyKeys(): Collection
    {
        return collect(
            $this
                ->securities
                ->map(fn ($security) => $security->withKey(
                    $this->securityMappings()->get($security->key)
                ))
                ->toCollection()
        );
    }

    protected function facilities(): Attribute
    {
        return Attribute::make(
            get: fn () => new DataCollection(
                dataClass: FacilityData::class,
                items: $this->commercialScenarioFacilities->map(FacilityData::fromCommercialScenarioFacility(...))
            ),
        );
    }

    protected function securities(): Attribute
    {
        return Attribute::make(
            get: fn () => new DataCollection(
                dataClass: SecurityData::class,
                items: $this->commercialScenarioSecurities->map(SecurityData::fromCommercialScenarioSecurity(...))
            ),
        );
    }

    private function securityMappings(): Collection
    {
        // Remaps the keys of each security to S1, S2, etc...
        return collect($this->securities->toCollection())
            ->mapWithKeys(
                fn ($security, $index) => [$security->key => sprintf('S%s', $index + 1)]
            );
    }
}
