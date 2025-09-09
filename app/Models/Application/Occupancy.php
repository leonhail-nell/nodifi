<?php

namespace App\Models\Application;

use App\DataTransferObjects\Lender\Occupancy as LenderOccupancy;
use App\Models\Application\Concerns\ExternallyIdentifiable;
use App\Models\Concerns\CalculatesAge;
use App\Models\Model;
use App\Nodifi\Enum\Values\ResidentialCategory;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\State;
use Carbon\CarbonInterval;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Date;

/**
 * @property-read \Carbon\CarbonInterval $duration
 * @property-read int $duration_in_months
 * @property-read int $months_active
 */
class Occupancy extends Model
{
    use CalculatesAge;
    use ExternallyIdentifiable;
    use HasFactory;
    use HasSnowflakes;

    public const OCCUPANCY_CURRENT = 'Current';

    public const OCCUPANCY_PREVIOUS = 'Previous';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'occupancy_id';

    // default `type`
    public $type = 'occupancies';

    // base `route`
    public $baseRoute = 'occupancies';

    /** @var list<string> */
    protected $fillable = [
        'start_date',
        'end_date',
        'residential_situation',
        'residential_category',
        'occupancy_situation',
        'estimated_term_in_months',
        'lender_pepper_is_mailing_residential',
        'lender',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'person_id' => 'string',
        'address_id' => 'string',
        'start_date' => 'datetime:Y-m-d',
        'end_date' => 'datetime:Y-m-d',
        'residential_situation' => 'string',
        'residential_category' => 'string',
        'occupancy_situation' => 'string',
        'estimated_term_in_months' => 'integer',
        'lender_pepper_is_mailing_residential' => 'integer',
        'lender' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Occupancy::FOREIGN_KEY_NAME;
    }

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            'address' => null,
            'validations' => null,
            'person' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Address, $this>
     */
    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Validation, $this>
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Person, $this>
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function isCurrent(): bool
    {
        return $this->occupancy_situation === static::OCCUPANCY_CURRENT;
    }

    public function isPrevious(): bool
    {
        return $this->occupancy_situation === static::OCCUPANCY_PREVIOUS;
    }

    public function isRental(): bool
    {
        // This is an invalid state, but we should guard against it
        if (ResidentialCategory::tryFrom($this->residential_category)?->equals(ResidentialCategory::renting()) === true) {
            return true;
        }

        return in_array(ResidentialSituation::tryFrom($this->residential_situation), [
            ResidentialSituation::renterAgent(),
            ResidentialSituation::renterPrivate(),
        ]);
    }

    public function scopeCurrent($query): void
    {
        $query->where('occupancy_situation', static::OCCUPANCY_CURRENT);
    }

    public function scopePrevious($query): void
    {
        $query->where('occupancy_situation', static::OCCUPANCY_PREVIOUS);
    }

    public function getYearsAttribute(): int
    {
        return $this->diffDates($this->start_date, $this->end_date);
    }

    public function getMonthsAttribute(): int
    {
        return $this->diffDates($this->start_date, $this->end_date ?: Date::now(), true);
    }

    public function getTotalMonthsAttribute(): int
    {
        return $this->diffDatesAsMonths($this->start_date, $this->end_date ?: Date::now());
    }

    public function isMortgageOwnOutright(): bool
    {
        return in_array(ResidentialSituation::tryFrom($this->residential_situation), [
            ResidentialSituation::mortgageOwnerOccupied(),
            ResidentialSituation::ownOutright(),
        ]);
    }

    public function isOutsideAustalia(): bool
    {
        return State::tryFrom($this->address?->state)?->value === State::outsideAustralia()->value;
    }

    protected function durationInMonths(): Attribute
    {
        return Attribute::make(
            get: fn () => (int) round(Date::parse($this->end_date)->diffInMonths(
                Date::parse($this->start_date),
                absolute: true
            ))
        );
    }

    protected function monthsActive(): Attribute
    {
        return Attribute::make(
            get: fn () => (int) Date::parse($this->end_date)->diffInMonths(
                Date::parse($this->start_date),
                absolute: true
            )
        );
    }

    protected function lender(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): LenderOccupancy => LenderOccupancy::fromLenderField($attributes),
            set: fn (LenderOccupancy|array|null $value) => [
                'lender' => $value ? json_encode((array) $value) : $value,
            ]
        );
    }

    protected function duration(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                filled($this->start_date) && filled($this->end_date) => CarbonInterval::make(
                    $this->start_date->diff($this->end_date)
                ),
                filled($this->start_date) && $this->isCurrent() => CarbonInterval::make(
                    $this->start_date->diff(Date::now())
                ),
                default => CarbonInterval::years(0),
            },
        );
    }
}
