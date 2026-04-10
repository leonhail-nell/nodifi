<?php

declare(strict_types=1);

namespace App\Models\Crm;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Enums\TaggedRole;
use App\Enablement\Support\LoanDetails;
use App\Enums\TrustType;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Kind;
use App\Models\Application\Note;
use App\Models\Application\Part;
use App\Models\Concerns\ConfiguresLogsActivity;
use App\Models\Concerns\HasScratchpad;
use App\Models\Model;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\PartTree\Concerns\InteractsWithPartTree;
use App\Nodifi\Support\PartTree\PartGroup;
use App\User;
use App\Values\AustralianPhoneNumber;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * @property-read \App\Models\Application\Group $owningBrokerGroup
 * @property \App\User|null $owner
 * @property-read \App\Nodifi\Enum\Kinds\Business $organisation_type
 * @property-read string $display_name
 * @property-read string $display_type
 * @property-read \Illuminate\Support\Collection<array-key, \App\Crm\Enums\TaggedRole> $roles
 * @property-read \App\Values\AustralianPhoneNumber|null $phone
 */
class Organisation extends Model
{
    use ConfiguresLogsActivity;

    /** @use \Illuminate\Database\Eloquent\Factories\HasFactory<\Database\Factories\Crm\OrganisationFactory> */
    use HasFactory;

    use HasScratchpad;
    use HasSnowflakes;
    use InteractsWithPartTree;
    use LogsActivity;
    use SoftDeletes;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'string',
        'owning_broker_group_id' => 'string',
        'owning_user_id' => 'string',
        'introducer_group_id' => 'string',
        'kind_id' => 'string',
        'primary_business_location_id' => 'string',
        'external_id' => 'string',
        'mycrm_id' => 'integer',
        'trust_type' => TrustType::class,
        'legal_name' => 'string',
        'business_name' => 'string',
        'abn_registration_date' => 'date:Y-m-d',
        'gst_registration_date' => 'date:Y-m-d',
        'business_background' => 'string',
        'phone' => AustralianPhoneNumber::class,
        'website' => 'string',
        'abn' => 'string',
        'acn' => 'string',
        'introducer_bank_account_name' => 'string',
        'introducer_bank_account_number' => 'string',
        'introducer_bank_account_bsb' => 'string',
        'introducer_primary_email' => 'string',
        'introducer_secondary_email' => 'string',
        'introducer_agreement_type' => IntroducerAgreementType::class,
        'introducer_category' => IntroducerCategory::class,
        'introducer_other_category' => 'string',
        'box_folder_id' => 'string',
        'archived_at' => 'date',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function owningBrokerGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'owning_broker_group_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owning_user_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function introducerGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'introducer_group_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Address, $this>
     */
    public function primaryBusinessLocation(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Kind, $this>
     */
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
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

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Business, $this>
     */
    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Note, $this>
     */
    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Crm\RelatedContact, $this>
     */
    public function relatedContacts(): HasMany
    {
        return $this->hasMany(RelatedContact::class);
    }

    public function isClient(): bool
    {
        return $this
            ->applicationsAsApplicant()
            ->isNotEmpty();
    }

    public function isSupplier(): bool
    {
        // TODO: Is on an application, as a contact, with a role of "Supplier".
        // This relationship does not exist yet.
        return false;
    }

    public function isArchived(): bool
    {
        return filled($this->archived_at);
    }

    public function isNotArchived(): bool
    {
        return ! $this->isArchived();
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Application>
     */
    public function applicationsAsApplicant(): Collection
    {
        return $this
            ->load([
                'businesses.application.loan',
                'businesses.application.owner',
            ])
            ->businesses
            ->filter(fn (Business $business) => $business->isApplicant())
            ->map(fn (Business $business) => $business->application)
            ->filter()
            ->values();
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Business>
     */
    public function businessesOnRelatedApplications(): Collection
    {
        return $this
            ->load([
                'businesses.application.loan',
                'businesses.application.owner',
                'businesses.parentParts.kind',
            ])
            ->businesses
            ->filter(fn (Business $business) => collect([
                Kinds\Part::trustee(),
                Kinds\Part::guarantor(),
                Kinds\Part::accountant(),
                Kinds\Part::referenceAccountant(),
                Kinds\Part::beneficialOwner(),
                Kinds\Part::partner(),
                Kinds\Part::solicitor(),
            ])->contains(fn (Kinds\Part $kind) => $business->parentParts->contains('kind_id', $kind->value)))
            ->filter()
            ->values();
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Application>
     */
    public function notWonApplicationsAsApplicant(): Collection
    {
        return $this
            ->applicationsAsApplicant()
            ->reject(fn (Application $application) => $application->status?->isClosedWon() ?: false);
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Application>
     */
    public function wonApplicationsAsApplicant(): Collection
    {
        return $this
            ->applicationsAsApplicant()
            ->filter(fn (Application $application) => $application->status?->isClosedWon() ?: false);
    }

    public function totalLending(): Money
    {
        return $this
            ->wonApplicationsAsApplicant()
            ->map(fn (Application $application) => LoanDetails::fromApplication($application)->amountFinanced())
            ->reduce(fn (Money $carry, Money $loan) => $carry->add($loan), Money::make(0));
    }

    public function totalCommission(): Money
    {
        return $this
            ->wonApplicationsAsApplicant()
            ->map(fn (Application $application) => $application->loan?->total_commissions ?: Money::make(0))
            ->reduce(fn (Money $carry, Money $loan) => $carry->add($loan), Money::make(0));
    }

    public function activeLoans(): int
    {
        return $this
            ->wonApplicationsAsApplicant()
            ->filter(fn (Application $application) => filled($application->settlement_date)
                && filled($application->loan?->maturity_date)
                && Date::now()->between($application->settlement_date, $application->loan->maturity_date))
            ->count();
    }

    public function scopeNotArchived(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function scopeDefaultFilter(Builder $query, ?string $filter): Builder
    {
        return $query
            ->whereNull('archived_at')
            ->when(
                filled($filter),
                function ($query) use ($filter) {
                    $normalizedFilter = Str::of($filter ?: '')
                        ->trim()
                        ->lower();

                    return $query->where(fn ($query) => $query
                        ->whereRaw('LOWER(legal_name) LIKE ?', ['%'.$normalizedFilter.'%'])
                        ->orWhere(fn ($query) => $query
                            ->whereNull('legal_name')
                            ->whereRaw('LOWER(business_name) LIKE ?', ['%'.$normalizedFilter.'%'])
                        )
                    );
                }
            )
            ->orderByRaw('COALESCE(legal_name, business_name) ASC');
    }

    public function scopeNotIncluding(Builder $query, Collection $organisations): Builder
    {
        return $query->whereNotIn('id', $organisations->pluck('id'));
    }

    public function isIntroducer(): bool
    {
        // The organisation should display introducer information if they have
        // any historical data relating to introduced deals available. That
        // is, it is attached to an introducer group.
        return filled($this->introducerGroup);
    }

    public function hasBrokerGroup(string $groupId): bool
    {
        return $this->owning_broker_group_id === $groupId;
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Models\Crm\Individual>
     */
    public function introducerIndividuals(): Collection
    {
        return $this
            ->introducerGroup
            ?->users
            ->map->introducerIndividualForBrokerGroup($this->owningBrokerGroup)
            ->filter()
            ->values()
            ?: collect();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<truthy-string, never>
     */
    protected function displayName(): Attribute
    {
        return Attribute::get(fn () => $this->legal_name ?: $this->business_name ?: "Organisation {$this->getKey()}");
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    protected function displayType(): Attribute
    {
        return Attribute::get(fn () => ($this->organisation_type->isTrust() && filled($this->trust_type)
            ? $this->trust_type->value
            : $this->organisation_type->label
        ));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<covariant \Illuminate\Support\Collection<array-key, covariant \App\Crm\Enums\TaggedRole>, never>
     */
    protected function roles(): Attribute
    {
        return Attribute::get(fn () => collect([
            $this->isClient() ? TaggedRole::Client : null,
            $this->isIntroducer() ? TaggedRole::Introducer : null,
            $this->isSupplier() ? TaggedRole::Supplier : null,
        ])->filter()->values());
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\App\Nodifi\Enum\Kinds\Business, never>
     */
    protected function organisationType(): Attribute
    {
        return Attribute::get(fn () => Kinds\Business::from($this->kind_id));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\App\Crm\Enums\IntroducerAgreementType|null, never>
     */
    protected function introducerAgreementType(): Attribute
    {
        return Attribute::get(fn ($value) => match (true) {
            $this->introducerGroup?->usesAfx() => IntroducerAgreementType::AFX,
            default => IntroducerAgreementType::tryFromNull($value),
        });
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\Illuminate\Support\Collection<int, \App\Models\Crm\Individual>, never>
     */
    protected function primaryContacts(): Attribute
    {
        return Attribute::get(fn () => self::childPartsForModel($this)
            ->filter(fn (Part $part) => $part->hasKind(...PartGroup::primaryContacts()))
            ->filter(fn (Part $part) => $part->child instanceof Individual)
            ->filter(fn (Part $child) => $child->priority === 1)
            ->map(function (Part $part) {
                /** @var \App\Models\Crm\Individual $child */
                $child = $part->child;

                return $child;
            })
            ->values()
        );
    }
}
