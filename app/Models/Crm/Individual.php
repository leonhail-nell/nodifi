<?php

declare(strict_types=1);

namespace App\Models\Crm;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Enablement\Support\LoanDetails;
use App\Enums\Leads\Source;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Note;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\SmsMessage;
use App\Models\Concerns\ConfiguresLogsActivity;
use App\Models\Concerns\HasScratchpad;
use App\Models\Crm;
use App\Models\Model;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Money\Money;
use App\User;
use App\Values\AustralianPhoneNumber;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * @property \App\Models\Application\Group $owningBrokerGroup
 * @property \App\User|null $owner
 * @property-read string $display_name
 * @property-read bool $is_archived
 * @property-read \Illuminate\Support\Collection<array-key, \App\Models\Application\Group> $introducer_groups
 * @property-read \App\Models\Application\Group|null $sole_trader_introducer_group
 * @property-read \App\Values\AustralianPhoneNumber|null $phone
 */
class Individual extends Model
{
    use ConfiguresLogsActivity;

    /** @use \Illuminate\Database\Eloquent\Factories\HasFactory<\Database\Factories\Crm\IndividualFactory> */
    use HasFactory;

    use HasScratchpad;
    use HasSnowflakes;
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
        'external_id' => 'string',
        'mycrm_id' => 'integer',
        'is_sole_trader' => 'boolean',
        'phone' => AustralianPhoneNumber::class,
        'date_of_birth' => 'date:Y-m-d',
        'abn_registration_date' => 'date:Y-m-d',
        'gst_registration_date' => 'date:Y-m-d',
        'introducer_agreement_type' => IntroducerAgreementType::class,
        'introducer_category' => IntroducerCategory::class,
        'box_folder_id' => 'string',
        'residential_address_id' => 'string',
        'postal_address_id' => 'string',
        'primary_business_location_id' => 'string',
        'marketing_consent' => 'boolean',
        'staying_in_touch' => 'boolean',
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
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\User, $this>
     */
    public function introducerUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot(['provisioned_at']);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Crm\Collection, $this>
     */
    public function collections(): BelongsToMany
    {
        return $this
            ->belongsToMany(Crm\Collection::class, 'collection_individuals')
            ->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Crm\MarketingTag, $this>
     */
    public function marketingTags(): BelongsToMany
    {
        return $this
            ->belongsToMany(MarketingTag::class, 'individual_marketing_tag')
            ->withTimestamps();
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
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Address, $this>
     */
    public function residentialAddress(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Address, $this>
     */
    public function postalAddress(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Address, $this>
     */
    public function primaryBusinessLocation(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Person, $this>
     */
    public function people(): HasMany
    {
        return $this->hasMany(Person::class);
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Person>
     */
    public function peopleOnRelatedApplications(): Collection
    {
        return $this
            ->people
            ->filter(fn (Person $person) => collect([
                Kinds\Part::trustee(),
                Kinds\Part::guarantor(),
                Kinds\Part::referenceAccountant(),
                Kinds\Part::director(),
                Kinds\Part::beneficialOwner(),
                Kinds\Part::partner(),
                Kinds\Part::nonBorrowingSpouse(),
            ])->contains(fn (Kinds\Part $kind) => $person->parentParts->contains('kind_id', $kind->value)))
            ->filter()
            ->values();
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Application>
     */
    public function applicationsAsApplicant(): Collection
    {
        return $this
            ->people
            ->filter(fn (Person $person) => $person->isApplicant())
            ->map(fn (Person $person) => $person->application)
            ->filter()
            ->values();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Note, $this>
     */
    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\SmsMessage, $this>
     */
    public function smsMessages(): HasMany
    {
        return $this->hasMany(SmsMessage::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Crm\RelatedContact, $this>
     */
    public function relatedContacts(): HasMany
    {
        return $this->hasMany(RelatedContact::class);
    }

    public function notWonApplicationsAsApplicant(): Collection
    {
        return $this
            ->applicationsAsApplicant()
            ->reject(fn (Application $application) => $application->status?->isClosedWon() ?: false);
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Loan>
     */
    public function wonLoansAsApplicant(): Collection
    {
        return $this
            ->wonApplicationsAsApplicant()
            ->map(fn (Application $application) => $application->loan)
            ->filter();
    }

    public function numberOfEnquiries(): int
    {
        return $this->applicationsAsApplicant()->count();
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

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    public function displayName(): Attribute
    {
        return Attribute::get(fn () => Str::of(
            Arr::join(
                array_filter([
                    $this->first_name,
                    $this->preferred_name ? '('.$this->preferred_name.')' : null,
                    $this->middle_name,
                    $this->last_name,
                ]),
                ' '
            )
        )
            ->squish()
            ->toString()
        );
    }

    public function archive(): void
    {
        if (! $this->is_archived) {
            $this->update(['archived_at' => Date::now()]);
        }
    }

    public function unarchive(): void
    {
        $this->update(['archived_at' => null]);
    }

    public function toggleMarketingConsent(): self
    {
        $this->update([
            'marketing_consent' => ! $this->marketing_consent,
        ]);

        return $this;
    }

    public function toggleStayingInTouch(): self
    {
        $this->update([
            'staying_in_touch' => ! $this->staying_in_touch,
        ]);

        return $this;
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

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Crm\Organisation>
     */
    public function keyContactOf(): Collection
    {
        /** @var \Illuminate\Support\Collection<\App\Models\Crm\Organisation> $organisations */
        $organisations = $this
            ->load('parentParts.parent')
            ->parentParts
            ->filter(fn (Part $part) => $part->isKeyContact())
            ->map(fn (Part $part) => $part->parent)
            ->unique();

        return $organisations;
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
                function (Builder $query) use ($filter) {
                    $normalizedFilter = Str::of($filter ?: '')
                        ->trim()
                        ->lower();

                    return $query->where(fn ($query) => $query
                        ->orWhereRaw('LOWER(first_name) LIKE ?', '%'.$normalizedFilter.'%')
                        ->orWhereRaw('LOWER(last_name) LIKE ?', '%'.$normalizedFilter.'%')
                        ->orWhereRaw('CONCAT(LOWER(first_name), " ", LOWER(last_name)) LIKE ?', '%'.$normalizedFilter.'%')
                        ->orWhereRaw('CONCAT(LOWER(first_name), " ", LOWER(middle_name), " ", LOWER(last_name)) LIKE ?', '%'.$normalizedFilter.'%')
                        ->orWhereLike('phone', '%'.$normalizedFilter.'%')
                        ->orWhereRaw('LOWER(email) LIKE ?', '%'.$normalizedFilter.'%')
                        ->orWhereRaw('LOWER(introducer_primary_email) LIKE ?', '%'.$normalizedFilter.'%')
                        ->orWhereRaw('LOWER(introducer_secondary_email) LIKE ?', '%'.$normalizedFilter.'%')
                    );
                }
            )
            ->orderBy('first_name')
            ->orderBy('last_name');
    }

    public function scopeNotIncluding(Builder $query, Collection $individuals): Builder
    {
        return $query->whereNotIn('id', $individuals->pluck('id'));
    }

    public function hasBrokerGroup(string $groupId): bool
    {
        return $this->owning_broker_group_id === $groupId;
    }

    public function isIntroducer(): bool
    {
        // The individual should display introducer information if they have
        // any data historical relating to introduced deals available. That
        // is, they are attached to any introducer group through a user.
        return filled($this->introducerUsers);
    }

    public function isNotArchived(): bool
    {
        return ! $this->is_archived;
    }

    public function routeNotificationForSms(): string
    {
        return $this->phone?->value() ?: '';
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    protected function smsSender(): Attribute
    {
        return new Attribute(
            get: fn () => $this->owningBrokerGroup->sms_from_name ?? 'Broker'
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<bool, never>
     */
    protected function isArchived(): Attribute
    {
        return Attribute::get(fn () => filled($this->archived_at));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\Illuminate\Support\Collection<int, \App\Models\Application\Group>, never>
     */
    protected function introducerGroups(): Attribute
    {
        return Attribute::get(fn () => $this
            ->loadMissing('introducerUsers.defaultGroup.introducerOrganisations')
            ->introducerUsers
            ->map->defaultGroup
            ->filter()
            ->values()
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\Illuminate\Support\Collection<int, \App\Models\Crm\Organisation>, never>
     */
    protected function introducerOrganisations(): Attribute
    {
        return Attribute::get(fn () => $this
            ->introducer_groups
            ->map->introducerOrganisationForBrokerGroup($this->owningBrokerGroup)
            ->filter()
            ->values()
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\App\Models\Application\Group|null, never>
     */
    protected function soleTraderIntroducerGroup(): Attribute
    {
        // If this individual has operated as a sole trader intoducer, they
        // will be related to an introducer group that does not have
        // an attached organisation.
        return Attribute::get(fn () => $this
            ->introducer_groups
            ->first(fn ($group) => $group->introducerOrganisations->isEmpty() ?: false)
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\App\Crm\Enums\IntroducerAgreementType|null, never>
     */
    protected function introducerAgreementType(): Attribute
    {
        return Attribute::get(fn ($value) => match (true) {
            $this->sole_trader_introducer_group?->usesAfx() => IntroducerAgreementType::AFX,
            default => IntroducerAgreementType::tryFromNull($value),
        });
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\App\Enums\Leads\Source, never>
     */
    protected function originalLeadSource(): Attribute
    {
        return Attribute::get(fn () => $this
            ->applicationsAsApplicant()
            ->sortBy(fn ($application) => $application->created_at)
            ->first()
            ?->lead
            ?->source
            ?: Source::NotRecorded
        );
    }
}
