<?php

namespace App\Models\Application;

use App\Contracts\Nameable;
use App\Models\Application\Concerns\ExternallyIdentifiable;
use App\Models\Application\Concerns\InteractsWithKinds;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

/**
 * @property-read string $description
 */
class Asset extends Model implements Nameable
{
    use CastsEnums;
    use ExternallyIdentifiable;
    use HasFactory;
    use HasSnowflakes;
    use InteractsWithKinds;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'asset_id';

    // default `type`
    public $type = 'assets';

    // base `route`
    public $baseRoute = 'assets';

    /** @var list<string> */
    protected $fillable = [
        'kind_id',
        'address_id',
        'asset_description',
        'asset_value',
        'bank_account_name',
        'bank_account_number',
        'bsb_number',
        'being_refinanced',
        'being_sold_traded',
        'covered_by_insurance',
        'description_other',
        'financial_institution',
        'make',
        'model',
        'other_institution',
        'year_of_manufacture',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'kind_id' => 'string',
        'address_id' => 'string',
        'asset_description' => 'string',
        'asset_value' => 'double',
        'bank_account_name' => 'string',
        'bank_account_number' => 'string',
        'bsb_number' => 'string',
        'being_refinanced' => 'string',
        'being_sold_traded' => 'string',
        'covered_by_insurance' => 'string',
        'description_other' => 'string',
        'financial_institution' => 'string',
        'make' => 'string',
        'model' => 'string',
        'other_institution' => 'string',
        'year_of_manufacture' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Asset::FOREIGN_KEY_NAME;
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
            'businesses' => null,
            'people' => null,
            'address' => null,
            'incomes' => null,
            'liabilities' => null,
            'expenses' => null,
            'kind' => null,
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Return Application attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Return businesses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Business, $this>
     */
    public function businesses(): MorphToMany
    {
        return $this->morphedByMany(Business::class, 'assetable');
    }

    /**
     * Return people attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Person, $this>
     */
    public function people(): MorphToMany
    {
        return $this->morphedByMany(Person::class, 'assetable');
    }

    /**
     * Return addresses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Address, $this>
     */
    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * Return incomes attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Income, $this>
     */
    public function incomes(): MorphToMany
    {
        return $this->morphedByMany(Income::class, 'assetable');
    }

    /**
     * Return liabilities attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Liability, $this>
     */
    public function liabilities(): MorphToMany
    {
        return $this->morphedByMany(Liability::class, 'assetable');
    }

    /**
     * Return expenses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Expense, $this>
     */
    public function expenses(): MorphToMany
    {
        return $this->morphedByMany(Expense::class, 'assetable');
    }

    /**
     * Return kinds attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Kind, $this>
     */
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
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

    public function getAssetKindAttribute(): ?Kinds\Asset
    {
        return $this->getEnum(Kinds\Asset::class, $this->kind_id);
    }

    public function isSavings(): bool
    {
        return in_array($this->kind_id, [
            Kinds\Asset::businessAccount(),
            Kinds\Asset::personalAccount(),
            Kinds\Asset::termDeposit(),
        ]);
    }

    public function isShares(): bool
    {
        return in_array($this->kind_id, [
            Kinds\Asset::shares(),
            Kinds\Asset::businessEquity(),
            Kinds\Asset::managedFunds(),
            Kinds\Asset::goodwillOfBusiness(),
        ]);
    }

    public function isSuperannuation(): bool
    {
        return $this->kind_id === Kinds\Asset::superannuation()->value;
    }

    public function isVehicle(): bool
    {
        return in_array(Kinds\Asset::tryFrom($this->kind?->parent?->name), [
            Kinds\Asset::vehicleMotor(),
            Kinds\Asset::vehicleOther(),
            Kinds\Asset::heavyVehicles(),
        ]);
    }

    public function isHomeContents(): bool
    {
        return $this->kind_id === Kinds\Asset::homeContents()->value;
    }

    public function isProperty(): bool
    {
        return in_array(Kinds\Asset::tryFrom($this->kind_id), [
            Kinds\Asset::investmentProperty(),
            Kinds\Asset::ownerOccupied(),
            Kinds\Asset::propertyOwnerOccupied(),
        ]);
    }

    public function isOther(): bool
    {
        return ! $this->isSavings()
            && ! $this->isShares()
            && ! $this->isSuperannuation()
            && ! $this->isVehicle()
            && ! $this->isHomeContents()
            && ! $this->isProperty();
    }

    public function isOtherInvestment(): bool
    {
        return in_array($this->kind_id, [
            Kinds\Asset::businessEquity(),
            Kinds\Asset::goodwillOfBusiness(),
            Kinds\Asset::managedFunds(),
            Kinds\Asset::shares(),
        ]);
    }

    public function name(): ?string
    {
        return vsprintf('%s%s', [
            $this->asset_kind->label,
            $this->address ? sprintf(' - %s', $this->address->address_line1) : null,
        ]);
    }

    public function isOwnerOccupied(): bool
    {
        return $this->kind_id === Kinds\Asset::ownerOccupied()->value;
    }

    public function isOutsideAustalia(): bool
    {
        return State::tryFrom($this->address?->state)?->value === State::outsideAustralia()->value;
    }

    public function monthlyExpensePayment(): float
    {
        return $this->expenses->bcsum(
            fn (Expense $expense) => NormalisePaymentFrequency::make(
                Frequency::tryFrom($expense->payment_frequency),
                $expense->payment_amount ?: 0,
            )->toMonthly()
        );
    }

    public function scopeWhereNotOrphaned(Builder $query)
    {
        $query->where(fn ($query) => $query->whereHas('people', fn ($query) => $query->has('parentParts')));
    }

    public function scopeForPersonAndAddress(Builder $query, Person $person, Address $address)
    {
        $query
            ->where('address_id', $address->id)
            ->where('application_id', $address->application_id)
            ->whereHas('people', fn ($query) => $query->where('id', $person->id));
    }

    public function isForPeople(): bool
    {
        return $this->people->isNotEmpty();
    }

    protected function description(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            filled($this->asset_description) => $this->asset_description,

            $this->asset_kind?->equals(Kinds\Asset::motorVehicle()) => Str::of("{$this->year_of_manufacture} {$this->make} {$this->model}")
                ->squish()
                ->trim()
                ->toString(),

            $this->isSavings() => Str::of($this->asset_kind?->label ?: 'Savings account')
                ->when(filled($this->financial_institution), fn (Stringable $string) => $string->append(" ({$this->financial_institution})"))
                ->toString(),

            $this->isProperty() => Str::of($this->asset_kind?->label ?: 'Property')
                ->when(filled($address = $this->address?->complete), fn (Stringable $string): Stringable => $string->append(" ({$address})"))
                ->toString(),

            $this->asset_kind?->equals(Kinds\Asset::otherNotListed()) && filled($this->description_other) => $this->description_other,

            default => $this->asset_kind?->label,
        }
        );
    }
}
