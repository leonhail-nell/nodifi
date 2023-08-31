<?php

namespace App\Models\Application;

use App\Contracts\Nameable;
use App\Models\Application\Concerns\ExternallyIdentifiable;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Kinds\Asset as AssetKind;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Asset extends Model implements Nameable
{
    use CastsEnums;
    use ExternallyIdentifiable;
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'asset_id';

    // default `type`
    public $type = 'assets';

    // base `route`
    public $baseRoute = 'assets';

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
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'bigInteger';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'kind_id' => 'string',
        'address_id' => 'integer',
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
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Return businesses attached.
     */
    public function businesses(): MorphToMany
    {
        return $this->morphedByMany(Business::class, 'assetable');
    }

    /**
     * Return people attached.
     */
    public function people(): MorphToMany
    {
        return $this->morphedByMany(Person::class, 'assetable');
    }

    /**
     * Return addresses attached.
     */
    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * Return incomes attached.
     */
    public function incomes(): MorphToMany
    {
        return $this->morphedByMany(Income::class, 'assetable');
    }

    /**
     * Return liabilities attached.
     */
    public function liabilities(): MorphToMany
    {
        return $this->morphedByMany(Liability::class, 'assetable');
    }

    /**
     * Return expenses attached.
     */
    public function expenses(): MorphToMany
    {
        return $this->morphedByMany(Expense::class, 'assetable');
    }

    /**
     * Return kinds attached.
     */
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    /**
     * Return validations attached.
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    public function getAssetKindAttribute(): ?AssetKind
    {
        return $this->getEnum(AssetKind::class, $this->kind_id);
    }

    public function isSavings(): bool
    {
        return in_array($this->kind_id, [
            AssetKind::businessAccount(),
            AssetKind::personalAccount(),
            AssetKind::termDeposit(),
        ]);
    }

    public function isShares(): bool
    {
        return in_array($this->kind_id, [
            AssetKind::shares(),
            AssetKind::businessEquity(),
            AssetKind::managedFunds(),
            AssetKind::goodwillOfBusiness(),
        ]);
    }

    public function isSuperannuation(): bool
    {
        return $this->kind_id === AssetKind::superannuation()->value;
    }

    public function isVehicle(): bool
    {
        return in_array(AssetKind::tryFrom($this->kind?->parent?->name), [
            AssetKind::vehicleMotor(),
            AssetKind::vehicleOther(),
            AssetKind::heavyVehicles(),
        ]);
    }

    public function isHomeContents(): bool
    {
        return $this->kind_id === AssetKind::homeContents()->value;
    }

    public function isProperty(): bool
    {
        return in_array(AssetKind::tryFrom($this->kind_id), [
            AssetKind::investmentProperty(),
            AssetKind::ownerOccupied(),
            AssetKind::propertyOwnerOccupied(),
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
            AssetKind::businessEquity(),
            AssetKind::goodwillOfBusiness(),
            AssetKind::managedFunds(),
            AssetKind::shares(),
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
        return $this->kind_id === AssetKind::ownerOccupied()->value;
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
}
