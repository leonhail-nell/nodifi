<?php

namespace App\Models\Application;

use App\DataTransferObjects\Lender\Purchase as LenderPurchase;
use App\Enums\Purchases\ValuationMethod;
use App\Models\Application\Concerns\ExternallyIdentifiable;
use App\Models\Application\Concerns\HasInsights;
use App\Models\Application\Concerns\InteractsWithKinds;
use App\Models\Application\Contracts\CanHaveInsights;
use App\Models\Application\Contracts\FamResource;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Money\Money;
use App\Observers\Application\PurchaseObserver;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

/**
 * @property \App\DataTransferObjects\Lender\Purchase $lender
 * @property-read string $formatted_description
 * @property-read float|null $recalculated_required_loan_amount
 * @property-read float|null $lvr
 * @property bool $is_financed
 */
#[ObservedBy(PurchaseObserver::class)]
class Purchase extends Model implements CanHaveInsights, FamResource
{
    use CastsEnums;
    use ExternallyIdentifiable;
    use HasFactory;
    use HasInsights;
    use HasSnowflakes;
    use InteractsWithKinds;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'purchase_id';

    public static $excludeFromSchemaAttributes = [
        'is_financed',
    ];

    // default `type`
    public $type = 'purchases';

    // base `route`
    public $baseRoute = 'purchases';

    protected $touches = ['application'];

    /** @var list<string> */
    protected $fillable = [
        'kind_id',
        'purchase_known',
        'purchase_price',
        'cash_deposit',
        'trade_in_amount',
        'trade_in_description',
        'payout_amount',
        'payout_to',
        'required_loan_amount',
        'description',
        'condition',
        'year_of_manufacture',
        'make',
        'make_code',
        'model',
        'model_code',
        'variant',
        'variant_code',
        'vin',
        'hin',
        'serial_number',
        'engine_number',
        'registration_number',
        'registration_state',
        'nvic',
        'transmission',
        'fuel_type',
        'body_type',
        'colour',
        'odometer',
        'hours',
        'trade_low',
        'trade_value',
        'retail_value',
        'vehicle_rrp',
        'dealer_retail',
        'vendor_known',
        'vendor_contact_name',
        'vendor_name',
        'vendor_phone',
        'build_date',
        'compliance_date',
        'lender',
        'vendor_email',
        'vendor_type',
        'vendor_business',
        'is_financed',
        'stamp_duty',
        'gst_on_property',
        'valuer_name',
        'valuation_method',
        'valuation_amount',
        'valuation_date',
        'property_address_id',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'kind_id' => 'string',
        'purchase_known' => 'string',
        'purchase_price' => 'double',
        'cash_deposit' => 'double',
        'trade_in_amount' => 'double',
        'trade_in_description' => 'string',
        'payout_amount' => 'double',
        'payout_to' => 'string',
        'required_loan_amount' => 'double',
        'description' => 'string',
        'condition' => 'string',
        'year_of_manufacture' => 'integer',
        'make' => 'string',
        'make_code' => 'string',
        'model' => 'string',
        'model_code' => 'string',
        'variant' => 'string',
        'variant_code' => 'string',
        'vin' => 'string',
        'hin' => 'string',
        'serial_number' => 'string',
        'engine_number' => 'string',
        'registration_number' => 'string',
        'registration_state' => 'string',
        'nvic' => 'string',
        'transmission' => 'string',
        'fuel_type' => 'string',
        'body_type' => 'string',
        'colour' => 'string',
        'odometer' => 'integer',
        'hours' => 'integer',
        'trade_low' => 'double',
        'trade_value' => 'double',
        'retail_value' => 'double',
        'vehicle_rrp' => 'double',
        'dealer_retail' => 'double',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'vendor_known' => 'string',
        'vendor_name' => 'string',
        'vendor_phone' => 'string',
        'build_date' => 'date:Y-m-d',
        'compliance_date' => 'date:Y-m-d',
        'lender' => 'array',
        'vendor_email' => 'string',
        'is_financed' => 'boolean',
        'stamp_duty' => 'decimal:2',
        'gst_on_property' => 'decimal:2',
        'valuer_name' => 'string',
        'valuation_method' => ValuationMethod::class,
        'valuation_amount' => 'decimal:2',
        'valuation_date' => 'date:Y-m-d',
        'property_address_id' => 'string',
    ];

    public static function foreignKeyName()
    {
        return Purchase::FOREIGN_KEY_NAME;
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
            'kind' => null,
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
     * Return kind attached.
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

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Address, $this>
     */
    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Address, $this>
     */
    public function propertyAddress(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'property_address_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\EquifaxReport, $this>
     */
    public function equifaxReports(): BelongsToMany
    {
        return $this->belongsToMany(
            related: EquifaxReport::class,
            table: 'equifax_reports_purchases',
            foreignPivotKey: 'purchase_id',
            relatedPivotKey: 'equifax_report_id'
        )->withTimestamps();
    }

    public function isNew(): bool
    {
        return Condition::from($this->condition)->equals(Condition::new()) ?: false;
    }

    public function isVendorKnown(): bool
    {
        return filter_var($this->vendor_known, FILTER_VALIDATE_BOOLEAN);
    }

    public function isMotorVehicle(): bool
    {
        return PurchaseKind::tryFrom($this->kind_id)?->equals(PurchaseKind::motorVehicle()) ?: false ||
            (PurchaseKind::tryFrom($this->kind->parent->name)?->equals(PurchaseKind::heavyVehicles()) ?: false);
    }

    public function isMotorBike(): bool
    {
        return in_array(
            PurchaseKind::tryFrom($this->kind_id),
            [
                PurchaseKind::motorbikeRoadRegistered(),
                PurchaseKind::trailBikeUnregistered(),
            ]
        );
    }

    public function isRecreational(): bool
    {
        return in_array(
            PurchaseKind::tryFrom($this->kind_id),
            [
                PurchaseKind::camperTrailer(),
                PurchaseKind::caravan(),
                PurchaseKind::horseFloat(),
                PurchaseKind::lightTrailer(),
                PurchaseKind::motorhome(),
            ]
        );
    }

    public function isWatercraft(): bool
    {
        return in_array(
            PurchaseKind::tryFrom($this->kind_id),
            [
                PurchaseKind::boatMoared(),
                PurchaseKind::boatTrailered(),
                PurchaseKind::jetski(),
                PurchaseKind::marineEngine(),
            ]
        );
    }

    public function getPurchaseKindAttribute(): ?PurchaseKind
    {
        return $this->getEnum(PurchaseKind::class, $this->kind_id);
    }

    public function isMotorHeavyVehicle(): bool
    {
        return in_array(
            $this->purchase_kind,
            [
                PurchaseKind::motorVehicle(),
                PurchaseKind::bus(),
                PurchaseKind::crane(),
                PurchaseKind::primeMover(),
                PurchaseKind::rigidTruck45t(),
                PurchaseKind::trailerTruck(),
            ]
        );
    }

    public function isOtherEquipment(): bool
    {
        return PurchaseKind::tryFrom($this->kind?->parent?->name)?->equals(PurchaseKind::otherEquipment()) ?: false;
    }

    public function securityType(): ?string
    {
        if ($this->kind_id == PurchaseKind::motorVehicle()->value) {
            return PurchaseKind::motorVehicle()->label;
        }

        return $this->kind?->parent?->name;
    }

    public function getChangedFields(array $changes = []): bool
    {
        return (clone $this)->fill($changes)->isDirty([
            'purchase_price',
            'cash_deposit',
            'required_loan_amount',
        ]);
    }

    public function isPolicy(): bool
    {
        return in_array(
            PurchaseKind::tryFrom($this->kind_id),
            [
                PurchaseKind::insurance(),
                PurchaseKind::warranty(),
            ]
        );
    }

    public function isAsset(): bool
    {
        return ! $this->isPolicy();
    }

    public function scopeWithoutPolicies(Builder $query): void
    {
        $query->whereNotIn('kind_id', [
            PurchaseKind::insurance()->value,
            PurchaseKind::warranty()->value,
        ])->orWhereNull('kind_id');
    }

    public function scopePolicies(Builder $query): void
    {
        $query->whereHas(
            'kind',
            fn ($query) => $query->whereIn('kind_id', [
                PurchaseKind::insurance()->value,
                PurchaseKind::warranty()->value,
            ])
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\Illuminate\Support\Collection<string, string>, never>
     */
    protected function metadata(): Attribute
    {
        return Attribute::get(function () {
            if (is_null($kind = $this->purchase_kind)) {
                /** @var \Illuminate\Support\Collection<string, string> */
                return collect();
            }

            return collect()
                ->mergeWhen($kind->hasVin() && filled($this->vin), ['VIN' => $this->vin])
                ->mergeWhen($kind->hasHin() && filled($this->hin), ['HIN' => $this->hin])
                ->mergeWhen($kind->hasEngineNumber() && filled($this->engine_number), ['Engine Number' => $this->engine_number])
                ->mergeWhen($kind->hasSerialNumber() && filled($this->serial_number), ['Serial Number' => $this->serial_number])
                ->mergeWhen($kind->hasRegistrationNumber() && filled($this->registration_number), ['Registration Number' => $this->registration_number])
                ->reject(fn ($value) => blank($value));
        });
    }

    /**
     * Generate a loan description based on various fields that describe the purchase
     *
     * If all the fields are `null` then just use the Kind description.
     * e.g. Motor Vehicle
     */
    protected function formattedDescription(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->purchase_kind?->isRealEstate() && filled($this->propertyAddress)) {
                    return $this->propertyAddress->fullAddress();
                }

                return filled($formattedDescription = Str::of(collect([
                    $this->year_of_manufacture,
                    $this->make,
                    $this->model,
                    $this->variant,
                ])->implode(' '))
                    ->trim()
                    ->squish()
                    ->toString())
                    ? $formattedDescription
                    : (PurchaseKind::tryFromNull($this->kind_id)?->label ?: '');
            }
        );
    }

    protected function recalculatedRequiredLoanAmount(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->purchase_kind?->isRealEstate()
                ? ($this->purchase_price + $this->gst_on_property + $this->stamp_duty) - $this->cash_deposit
                : ($this->purchase_price + $this->payout_amount) - ($this->cash_deposit + $this->trade_in_amount)
        );
    }

    /**
     * Loan to Valuation Ratio: required loan amount as a percentage of the valuation amount for real estate purchase kinds.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<float|null, never>
     */
    protected function lvr(): Attribute
    {
        return Attribute::get(function (): ?float {
            if (! ($this->purchase_kind?->isRealEstate() ?? false)) {
                return null;
            }

            $valuation = Money::make($this->valuation_amount);

            if ($valuation->isZero()) {
                return null;
            }

            return Money::make($this->recalculated_required_loan_amount)
                ->percentageOf($valuation)
                ->toFloat();
        });
    }

    protected function lender(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): LenderPurchase => LenderPurchase::fromLenderField($attributes),
            set: fn (LenderPurchase|array|null $value) => [
                'lender' => $value ? json_encode((array) $value) : $value,
            ]
        );
    }

    protected function getKind(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->getEnum(PurchaseKind::class, $this->kind_id),
        );
    }

    protected function isFinanced(): Attribute
    {
        return Attribute::get(
            fn ($isFinanced): bool => ($this->isAsset() || $isFinanced),
        );
    }
}
