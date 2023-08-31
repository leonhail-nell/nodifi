<?php

namespace App\Models\Application;

use App\Data\Groups\GroupSettingsData;
use App\Models\Model;
use App\Nodifi\Enum\RoleName;
use App\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    use HasFactory;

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

    protected $fillable = [
        'name',
        'group_type',
        'can_own_applications',
        'settings',
    ];

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'bigInteger';

    protected $hidden = [
        'settings',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'slug' => 'string',
        'group_type' => 'string',
        'can_own_applications' => 'integer',
        'parent_id' => 'integer',
        'organisation_id' => 'integer',
        'active_theme_id' => 'integer',
        'active_email_theme_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'settings' => GroupSettingsData::class,
    ];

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

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'group_user');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function themes(): BelongsToMany
    {
        return $this->belongsToMany(Theme::class, 'group_theme');
    }

    public function activeTheme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function eventLogs(): HasMany
    {
        return $this->hasMany(EventLog::class);
    }

    public function activeEmailTheme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    public static function foreignKeyName()
    {
        return Group::FOREIGN_KEY_NAME;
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

    public function scopeWhereNameLike(Builder $query, string $name): void
    {
        $query->where(fn ($query) => $query
            ->where('name', 'like', '%'.$name.'%')
            ->orWhere('slug', 'like', '%'.$name.'%')
        );
    }
}
