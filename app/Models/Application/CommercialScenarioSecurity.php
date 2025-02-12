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

    public function commercialScenario(): BelongsTo
    {
        return $this->belongsTo(CommercialScenario::class);
    }

    public function commercialScenarioEntity(): BelongsTo
    {
        return $this->belongsTo(CommercialScenarioEntity::class);
    }

    public function businesses(): BelongsToMany
    {
        return $this->belongsToMany(Business::class, 'commercial_scenario_securities_owners_businesses');
    }

    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'commercial_scenario_securities_owners_people');
    }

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
