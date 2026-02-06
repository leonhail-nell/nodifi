<?php

namespace App\Models\Application;

use App\Data\FullAddress;
use App\DataTransferObjects\Lender\Address as LenderAddress;
use App\Models\Application\Concerns\ExternallyIdentifiable;
use App\Models\Model;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\State;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

/**
 * @property \App\DataTransferObjects\Lender\Address $lender
 * @property string|null $street_number
 * @property-read string|null $street_number_raw
 * @property string|null $unit_number
 * @property string $complete
 */
class Address extends Model
{
    use ExternallyIdentifiable;
    use HasFactory;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'address_id';

    // default `type`
    public $type = 'addresses';

    // base `route`
    public $baseRoute = 'addresses';

    /** @var list<string> */
    protected $fillable = [
        'street_number',
        'street_name',
        'street_type',
        'suburb',
        'state',
        'postcode',
        'country',
        'location_id',
        'lender',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'street_number' => 'string',
        'street_name' => 'string',
        'street_type' => 'string',
        'suburb' => 'string',
        'state' => 'string',
        'postcode' => 'string',
        'country' => 'string',
        'location_id' => 'string',
        'lender' => 'array',
        'address_line_1' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Address::FOREIGN_KEY_NAME;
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
            'location' => null,
            'businesses' => null,
            'references' => null,
            'assets' => null,
            'expenses' => null,
            'incomes' => null,
            'occupancies' => null,
            'validations' => null,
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
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Location, $this>
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Business, $this>
     */
    public function businesses(): MorphToMany
    {
        return $this->morphedByMany(Business::class, 'addressable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Reference, $this>
     */
    public function references(): HasMany
    {
        return $this->hasMany(Reference::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Asset, $this>
     */
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Expense, $this>
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Income, $this>
     */
    public function incomes(): HasMany
    {
        return $this->hasMany(Income::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Occupancy, $this>
     */
    public function occupancies(): HasMany
    {
        return $this->hasMany(Occupancy::class);
    }

    /**
     * Return validations attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Validation, $this>
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    public function getStreetAttribute(): string
    {
        return trim(vsprintf('%s %s', [
            $this->street_name,
            $this->street_type,
        ]));
    }

    public function getAddressLine1Attribute(): string
    {
        return (new Stringable())
            ->when(filled($this->unit_number), fn (Stringable $string) => $string->append("{$this->unit_number}/"))
            ->when(filled($this->street_number), fn (Stringable $string) => $string->append($this->street_number))
            ->append(" {$this->street_name} {$this->street_type}")
            ->squish()
            ->toString();
    }

    public function getAddressLine2Attribute(): string
    {
        return str(collect([
            $this->suburb,
            $this->state,
            $this->postcode,
            Country::tryFromNull($this->country)?->isAustralia() ? '' : $this->country,
        ])->filter()->join(', '))
            ->squish();
    }

    public function fullAddress(): string
    {
        return (string) FullAddress::from($this);
    }

    public function isOutsideAustralia(): bool
    {
        if (is_null($state = State::tryFrom($this->state))) {
            return true;
        }

        return $state->equals(State::outsideAustralia()) || Country::outsideAustralia($this->country);
    }

    protected function complete(): Attribute
    {
        return Attribute::get(fn () => Str::of(vsprintf('%s %s %s %s %s', [
            $this->address_line_1,
            $this->suburb,
            $this->state,
            $this->postcode,
            Country::tryFromNull($this->country)?->isAustralia() ? '' : $this->country,
        ]))->squish()->toString());
    }

    protected function streetNumber(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => Str::contains($value ?: '', '/')
                ? Str::of($value)->split('/[\s\/]+/')->last()
                : $value,
        );
    }

    /**
     * In the `street_number` accessor, we are stripping out any Unit types and numbers. The issue with this is
     * that the frontend assumes that this will include the unit type and number.
     *
     * This accessor exists to provide access to the underlying data in the database column.
     */
    protected function streetNumberRaw(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => (string) ($this->attributes['street_number'] ?? null),
        );
    }

    protected function unitNumber(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Str::contains(($streetNumber = data_get($this->attributes, 'street_number') ?: ''), '/')
                ? Str::of($streetNumber)->split('/[\s\/]+/')->first()
                : null
        );
    }

    protected function lender(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): LenderAddress => LenderAddress::fromLenderField($attributes),
            set: fn (LenderAddress|array|null $value) => [
                'lender' => $value ? json_encode((array) $value) : $value,
            ]
        );
    }
}
