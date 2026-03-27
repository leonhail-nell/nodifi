<?php

namespace App\Models\Application;

use App\Data\Groups\GroupSettingsData;
use App\Enums\AuState;
use App\Enums\BrokerType;
use App\Enums\CreditLicenseSource;
use App\Enums\Crm;
use App\Enums\Platform;
use App\Lodata\LodataReadonly;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Model;
use App\Models\Passport\Client;
use App\Nodifi\Enum\RoleName;
use App\Observers\Application\GroupObserver;
use App\User;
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
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Mail\Mailables\Address as MailAddress;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property-read string $full_address
 * @property \App\Data\Groups\GroupSettingsData $settings
 * @property \Illuminate\Support\Collection<int, \App\Models\Application\Lender> $lendersForPrivacy
 * @property string|null $external_identifier
 * @property-read string $crm_label
 * @property-read bool $can_access_new_crm
 * @property-read string $legal_name
 */
#[
    LodataIdentifier('Groups'),
    LodataTypeIdentifier('Group'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataString(name: 'name', source: 'name'),
    LodataString(name: 'state', source: 'state', immutable: true),
    LodataString(name: 'service_plan_name', source: 'service_plan_name', immutable: true),
    LodataString(name: 'service_plan_code', source: 'service_plan_code', immutable: true),
    LodataString(name: 'group_type', source: 'group_type'),
    LodataDateTimeOffset(name: 'created_at', source: 'created_at'),
    LodataDateTimeOffset(name: 'updated_at', source: 'updated_at'),
]
#[ObservedBy(GroupObserver::class)]
class Group extends Model implements LodataReadonly
{
    use HasFactory;
    use HasSnowflakes;

    const EVENTS = [
        'created' => 'groups.created',
        'updated' => 'groups.updated',
        'deleted' => 'groups.deleted',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'group_id';

    // default `type`
    public $type = 'groups';

    // base `route`
    public $baseRoute = 'groups';

    public static $excludeFromSchemaAttributes = [
        'destination_group_id',
    ];

    /** @var list<string> */
    protected $fillable = [
        'name',
        'group_type',
        'can_own_applications',
        'default_group_id',
        'settings',
        'nodificrm_id',
        'mycrm_id',
        'sms_from_name',
        'enterprise_id',
        'postcode',
        'state',
        'suburb',
        'address',
        'abn',
        'account_name',
        'bsb_number',
        'account_number',
        'service_plan_code',
        'service_plan_name',
        'broker_type',
        'email',
        'phone',
        'credit_license_source',
        'active',
        'aggregator_upfront_split',
        'legal_name',
    ];

    /** @var list<string> */
    protected $hidden = [
        'settings',
        'crm',
        'platform',
        'review_link',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'name' => 'string',
        'slug' => 'string',
        'group_type' => 'string',
        'can_own_applications' => 'integer',
        'parent_id' => 'string',
        'organisation_id' => 'string',
        'destination_group_id' => 'string',
        'active_theme_id' => 'string',
        'active_email_theme_id' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'settings' => GroupSettingsData::class,
        'crm' => Crm::class,
        'platform' => Platform::class,
        'mycrm_id' => 'string',
        'sms_from_name' => 'string',
        'original_tenant_id' => 'string',
        'enterprise_id' => 'string',
        'state' => AuState::class,
        'broker_type' => BrokerType::class,
        'credit_license_source' => CreditLicenseSource::class,
        'aggregator_upfront_split' => 'integer',
        'active' => 'boolean',
    ];

    public static function foreignKeyName()
    {
        return Group::FOREIGN_KEY_NAME;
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
            'users' => null,
            'applications' => null,
            // 'creator'           => null,
            'themes' => null,
            'activeTheme' => 'active-theme',
            'organisation' => null,
            'parent' => null,
            'children' => null,
            'eventLogs' => 'event-logs',
            'activeEmailTheme' => 'active-email-theme',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\User, $this>
     */
    #[LodataRelationship('Users')]
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'group_user');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Application, $this>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function destinationGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'destination_group_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Group, $this>
     */
    public function partners(): HasMany
    {
        return $this->hasMany(Group::class, 'destination_group_id')->where([
            'platform' => Platform::IntroducerPortal,
        ]);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Theme, $this>
     */
    public function themes(): BelongsToMany
    {
        return $this->belongsToMany(Theme::class, 'group_theme');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Theme, $this>
     */
    public function activeTheme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\GroupOrganisation, $this>
     */
    public function organisation(): BelongsTo
    {
        return $this->belongsTo(GroupOrganisation::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Crm\Organisation, $this>
     */
    public function organisations(): HasMany
    {
        return $this->hasMany(Organisation::class, 'owning_broker_group_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Crm\Organisation, $this>
     */
    public function introducerOrganisations(): HasMany
    {
        return $this->hasMany(Organisation::class, 'introducer_group_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function platformDomains(): HasMany
    {
        return $this->hasMany(PlatformDomain::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\PlatformDomain, $this>
     */
    public function partnerPortalDomain(): HasOne
    {
        return $this
            ->hasOne(PlatformDomain::class, 'group_id', 'destination_group_id')
            ->where('platform_id', Platform::IntroducerPortal->id());
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Group, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\EventLog, $this>
     */
    public function eventLogs(): HasMany
    {
        return $this->hasMany(EventLog::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Theme, $this>
     */
    public function activeEmailTheme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\EquifaxReport, $this>
     */
    public function equifaxReports(): HasMany
    {
        return $this->hasMany(EquifaxReport::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Application\ReferralHub, $this>
     */
    public function referralHub(): HasOne
    {
        return $this->hasOne(ReferralHub::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\ReferralHubAgreement, $this>
     */
    public function agreements(): HasMany
    {
        return $this->hasMany(ReferralHubAgreement::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Passport\Client, $this>
     */
    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\User, $this, \App\Models\Application\IntroducerUserPivot>
     */
    public function introducerUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->using(IntroducerUserPivot::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Crm\Individual, $this>
     */
    public function individuals(): HasMany
    {
        return $this->hasMany(Individual::class, 'owning_broker_group_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Crm\Collection, $this>
     */
    public function collections(): HasMany
    {
        return $this->hasMany(\App\Models\Crm\Collection::class, 'owning_broker_group_id');
    }

    public function canOwnApps()
    {
        return $this->can_own_applications === 1;
    }

    public function scopeAccessible(Builder $query, User|int|null $user): void
    {
        if ($user->hasRole([RoleName::Admin, RoleName::TenantAppManager])) {
            return;
        }

        $query->whereHas('users', fn ($query) => $query->where('id', $user->id));
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }

    public function scopeBroker(Builder $query): void
    {
        $query->whereNull('destination_group_id');
    }

    public function scopeInactive(Builder $query): void
    {
        $query->where('active', false);
    }

    public function scopeIntroducer(Builder $query): void
    {
        $query->whereNotNull('destination_group_id');
    }

    public function scopeWhereNameLike(Builder $query, string $name): void
    {
        $query->where(
            fn ($query) => $query
                ->where('name', 'like', '%'.$name.'%')
                ->orWhere('slug', 'like', '%'.$name.'%')
        );
    }

    public function usesAfx(): bool
    {
        return $this->crm === null && $this->platform === Platform::Afx;
    }

    public function usesPartnerPortal(): bool
    {
        return $this->crm === null && $this->platform === Platform::IntroducerPortal;
    }

    public function usesMyCrm(): bool
    {
        return $this->crm === Crm::MyCRM;
    }

    public function usesNodifiCrm(): bool
    {
        return $this->crm === Crm::NodifiCRM;
    }

    public function usesPsp(): bool
    {
        return $this->crm === Crm::PSP;
    }

    public function logoPath(): string
    {
        return $this->settings?->theme?->logoPath
            ? Storage::url($this->settings->theme->logoPath)
            : '/assets/img/no-image.png';
    }

    public function isEquifaxEnabled(): bool
    {
        return $this->settings->canUseEquifax ?? false;
    }

    /**
     * @return \Illuminate\Support\Collection<\Illuminate\Mail\Mailables\Address>
     */
    public function referralAgreementExecutorEmailAddresses(): Collection
    {
        return $this
            ->users
            ->filter->canExecuteReferralHubAgreement()
            ->map(fn (User $user) => new MailAddress($user->email, $user->name))
            ->collect();
    }

    /**
     * @return \Illuminate\Support\Collection<\App\User>
     */
    public function referralAgreementExecutors(): Collection
    {
        return $this
            ->users
            ->filter->canExecuteReferralHubAgreement()
            ->where('default_group_id', $this->id);
    }

    /**
     * @return \Illuminate\Support\Collection<\App\User>
     */
    public function groupAppManagers(): Collection
    {
        return $this
            ->users
            ->filter->active
            ->filter->hasRole(RoleName::GroupAppManager->value);
    }

    public function scopeEnterprise(Builder $query): void
    {
        $query->whereColumn('enterprise_id', '=', 'mycrm_id');
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Enums\AuState>
     */
    public function operatingStates(): Collection
    {
        return $this
            ->users
            ->pluck('state')
            ->map(AuState::tryFrom(...))
            ->pushWhen(filled($this->state), $this->state)
            ->filter()
            ->unique();
    }

    public function formatAddressLocality(): string
    {
        $locality = Str::of((string) collect([$this->suburb, $this->state?->value, $this->postcode])->filter()->join(' '))
            ->squish()
            ->value();

        return $locality !== '' ? $locality : '';
    }

    public function isManheim(): bool
    {
        return $this->slug === 'manheim';
    }

    public function usesCoPilotProcessing(): bool
    {
        return $this->settings->usesCoPilotProcessing;
    }

    public function requiresCreditLicenseChecks(): bool
    {
        return $this->credit_license_source !== CreditLicenseSource::Other;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Lender, $this>
     */
    public function lenders(): BelongsToMany
    {
        return $this->belongsToMany(Lender::class);
    }

    public function lendersForPrivacy(): BelongsToMany
    {
        return $this->lenders()->wherePivot('show_on_privacy', true)->orderBy('name');
    }

    public function usesOriginationPlatform(): bool
    {
        return $this->crm === null && $this->platform === Platform::Nodifi;
    }

    public function scopeNodifiCrm(Builder $query): void
    {
        $query->where('crm', Crm::NodifiCRM);
    }

    public function introducerOrganisationForBrokerGroup(Group $brokerGroup): ?Organisation
    {
        return $this
            ->introducerOrganisations
            ->filter->hasBrokerGroup($brokerGroup->id)
            ->first();
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Models\Crm\Individual>
     */
    public function introducerIndividualsForBrokerGroup(Group $brokerGroup): Collection
    {
        return $this
            ->users
            ->map->introducerIndividualForBrokerGroup($brokerGroup)
            ->filter()
            ->values();
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Group>
     */
    public function afxGroups(): Collection
    {
        return match (true) {
            $this->referralHub?->available => $this->referralHub
                ->agreements
                ->filter->isActive()
                ->values()
                ->map(fn (ReferralHubAgreement $agreement) => $agreement->group),
            default => collect(),
        };
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Group>
     */
    public function partnerGroups(): Collection
    {
        return $this
            ->partners
            // A partner exists in this CRM if it has organisations or
            // individuals attached to it.
            ->filter(fn ($introducerGroup) => $introducerGroup->introducerOrganisationForBrokerGroup($this)?->isNotArchived()
                || $introducerGroup->introducerIndividualsForBrokerGroup($this)->filter->isNotArchived()->isNotEmpty())
            ->values();
    }

    protected function fullAddress(): Attribute
    {
        return Attribute::get(
            fn () => Str::of(collect([
                $this->address ?? null,
                $this->suburb ?? null,
                "{$this->state?->full()} {$this->postcode}",
            ])->filter()->join(', '))
                ->squish()
                ->value()
        );
    }

    protected function canAccessNewCrm(): Attribute
    {
        return Attribute::get(
            fn () => $this->crm === Crm::NewCRM,
        );
    }

    protected function crmLabel(): Attribute
    {
        return Attribute::get(
            fn () => $this->crm?->toLabel() ?: 'Nodifi'
        );
    }

    protected function externalIdentifier(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => match ($this->crm ?: $this->destinationGroup?->crm) {
                Crm::MyCRM => ['mycrm_id' => $value],
                Crm::NodifiCRM => ['nodificrm_id' => $value],
                default => [],
            },
            get: fn () => match ($this->crm ?: $this->destinationGroup?->crm) {
                Crm::MyCRM => $this->mycrm_id,
                Crm::NodifiCRM => $this->nodificrm_id,
                default => null,
            },
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    protected function legalName(): Attribute
    {
        return Attribute::get(fn (?string $legalName) => $legalName ?: $this->name);
    }
}
