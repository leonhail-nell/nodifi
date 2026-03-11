<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Casts\Wysiwyg;
use App\DataTransferObjects\Lender\Business as LenderBusiness;
use App\Enums\CommercialLending\AnzsicCode;
use App\Enums\TrustType;
use App\Models\Application\Concerns\AttachesToPartTree;
use App\Models\Application\Concerns\ExternallyIdentifiable;
use App\Models\Application\Concerns\HasInsights;
use App\Models\Application\Contracts\CanHaveInsights;
use App\Models\Application\Contracts\FamResource;
use App\Models\Concerns\CalculatesAge;
use App\Models\Concerns\CastsEnums;
use App\Models\Crm\Organisation;
use App\Models\Flex\FlowStatus;
use App\Models\Model;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\PartTree\PartTree;
use App\Observers\Application\BusinessObserver;
use App\Values\Abn;
use App\Values\Acn;
use Flat3\Lodata\Attributes\LodataDateTimeOffset;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataRelationship;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;

/**
 * @property string|null $abn_number
 * @property string|null $acn_number
 * @property string|null $previous_abn
 * @property-read string|null $name
 * @property-read \App\Nodifi\Enum\Kinds\Business|null $kind_type
 * @property-read string $display_name
 * @property \App\DataTransferObjects\Lender\Business $lender
 * @property-read \App\Models\Application\Address|null $current_address
 * @property-read \Illuminate\Support\Collection<array-key, \App\Models\Application\Part> $beneficiaries
 * @property-read \Illuminate\Support\Collection<array-key, \App\Models\Application\Part> $directors
 * @property-read \Illuminate\Support\Collection<array-key, \App\Models\Application\Part> $partners
 * @property-read \Illuminate\Support\Collection<array-key, \App\Models\Application\Part> $trustees
 * @property-read string|null $external_link
 */
#[
    LodataIdentifier('Business'),
    LodataTypeIdentifier('Business'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataString(name: 'kind_id', source: 'kind_id'),
    LodataInt64(name: 'application_id', source: 'application_id'),
    LodataString(name: 'name'),
    LodataString(name: 'business_legal_name', source: 'business_legal_name'),
    LodataString(name: 'registered_business_name', source: 'registered_business_name'),
    LodataString(name: 'abn_number', source: 'abn_number'),
    LodataString(name: 'acn_number', source: 'acn_number'),
    LodataString(name: 'notes', source: 'notes'),
    LodataString(name: 'business_phone_number', source: 'business_phone_number'),
    LodataDateTimeOffset(name: 'date_registered_abn', source: 'date_registered_abn'),
    LodataDateTimeOffset(name: 'date_registered_gst', source: 'date_registered_gst'),
    LodataDateTimeOffset(name: 'created_at', source: 'created_at'),
    LodataDateTimeOffset(name: 'updated_at', source: 'updated_at'),
]

#[ObservedBy(BusinessObserver::class)]
class Business extends Model implements CanHaveInsights, FamResource
{
    use AttachesToPartTree;
    use CalculatesAge;
    use CalculatesAge;
    use CastsEnums;
    use ExternallyIdentifiable;
    use HasFactory;
    use HasInsights;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'business_id';

    // default `type`
    public $type = 'businesses';

    // base `route`
    public $baseRoute = 'businesses';

    /** @var list<string> */
    protected $fillable = [
        'kind_id',
        'organisation_id',
        'external_reference',
        'business_legal_name',
        'abn_number',
        'previous_abn',
        'acn_number',
        'previous_acn',
        'business_phone_number',
        'registered_business_name',
        'nature_of_business',
        'date_registered_abn',
        'date_registered_gst',
        'gst_registered',
        'deposit_available',
        'last_tax_return_available',
        'cash_flow_forecast_available',
        'lender',
        'anzsic_code',
        'website',
        'notes',
        'trust_type',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'organisation_id' => 'string',
        'kind_id' => 'string',
        'external_reference' => 'string',
        'abn_number' => 'string',
        'previous_abn' => 'string',
        'acn_number' => 'string',
        'previous_acn' => 'string',
        'business_legal_name' => 'string',
        'business_phone_number' => 'string',
        'cash_flow_forecast_available' => 'string',
        'created_at' => 'datetime',
        'date_registered_abn' => 'datetime:Y-m-d',
        'date_registered_gst' => 'datetime:Y-m-d',
        'deposit_available' => 'string',
        'gst_registered' => 'string',
        'last_tax_return_available' => 'string',
        'nature_of_business' => 'string',
        'registered_business_name' => 'string',
        'updated_at' => 'datetime',
        'lender' => 'array',
        'anzsic_code' => AnzsicCode::class,
        'website' => 'string',
        'notes' => Wysiwyg::class,
        'trust_type' => TrustType::class,
    ];

    public static function foreignKeyName()
    {
        return Business::FOREIGN_KEY_NAME;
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
            'addresses' => null,
            'incomes' => null,
            'assets' => null,
            'liabilities' => null,
            'expenses' => null,
            'parentParts' => 'parent-parts',
            'childParts' => 'child-parts',
            'validations' => null,
            'commitments' => null,
            'flowStatuses' => 'flow-statuses',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Crm\Organisation, $this>
     */
    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    /**
     * Return application this business belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    #[LodataRelationship('Application')]
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function beneficiaries(): MorphMany
    {
        return $this->childParts()->where('kind_id', Kinds\Part::beneficialOwner());
    }

    public function guarantors(): MorphMany
    {
        return $this->childParts()->where('kind_id', Kinds\Part::guarantor());
    }

    /**
     * Return kind this business belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Kind, $this>
     */
    #[LodataRelationship(name: 'Kind')]
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    /**
     * Return addresses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Address, $this>
     */
    public function addresses(): MorphToMany
    {
        return $this->morphToMany(Address::class, 'addressable');
    }

    /**
     * Return incomes attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Income, $this>
     */
    public function incomes(): MorphToMany
    {
        return $this->morphToMany(Income::class, 'incomeable');
    }

    /**
     * Return assets attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Asset, $this>
     */
    public function assets(): MorphToMany
    {
        return $this->morphToMany(Asset::class, 'assetable');
    }

    /**
     * Return liabilities attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Liability, $this>
     */
    public function liabilities(): MorphToMany
    {
        return $this->morphToMany(Liability::class, 'liabilityable');
    }

    /**
     * Return expenses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Expense, $this>
     */
    public function expenses(): MorphToMany
    {
        return $this->morphToMany(Expense::class, 'expenseable');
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
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Commitment, $this>
     */
    public function commitments(): MorphToMany
    {
        return $this->morphToMany(Commitment::class, 'commitmentable');
    }

    public function financialScorecard(): ?Calculator
    {
        return $this->calculators->first->isFinancialScorecard();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Flex\FlowStatus, $this>
     */
    public function flowStatuses(): MorphMany
    {
        return $this->morphMany(FlowStatus::class, 'entity');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Part, $this>
     */
    public function parentParts(): MorphMany
    {
        return $this->morphMany(Part::class, 'child_partable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Part, $this>
     */
    public function childParts(): MorphMany
    {
        return $this->morphMany(Part::class, 'parent_partable');
    }

    public function directors(): MorphMany
    {
        return $this->childParts()->where([
            'kind_id' => Kinds\Part::director(),
        ]);
    }

    public function partners(): MorphMany
    {
        return $this->childParts()->where('kind_id', Kinds\Part::partner());
    }

    public function trustees(): MorphMany
    {
        return $this->childParts()->where('kind_id', Kinds\Part::trustee());
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Calculator, $this>
     */
    public function calculators(): MorphToMany
    {
        return $this->morphToMany(Calculator::class, 'calculatable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\EquifaxReport, $this>
     */
    public function equifaxReports(): BelongsToMany
    {
        return $this->belongsToMany(
            related: EquifaxReport::class,
            table: 'equifax_reports_businesses',
            foreignPivotKey: 'business_id',
            relatedPivotKey: 'equifax_report_id'
        )->withTimestamps();
    }

    public function isPrimaryBusiness()
    {
        return $this->parentParts->contains(function (Part $part) {
            return $part->priority === 1
                && $part->kind_type?->equals(Kinds\Part::applicant());
        });
    }

    public function name(): ?string
    {
        return Str::of($this->business_legal_name)->trim()->__toString() ?: null;
    }

    public function getNameAttribute(): ?string
    {
        return $this->business_legal_name ?: $this->registered_business_name;
    }

    public function scopePrimaryBusiness($query)
    {
        $query->whereHas('parentParts', function ($query) {
            $query->where([
                'kind_id' => (string) Kinds\Part::applicant(),
                'priority' => 1,
            ]);
        });
    }

    public function scopeOrphaned(Builder $query)
    {
        $query->whereDoesntHave('parentParts');
    }

    public function scopeAttached(Builder $query)
    {
        $query->whereHas('parentParts');
    }

    public function isOrphan(): bool
    {
        return $this->parentParts->isEmpty();
    }

    public function isApplicant(): bool
    {
        return $this->parentParts->contains('kind_id', Kinds\Part::applicant());
    }

    public function isCompany(): bool
    {
        return Kinds\Business::tryFrom($this->kind_id)?->equals(Kinds\Business::company()) === true;
    }

    public function isCompanyApplicant(): bool
    {
        return $this->isCompany() && $this->isApplicant();
    }

    public function isTrust(): bool
    {
        return Kinds\Business::tryFrom($this->kind_id)?->equals(Kinds\Business::trust()) ?: false;
    }

    public function isTrustApplicant(): bool
    {
        return $this->isTrust() && $this->isApplicant();
    }

    public function isTrustee(): bool
    {
        return $this->parentParts->contains('kind_id', Kinds\Part::trustee());
    }

    public function isPartner(): bool
    {
        return $this->parentParts->contains('kind_id', Kinds\Part::partner());
    }

    public function isInPartTree(): bool
    {
        if (is_null($this->application?->loan)) {
            return false;
        }

        return PartTree::make($this->application)->has($this);
    }

    public function hasABNorACN(): bool
    {
        return Str::of(data_get($this->attributes, 'abn_number'))->isNotEmpty() || Str::of($this->acn_number)->isNotEmpty();
    }

    public function businessIncome(): ?Income
    {
        return $this->incomes()->where('kind_id', Kinds\Income::businessIncome())->first();
    }

    public function hasAssetsOrLiabilities(): bool
    {
        return $this->assets->isNotEmpty() || $this->liabilities->isNotEmpty();
    }

    protected function lender(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): LenderBusiness => LenderBusiness::fromLenderField($attributes),
            set: fn (LenderBusiness|array|null $value) => [
                'lender' => $value ? json_encode((array) $value) : $value,
            ]
        );
    }

    protected function yearsActive(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->diffDates($this->date_registered_abn),
        );
    }

    protected function monthsActive(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->diffDates($this->date_registered_abn, isMonths: true),
        );
    }

    protected function abnNumber(): Attribute
    {
        return Attribute::make(
            get: fn ($abn) => rescue(fn () => Abn::make($abn)->toString(), report: false),
            set: fn ($abn) => rescue(fn () => Abn::make($abn)->toString(), report: false)
        );
    }

    protected function acnNumber(): Attribute
    {
        return Attribute::make(
            get: fn ($acn) => rescue(fn () => Acn::make($acn)->toString(), report: false),
            set: fn ($acn) => rescue(fn () => Acn::make($acn)->toString(), report: false)
        );
    }

    protected function previousAbn(): Attribute
    {
        return Attribute::make(
            get: fn ($abn) => Str::of($abn)->toAbn()->toString() ?: null,
            set: fn ($abn) => Str::of($abn)->toAbn()->toString() ?: null
        );
    }

    protected function currentAddress(): Attribute
    {
        return Attribute::make(
            get: fn () => $this
                ->addresses
                ->sortByDesc->created_at
                ->first()
        );
    }

    protected function kindType(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getEnum(Kinds\Business::class, $this->kind_id)
        );
    }

    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: fn () => trim($this->name ?: "Business {$this->id}")
        );
    }

    protected function externalLink(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            blank($this->external_reference) => null,
            $this->application?->group?->usesMyCrm() => vsprintf('%s/%s', [
                rtrim(config('services.mycrm.nodifi.url'), '/'),
                str_replace('{entityId}', $this->external_reference, ltrim(config('services.mycrm.links.contact_entity'), '/')),
            ]),
            $this->application?->group?->usesNodifiCrm() => vsprintf('%s/%s', [
                rtrim(config('services.salesforce.instances.nodificrm.base_url'), '/'),
                str_replace('{accountId}', $this->external_reference, ltrim(config('services.salesforce.instances.nodificrm.links.contact_account'), '/')),
            ]),
            default => null,
        });
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\Illuminate\Support\Collection<int, \App\Nodifi\Enum\Kinds\Part>, never>
     */
    protected function roles(): Attribute
    {
        return Attribute::get(fn () => $this
            ->parentParts
            ->map(fn (Part $part) => $part->kind_type)
            ->unique()
            ->filter()
            ->values()
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<bool, never>
     */
    protected function isLinkedToCrm(): Attribute
    {
        return Attribute::get(fn () => filled($this->organisation));
    }
}
