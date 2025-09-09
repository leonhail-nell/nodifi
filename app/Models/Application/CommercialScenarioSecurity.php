<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read string|null $owner_names
 */
class CommercialScenarioSecurity extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [
        'id',
    ];

    protected $casts = [
        'id' => 'integer',
        'key' => 'string',
        'description' => 'string',
        'comments' => 'string',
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
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Business, $this>
     */
    public function businesses(): BelongsToMany
    {
        return $this->belongsToMany(Business::class, 'commercial_scenario_securities_owners_businesses');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Person, $this>
     */
    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'commercial_scenario_securities_owners_people');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\CommercialScenarioFacility, $this>
     */
    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(
            related: CommercialScenarioFacility::class,
            table: 'commercial_scenario_facilities_securities',
        );
    }

    public function secures(): BelongsToMany
    {
        return $this->facilities();
    }

    protected function ownerNames(): Attribute
    {
        return Attribute::get(fn () => $this
            ->businesses->map(fn (Business $business) => $business->display_name)
            ->concat($this->people->map(fn (Person $person) => $person->display_name))
            ->join(', ')
        );
    }
}
