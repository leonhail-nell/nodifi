<?php

declare(strict_types=1);

namespace App;

use App\Auth\Concerns\TwoFactorAuthenticatable;
use App\Enums\Crm;
use App\Enums\Platform;
use App\Events\User\Saved;
use App\Exceptions\UserException;
use App\Lodata\LodataReadonly;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\Commitment;
use App\Models\Application\Connector;
use App\Models\Application\EquifaxReport;
use App\Models\Application\EventLog;
use App\Models\Application\Group;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\KycLookup;
use App\Models\Application\PlatformDomain;
use App\Models\Application\QuoteSetting;
use App\Models\Application\UserSetting;
use App\Models\Crm\Individual;
use App\Notifications\AccountCreatedNotification;
use App\Notifications\ResetPasswordNotification;
use App\Observers\UserObserver;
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
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;
use Laravel\Pennant\Concerns\HasFeatures;
use RuntimeException;
use Spatie\Activitylog\Traits\CausesActivity;

/**
 * @property string|null $external_identifier
 * @property-read string|null $name
 * @property string|null $password
 */
#[
    LodataIdentifier('Users'),
    LodataTypeIdentifier('User'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataString(name: 'name', source: 'name', computed: true),
    LodataString(name: 'first_name', source: 'first_name'),
    LodataString(name: 'last_name', source: 'last_name'),
    LodataString(name: 'phone', source: 'phone'),
    LodataString(name: 'username', source: 'username'),
    LodataString(name: 'email', source: 'email'),
]
#[ObservedBy(UserObserver::class)]
class User extends Authenticatable implements LodataReadonly, OAuthenticatable
{
    use CausesActivity;
    use HasApiTokens;
    use HasFactory;
    use HasFeatures;
    use HasSnowflakes;
    use Notifiable;
    use TwoFactorAuthenticatable;

    // default `type`
    const TYPE = 'users';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'user_id';

    public static $excludeFromSchemaAttributes = [
        'password',
        'remember_token',
        'is_invited_applicant',
        'two_factor_notification_code',
        'two_factor_notification_code_expires_at',
    ];

    // base `route`
    public $baseRoute = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'active',
        'username',
        'email',
        'password',
        'first_name',
        'last_name',
        'preferred_name',
        'state',
        'two_factor_confirmed',
        'two_factor_notification_code',
        'two_factor_notification_code_expires_at',
        'phone',
        'mycrm_id',
        'is_invited_applicant',
        'platform',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'default_group_id',
    ];

    // laravel model hooks https://laravel.com/docs/6.x/eloquent#events
    protected $dispatchesEvents = [
        'saved' => Saved::class,
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'created_by_user_id' => 'string',
        'active' => 'integer',
        'username' => 'string',
        'password' => 'string',
        'email' => 'string',
        'email_verified_at' => 'datetime',
        'first_name' => 'string',
        'last_name' => 'string',
        'preferred_name' => 'string',
        'phone' => 'string',
        'remember_token' => 'string',
        'default_group_id' => 'string',
        'mycrm_id' => 'string',
        'is_invited_applicant' => 'boolean',
        'two_factor_notification_code' => 'string',
        'two_factor_notification_code_expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return User::FOREIGN_KEY_NAME;
    }

    public static function loggedInEvent()
    {
        return 'users.loggedIn';
    }

    /**
     * ! ATTENTION:
     * * This is used by the following resources allAccessible method. Please be aware when updating this function.
     * * 1. QuoteSetting
     * * 2. UserSetting.
     *
     * * Please search for any other uses of this function.
     */
    public static function allAccessible($user): Collection
    {
        if (is_null($user)) {
            return collect([]);
        }

        if ($user->canRead('all', self::TYPE)) {
            return collect(self::all());
        }

        $records = collect([]);

        $groups = $user->groups->pluck('id')->toArray();

        if ($groups && $user->canRead('group', self::TYPE)) {
            $query = self::whereHas('groups', function ($query) use ($groups) {
                $query->whereIn('id', $groups);
            });

            $records = $records->merge($query->get());
        }

        if ($user->canRead('own', self::TYPE)) {
            $records = $records->merge([$user]);
        }

        return $records;
    }

    public function nextId(): int
    {
        return $this->newUniqueId();
    }

    public function getRelated()
    {
        return [
            'ownedApplications' => 'owned-applications',
            'applications' => null,
            'groups' => null,
            'roles' => null,
            'userSetting' => 'user-setting',
            'quoteSettings' => 'quote-settings',
            'committedCommitments' => 'committed-commitments',
            'committerCommitments' => 'committer-commitments',
            'eventLogs' => 'event-logs',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    // - source: https://laravel.com/docs/6.x/passport#customizing-the-username-field
    public function findForPassport($value)
    {
        $usernameOrEmail = function ($query) use ($value) {
            return $query->where('username', $value)->orWhere('email', $value);
        };

        return $this->where($usernameOrEmail)->where('active', 1)->first();
    }

    /**
     * Get the user provider name for Passport.
     *
     * Overrides the default Passport implementation which only supports the
     * 'eloquent' driver, whereas this application uses a custom 'nodifi' driver
     * that extends EloquentUserProvider.
     */
    public function getProviderName(): string
    {
        return 'users';
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Crm\Individual, $this>
     */
    public function individuals(): BelongsToMany
    {
        return $this->belongsToMany(Individual::class)->withPivot(['provisioned_at']);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(self::class, 'created_by_user_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Application, $this>
     */
    public function ownedApplications(): HasMany
    {
        return $this->hasMany(Application::class, 'owner_user_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Application, $this>
     */
    public function referredApplications(): HasMany
    {
        return $this->hasMany(Application::class, 'referred_by_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Connector, $this>
     */
    public function ownedConnectors(): HasMany
    {
        return $this->hasMany(Connector::class, 'owner_user_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Application, $this>
     */
    public function applications(): BelongsToMany
    {
        return $this->belongsToMany(Application::class, 'application_user');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Group, $this>
     */
    #[LodataRelationship('Groups')]
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_user');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne<\App\Models\Application\UserSetting, $this>
     */
    public function userSetting(): MorphOne
    {
        return $this->morphOne(UserSetting::class, 'settingable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\QuoteSetting, $this>
     */
    public function quoteSettings(): HasMany
    {
        return $this->hasMany(QuoteSetting::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\EventLog, $this>
     */
    public function eventLogs(): HasMany
    {
        return $this->hasMany(EventLog::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Commitment, $this>
     */
    public function committedCommitments(): MorphToMany
    {
        return $this->morphToMany(Commitment::class, 'commitmentable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Commitment, $this>
     */
    public function committerCommitments(): HasMany
    {
        return $this->hasMany(Commitment::class, 'committer_user_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\KycLookup, $this>
     */
    public function kycLookups(): HasMany
    {
        return $this->hasMany(KycLookup::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function defaultGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function introducerGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'default_group_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\EquifaxReport, $this>
     */
    public function equifaxReports(): HasMany
    {
        return $this->hasMany(EquifaxReport::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Calculator, $this>
     */
    public function calculators(): HasMany
    {
        return $this->hasMany(Calculator::class);
    }

    public function insightsInteractions(): HasMany
    {
        return $this->hasMany(InsightsInteraction::class);
    }

    public function forgotPasswordEvent()
    {
        return 'users.forgotPassword';
    }

    /**
     * @param  \App\Nodifi\Enum\RoleName|\App\Nodifi\Enum\RoleName[]|string[]|string  $names
     */
    public function hasRole($names): bool
    {
        return $this
            ->roles
            ->filter(fn ($role) => $role->active === 1)
            ->filter(fn ($role) => collect(Arr::wrap($names))
                ->map(fn ($name) => is_string($name) ? $name : $name->value)
                ->contains($role->name)
            )
            ->isNotEmpty();
    }

    public function hasRoles(array $roles)
    {
        return $this
            ->roles()
            ->where('active', 1)
            ->whereIn('id', $roles)
            ->exists();
    }

    public function hasPermission($actions, $resources, $levels = null)
    {
        $filter = fn (Builder $query) => $query
            ->whereIn('id', Permission::search($actions, $levels, $resources)->select('id'));

        $permissionKey = implode('.', is_array($actions) ? $actions : [$actions]).'-'.
            implode('.', is_array($resources) ? $resources : [$resources]).'-'.
            implode('.', is_array($levels) ? $levels : [$levels]);

        $hasPermission = Cache::store('array')->remember(
            "auth-permissions:{$this->id}:{$permissionKey}",
            Date::now()->addDay(),
            fn () => $this->roles()->where('active', 1)->whereHas('permissions', $filter)->exists()
        );

        $hasBasePermission = Cache::store('array')->remember(
            "base-permissions:{$this->id}:{$permissionKey}",
            Date::now()->addDay(),
            fn () => Role::basePermissions($actions, $resources, $levels)->exists()
        );

        return $hasPermission || $hasBasePermission;
    }

    public function checkPermission(string $action, string $resource, string $level): bool
    {
        return $this
            ->roles
            ->where('active', 1)
            ->filter(
                fn ($role) => $role
                    ->permissions
                    ->filter(
                        fn ($permission) => $permission->action === $action
                            && $permission->resource === $resource
                            && $permission->level === $level
                    )
                    ->isNotEmpty()
            )
            ->isNotEmpty();
    }

    public function canRead($level, $resource)
    {
        return $this->hasPermission('read', $resource, $level);
    }

    public function scopeAccessible(Builder $query, User $user)
    {
        if ($user->canRead('all', self::TYPE)) {
            return;
        }

        $query->where(function (Builder $query) use ($user) {
            $groups = $user->groups->pluck('id')->toArray();

            if ($groups && $user->canRead('group', self::TYPE)) {
                $query->whereHas('groups', function ($query) use ($groups) {
                    $query->whereIntegerInRaw('id', $groups);
                });
            }

            $query->orWhere('id', $user->id);
        });
    }

    public function scopeOfGroups($query, $groups)
    {
        return $query->whereHas('groups', function ($query) use ($groups) {
            $query->whereIn('id', $groups);
        });
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', 1);
    }

    public function scopeInactive(Builder $query): void
    {
        $query->where('active', 0);
    }

    public function scopeIntroducerUser(Builder $query): void
    {
        $query->where('platform', Platform::IntroducerPortal);
    }

    public function scopeWhereNameLike(Builder $query, string $name): void
    {
        $query->where(
            fn ($query) => $query
                ->where('username', 'like', '%'.$name.'%')
                ->orWhere('email', 'like', '%'.$name.'%')
                ->orWhere('name', 'like', '%'.$name.'%')
        );
    }

    public function isB2b(): bool
    {
        return ($this->userSetting->b2b ?? 0) === 1;
    }

    public function isB2c(): bool
    {
        return ($this->userSetting->b2b ?? 0) === 0;
    }

    public function photoPath(): string
    {
        if (empty($this->photo)) {
            return '';
        }

        return Storage::url($this->photo);
    }

    public function canSelectForOwn(): bool
    {
        return $this->userSetting?->can_select_app_owner_own === 1;
    }

    public function canSelectForOther(string $otherId): bool
    {
        return $this->userSetting?->can_select_app_owner_others === 1 &&
            $this->allAccessible($this)->pluck('id')->contains($otherId);
    }

    public function canSelectForGroup(string $groupId): bool
    {
        return $this->groups->pluck('id')->contains($groupId);
    }

    public function attachToUsersOnApplicationCreated(): bool
    {
        return $this->userSetting?->attach_to_users_on_applications_created === 1;
    }

    public function isInternal(): bool
    {
        return Str::of($this->email)->contains(['@nodifi.com.au', '@positivelendingsolutions.com.au', '@lmg.broker', '@ultimo.finance']);
    }

    public function isTesting(): bool
    {
        return Str::of($this->email)->contains(['@ultimo.finance']);
    }

    public function scopeForGroup(Builder $query, string $groupId)
    {
        $query->whereHas('groups', fn ($q) => $q->where('id', $groupId));
    }

    public function scopeCanOwnApplications(Builder $query, User $user)
    {
        $query
            ->whereHas('userSetting', fn ($q) => $q->where('b2b', 1))
            ->when($user->canSelectForOwn() && ! $user->userSetting?->canSelectForOther(),
                fn ($q) => $q->whereKey($user->id)
            );
    }

    public function canSubmitCoPilot(): bool
    {
        $canSubmitCoPilot = $this->defaultGroup?->settings->canSubmitCoPilot ?? false;
        $isAfxUser = filled($this->defaultGroup) && $this->isAfxUser();

        return ($this->active ?: false)
            && ($canSubmitCoPilot || $isAfxUser);
    }

    public function canExecuteReferralHubAgreement(): bool
    {
        return ($this->userSetting?->can_execute_referral_hub_agreement ?: false)
            && ($this->active ?: false);
    }

    public function canCreateDirectReferral(): bool
    {
        return ($this->active ?: false)
            && filled($this->defaultGroup)
            && $this->defaultGroup->agreements()->active()->exists();
    }

    public function isTwoFactorEnabled(): bool
    {
        return filled($this->two_factor_secret);
    }

    public function isTwoFactorConfirmed(): bool
    {
        return (bool) $this->two_factor_confirmed;
    }

    public function isAfxUser(): bool
    {
        return $this->platform === Platform::Afx->value;
    }

    public function isNodifiUser(): bool
    {
        return $this->platform === Platform::Nodifi->value;
    }

    public function isIntroducerUser(): bool
    {
        return $this->platform === Platform::IntroducerPortal->value;
    }

    public function isCustomerPortalUser(): bool
    {
        return $this->platform === Platform::CustomerPortal->value;
    }

    public function isMyCrmUser(): bool
    {
        return filled($this->mycrm_id);
    }

    public function isRecentlyInvited(): bool
    {
        return is_null($this->password) && $this->is_invited_applicant;
    }

    public function sendPasswordResetNotification($token)
    {
        if (empty($this->password) && ($this->isIntroducerUser() || $this->isNodifiUser())) {
            $this->notify(new AccountCreatedNotification($token, $this->platformDomain()));
        } else {
            $this->notify(new ResetPasswordNotification($token, $this->platformDomain()));
        }
    }

    public function platformDomain(): PlatformDomain
    {
        $q = PlatformDomain::query();

        $platformDomain = match (true) {
            $this->isAfxUser() => $q
                ->wherePlatformId(Platform::Afx->id())
                ->latest()
                ->first(),
            $this->isNodifiUser() => $q
                ->wherePlatformId(Platform::Nodifi->id())
                ->latest()
                ->first(),
            $this->isCustomerPortalUser() => $q
                ->wherePlatformId(Platform::CustomerPortal->id())
                ->whereGroupId($this->defaultGroup?->id)
                ->latest()
                ->first(),
            $this->isIntroducerUser() => $q
                ->wherePlatformId(Platform::IntroducerPortal->id())
                ->whereGroupId($this->defaultGroup?->destination_group_id)
                ->latest()
                ->first(),
            default => null,
        };

        return $platformDomain ?? throw new RuntimeException('Platform domain is not able to be resolved.');
    }

    /**
     * @throws \App\Exceptions\UserException
     */
    public function defaultGroupOrFail(): Group
    {
        return filled($this->defaultGroup)
            ? $this->defaultGroup
            : throw UserException::hasNoDefaultGroup($this);
    }

    public function introducerIndividualForBrokerGroup(Group $brokerGroup): ?Individual
    {
        return $this
            ->individuals
            ->filter->hasBrokerGroup($brokerGroup->id)
            ->first();
    }

    public function isActiveIntroducer(): bool
    {
        // A user in an inactive state can still refer deals if they are in
        // an active group and have at least one of the introducer roles.
        return $this->defaultGroupOrFail()->active && (
            $this->userSetting?->introducer
            || $this->userSetting?->introducer_support
        );
    }

    protected function name(): Attribute
    {
        return Attribute::set(
            fn ($value) => filled($value) ? $value : "{$this->first_name} {$this->last_name}",
        );
    }

    protected function externalIdentifier(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => match ($this->defaultGroup?->crm) {
                Crm::MyCRM => ['mycrm_id' => $value],
                Crm::NodifiCRM => ['nodificrm_id' => $value],
                default => [],
            },
            get: fn () => match ($this->defaultGroup?->crm) {
                Crm::MyCRM => $this->mycrm_id,
                Crm::NodifiCRM => $this->nodificrm_id,
                default => null,
            },
        );
    }
}
